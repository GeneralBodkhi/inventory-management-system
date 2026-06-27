require 'sequel'

DB = Sequel.sqlite('bot_database.db')

DB.create_table? :branches do
  primary_key :id
  String :branch_name, null: false
  String :city, null: false
end

DB.create_table? :users do
  primary_key :id
  Integer :tg_id, unique: true, null: false # ID телеграма (уникальный)
  foreign_key :branch_id, :branches, on_delete: :set_null # Связь с филиалом
end

puts "Локальная база SQLite успешно создана и настроена!"
