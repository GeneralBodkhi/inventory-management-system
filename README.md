# Inventory Management System (Microservices)

Мультифреймворковая микросервисная система управления инвентарем и аналитики. Проект демонстрирует организацию событийно-ориентированной архитектуры (EDA) с использованием распределенного брокера сообщений Apache Kafka и изоляцию сервисов в Docker-окружении.

## 🏗 Архитектура системы

Проект разделен на независимые модули, каждый из которых решает свою изолированную бизнес-задачу и использует наиболее подходящий для нее стек:

* **Workbench (Laravel)** — Основное административное ядро системы (управление пользователями, ролями, правами, номенклатурой складов и филиалов).
* **Notificator (Yii2)** — Сервис обработки уведомлений и логирования событий.
* **StudentsList (Symfony)** — Модуль для ведения списков студентов и интеграции учебных процессов с инвентарем.
* **Analytics Worker (Go)** — Высокопроизводительный сервис, который асинхронно вычитывает события из Kafka, обсчитывает аналитические срезы и сохраняет их в базу данных.
* **NotificationBot (Ruby)** — Telegram-бот для оперативного информирования и подписок на изменения статусов инвентаря.
* **Frontend (Vue.js / Vite)** — Современный SPA-интерфейс, объединяющий все бэкенд-сервисы в единую панель управления.
* **Инфраструктура:** Apache Kafka (в связке с Zookeeper) выступает в роли единой шины данных. Данные агрегируются в PostgreSQL.

---

## 🛠 Технологический стек

| Сервис | Язык / Технология | Фреймворк / Библиотеки |
| :--- | :--- | :--- |
| **Backend Core** | PHP 8.x | Laravel, Yii2, Symfony |
| **Analytics** | Go | pgx (Postgres driver) |
| **Bot** | Ruby 3.2 | ruby-kafka, telegram-bot-ruby, sequel |
| **Frontend** | JavaScript / Node.js | Vue 3, Vite, Pinia |
| **Message Broker**| Apache Kafka | Confluent Platform (cp-kafka, cp-zookeeper) |
| **Database** | PostgreSQL 15 | Alpine-based image |
| **DevOps** | Docker | Docker Compose (Bridge Network) |

---

## 🚀 Быстрый запуск (Local Deployment)

Вся инфраструктура и приложения полностью контейнеризированы. Для локального развертывания всей экосистемы вам понадобятся только `Docker` и `Docker Compose`.

### 1. Клонирование репозитория
```bash
git clone [https://github.com/GeneralBodkhi/inventory-management-system.git](https://github.com/GeneralBodkhi/inventory-management-system.git)
cd inventory-management-system
