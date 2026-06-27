require 'telegram/bot'
require 'sequel'
require 'dotenv'
require 'kafka'
require 'json'

Dotenv.load

SQLITE_DB = Sequel.sqlite('bot_database.db')
POSTGRES_DB = Sequel.connect(ENV['PG_DB_URL'])

KAFKA_BROKER = "kafka:29092"
KAFKA_TOPIC  = "events_interchange"

def sync_branches
  puts "Синхронизация филиалов из PostgreSQL..."
  pg_branches = POSTGRES_DB[:branches].select(:id, Sequel[:address].as(:branch_name), :city).all
  SQLITE_DB[:branches].delete
  SQLITE_DB[:branches].multi_insert(pg_branches)
  puts "Успешно синхронизировано филиалов: #{pg_branches.size}"
rescue => e
  puts "Ошибка синхронизации: #{e.message}"
end

sync_branches

def send_main_navigation(bot, chat_id, text = "Вы вернулись в главное меню:")
  kb = [
    [
      Telegram::Bot::Types::KeyboardButton.new(text: '📋 Мой профиль'),
      Telegram::Bot::Types::KeyboardButton.new(text: 'ℹ️ Справка')
    ],
    [
      Telegram::Bot::Types::KeyboardButton.new(text: '❌ Удалить свой аккаунт')
    ]
  ]
  markup = Telegram::Bot::Types::ReplyKeyboardMarkup.new(keyboard: kb, resize_keyboard: true)
  bot.api.send_message(chat_id: chat_id, text: text, reply_markup: markup)
end

def send_branch_inline_selection(bot, chat_id, text)
  branches = SQLITE_DB[:branches].all
  if branches.empty?
    bot.api.send_message(chat_id: chat_id, text: "❌ Ошибка: список филиалов пуст.")
    return
  end
  buttons = branches.map do |b|
    Telegram::Bot::Types::InlineKeyboardButton.new(
      text: "📍 #{b[:branch_name]} (#{b[:city]})",
      callback_data: "set_branch_#{b[:id]}"
    )
  end
  markup = Telegram::Bot::Types::InlineKeyboardMarkup.new(inline_keyboard: buttons.each_slice(1).to_a)
  bot.api.send_message(chat_id: chat_id, text: text, reply_markup: markup)
end

def show_profile_page(bot, chat_id, tg_id)
  user_data = SQLITE_DB[:users]
                .join(:branches, id: :branch_id)
                .where(tg_id: tg_id)
                .first
  if user_data
    text = "👤 *Ваш профиль:*\n\n" \
           "• Telegram ID: `#{user_data[:tg_id]}`\n" \
           "• Закрепленный филиал: *#{user_data[:branch_name]}*\n" \
           "• Город: *#{user_data[:city]}*"
    inline_kb = [
      [Telegram::Bot::Types::InlineKeyboardButton.new(text: '🔄 Изменить филиал', callback_data: 'trigger_branch_change')]
    ]
    markup = Telegram::Bot::Types::InlineKeyboardMarkup.new(inline_keyboard: inline_kb)
    bot.api.send_message(chat_id: chat_id, text: text, parse_mode: 'Markdown', reply_markup: markup)
  else
    send_branch_inline_selection(bot, chat_id, "Вы не зарегистрированы. Пожалуйста, выберите филиал:")
  end
end


def process_and_send_kafka_notification(bot, message_key, message_value)
  return unless message_key.start_with?('text_report_branch_')
  
  branch_id = message_key.split('_').last.to_i
  
  projects = JSON.parse(message_value)
  return if projects.empty?

  notification_text = "⚠️ *Внимание! Дефицит комплектующих на вашем филиале!*\n\n"
  
  projects.each do |proj|
    notification_text += "📦 *Проект:* #{proj['project_name']}\n"
    proj['missing_parts_info'].each do |part|
      notification_text += "  ▫️ #{part}\n"
    end
    notification_text += "\n"
  end

  target_users = SQLITE_DB[:users].where(branch_id: branch_id).all
  
  target_users.each do |user|
    begin
      bot.api.send_message(chat_id: user[:tg_id], text: notification_text, parse_mode: 'Markdown')
      puts "[Kafka-Notificator] Уведомление отправлено пользователю #{user[:tg_id]} (Филиал #{branch_id})"
    rescue => e
      puts "[Kafka-Notificator] Не удалось отправить сообщение пользователю #{user[:tg_id]}: #{e.message}"
    end
  end
end

begin
  Telegram::Bot::Client.run(ENV['TELEGRAM_BOT_TOKEN']) do |bot|

    Thread.new do
      begin
        puts "[Kafka] Инициализация подключения к #{KAFKA_BROKER}..."
        kafka = Kafka.new([KAFKA_BROKER], client_id: "inventory-telegram-bot")
        consumer = kafka.consumer(group_id: "telegram-bot-notification-group")
        consumer.subscribe(KAFKA_TOPIC)

        puts "[Kafka] Слушатель топика '#{KAFKA_TOPIC}' успешно запущен."
        consumer.each_message do |message|
          process_and_send_kafka_notification(bot, message.key, message.value)
        end
      rescue => e
        puts "[Kafka-Error] Критическая ошибка в потоке Кафки: #{e.message}"
        sleep 10
        retry
      end
    end

    puts "[Telegram] Бот начинает прослушивание обновлений..."
    
    begin
      bot.listen do |message|
        case message
        when Telegram::Bot::Types::CallbackQuery
          case message.data
          when 'trigger_branch_change'
            bot.api.answer_callback_query(callback_query_id: message.id)
            send_branch_inline_selection(bot, message.message.chat.id, "Выберите новый филиал:")
            
          when /^set_branch_\d+/
            branch_id = message.data.split('_').last.to_i
            tg_id = message.from.id
            
            SQLITE_DB[:users].insert_conflict(
              target: :tg_id,
              update: { branch_id: branch_id }
            ).insert(tg_id: tg_id, branch_id: branch_id)
            
            bot.api.answer_callback_query(callback_query_id: message.id, text: "Филиал успешно изменен!")
            bot.api.edit_message_text(
              chat_id: message.message.chat.id,
              message_id: message.message.message_id,
              text: "✅ Данные успешно обновлены."
            )
            
            show_profile_page(bot, message.message.chat.id, tg_id)
            send_main_navigation(bot, message.message.chat.id)
          end
          
        when Telegram::Bot::Types::Message
          case message.text
          when '/start'
            user = SQLITE_DB[:users].where(tg_id: message.from.id).first
            if user
              send_main_navigation(bot, message.chat.id, "Приветствуем! Вы авторизованы в системе.")
            else
              send_branch_inline_selection(bot, message.chat.id, "👋 Привет! Для начала работы пройдите регистрацию. Выберите ваш филиал:")
            end

          when '📋 Мой профиль'
            show_profile_page(bot, message.chat.id, message.from.id)

          when 'ℹ️ Справка'
            help_text = "🤖 *Инвентарь-Бот*\n\n" \
                        "Этот бот связывает ваш аккаунт с филиалом для последующего получения уведомлений о дефиците товаров.\n\n" \
                        "Используйте нижнее меню для навигации."
            bot.api.send_message(chat_id: message.chat.id, text: help_text, parse_mode: 'Markdown')

          when '❌ Удалить свой аккаунт'
            SQLITE_DB[:users].where(tg_id: message.from.id).delete
            kb_remove = Telegram::Bot::Types::ReplyKeyboardRemove.new(remove_keyboard: true)
            bot.api.send_message(
              chat_id: message.chat.id, 
              text: "Вы вышли из системы. Ваша учетная запись удалена из базы бота. Для новой регистрации введите /start", 
              reply_markup: kb_remove
            )
          end
        end
      end
    rescue Faraday::SSLError, OpenSSL::SSL::SSLError, Faraday::ConnectionFailed => e
      puts "[Telegram-Network-Error] Обрыв сети или таймаут: #{e.message}. Переподключение через 5 секунд..."
      sleep 5
      retry
    end

  end
rescue => e
  puts "[Telegram-Fatal-Error] Критическая ошибка сессии бота: #{e.message}. Рестарт клиента через 10 секунд..."
  sleep 10
  retry
end