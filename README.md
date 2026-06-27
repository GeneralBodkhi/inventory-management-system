# Inventory Management System (Microservices)

![Laravel](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel\&logoColor=white)
![Symfony](https://img.shields.io/badge/Symfony-7-000000?logo=symfony)
![Yii2](https://img.shields.io/badge/Yii2-2-40B3D8)
![Go](https://img.shields.io/badge/Go-1.24-00ADD8?logo=go)
![Ruby](https://img.shields.io/badge/Ruby-3.2-CC342D?logo=ruby)
![Vue](https://img.shields.io/badge/Vue-3-42B883?logo=vuedotjs\&logoColor=white)
![Kafka](https://img.shields.io/badge/Apache_Kafka-EDA-231F20?logo=apachekafka)
![Docker](https://img.shields.io/badge/Docker-Compose-2496ED?logo=docker\&logoColor=white)

A multi-framework microservice inventory management system demonstrating Event-Driven Architecture (EDA), asynchronous communication through Apache Kafka, and a fully containerized infrastructure using Docker Compose.

---

# ✨ Features

* Microservice architecture
* Event-Driven Architecture (EDA)
* Apache Kafka message broker
* Asynchronous analytics processing
* Telegram notifications
* Multi-framework backend (Laravel, Symfony, Yii2)
* High-performance Go analytics worker
* Ruby Telegram Bot
* Vue 3 SPA frontend
* Fully containerized infrastructure
* One-command deployment with Docker Compose

---

# 🏗 Architecture

The project consists of several independent services, each responsible for a dedicated business domain.

| Service                     | Responsibility                                                                   |
| --------------------------- | -------------------------------------------------------------------------------- |
| **Workbench (Laravel)**     | Core business logic, users, roles, warehouses, inventory and administration.     |
| **Notificator (Yii2)**      | Notification processing, event logging and publishing.                           |
| **StudentsList (Symfony)**  | Student management and educational integrations.                                 |
| **Analytics Worker (Go)**   | Consumes Kafka events, calculates analytical metrics and stores aggregated data. |
| **NotificationBot (Ruby)**  | Telegram bot for inventory notifications and subscriptions.                      |
| **Frontend (Vue 3 + Vite)** | Single Page Application combining all backend services.                          |

### Infrastructure

* Apache Kafka
* Apache Zookeeper
* PostgreSQL 15
* Docker
* Docker Compose

---

# 🛠 Technology Stack

| Layer              | Technologies                                    |
| ------------------ | ----------------------------------------------- |
| **Backend**        | PHP 8.x, Laravel, Symfony, Yii2                 |
| **Analytics**      | Go, pgx                                         |
| **Bot**            | Ruby 3.2, ruby-kafka, telegram-bot-ruby, Sequel |
| **Frontend**       | Vue 3, Vite, Pinia                              |
| **Database**       | PostgreSQL 15                                   |
| **Message Broker** | Apache Kafka, Zookeeper                         |
| **Infrastructure** | Docker, Docker Compose                          |

---

# 📐 Architectural Highlights

* Event-Driven Architecture
* Loosely coupled microservices
* Apache Kafka event bus
* Independent service scaling
* Asynchronous data processing
* Containerized deployment
* Docker Bridge networking
* Service isolation

---

# 🚀 Quick Start

## Requirements

* Docker
* Docker Compose

## Clone repository

```bash
git clone https://github.com/GeneralBodkhi/inventory-management-system.git
cd inventory-management-system
```

## Start the infrastructure

```bash
docker compose up -d --build
```

Go and Ruby services automatically wait until PostgreSQL and Kafka become available.

---

## Check running containers

```bash
docker compose ps
```

---

## View logs

```bash
docker compose logs -f analytics notification_bot
```

---

# 🤖 Telegram Bot

Receive real-time notifications about inventory events directly in Telegram.

**Bot:** https://t.me/RoboWorkbench_bot

---

# 🌐 Local Services

| Service         | URL                   |
| --------------- | --------------------- |
| Frontend        | http://localhost:3000 |
| Workbench API   | http://localhost:8000 |
| Notificator API | http://localhost:8080 |
| Students API    | http://localhost:8001 |
| PostgreSQL      | localhost:5432        |
| Apache Kafka    | localhost:9092        |

### PostgreSQL

```
Database: inventory
User: inventory_user
Port: 5432
```

---

# 📂 Project Structure

```text
inventory-management-system/
│
├── workbench/              # Laravel
├── notificator/            # Yii2
├── students-list/          # Symfony
├── analytics/              # Go
├── notification_bot/       # Ruby
├── frontend/               # Vue 3 + Vite
│
├── docker-compose.yml
└── README.md
```

---

# 🔄 Data Flow

```text
                    +----------------+
                    |   Frontend     |
                    +-------+--------+
                            |
                            v
+-----------+      +------------------+      +--------------+
| Laravel   | ---> |   Apache Kafka   | ---> | Analytics Go |
+-----------+      +------------------+      +--------------+
       |                    |                       |
       |                    |                       v
       |                    |                PostgreSQL
       |                    |
       |                    +--------------------+
       |                                         |
       v                                         v
+-------------+                         +----------------+
| Yii2        |                         | Ruby Telegram  |
| Notificator |                         | NotificationBot|
+-------------+                         +----------------+
       ^
       |
+---------------+
| Symfony       |
| StudentsList  |
+---------------+
```

---

# 💡 What This Project Demonstrates

This project showcases practical experience in building distributed systems and production-style backend architectures.

Highlights include:

* Designing a scalable microservice architecture.
* Implementing Event-Driven Architecture with Apache Kafka.
* Integrating multiple frameworks and programming languages within a single ecosystem.
* Developing asynchronous data processing pipelines.
* Containerizing infrastructure using Docker and Docker Compose.
* Building loosely coupled services communicating through an event bus.
* Creating a unified SPA frontend over multiple backend services.

---

# 📄 License

This project was created for educational and portfolio purposes.
