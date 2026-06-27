package main

import (
	"context"
	"database/sql"
	"encoding/json"
	"fmt"
	"log"
	"os"
	"time"

	_ "github.com/jackc/pgx/v5/stdlib"
	"github.com/segmentio/kafka-go"
)

func main() {
	connStr := "postgres://inventory_user@postgres_db:5432/inventory?sslmode=disable"
	db, err := sql.Open("pgx", connStr)
	if err != nil {
		log.Fatal("Ошибка открытия соединения с БД:", err)
	}
	defer db.Close()

	if err := db.Ping(); err != nil {
		log.Fatal("Нет связи с базой данных:", err)
	}
	fmt.Println("Успешно подключились к базе данных.")

	// Инициализируем Writer для Кафки
	kafkaWriter := &kafka.Writer{
		Addr:     kafka.TCP("kafka:29092"),
		Topic:    "events_interchange",
		Balancer: &kafka.LeastBytes{},
	}
	defer kafkaWriter.Close()
	fmt.Println("Продюсер Кафки успешно настроен на kafka:29092.")

	if err := os.MkdirAll("fullProjects", 0755); err != nil {
		log.Fatal("Не удалось создать папку fullProjects:", err)
	}
	if err := os.MkdirAll("reportsProjects", 0755); err != nil {
		log.Fatal("Не удалось создать папку reportsProjects:", err)
	}

	// Настраиваем тикер на 1 час
	//ticker := time.NewTicker(1 * time.Hour)
	ticker := time.NewTicker(1 * time.Minute)
	defer ticker.Stop()

	fmt.Println("Воркер запущен. Первый запуск обработки...")
	// Запускаем первый раз сразу, не дожидаясь истечения первого часа
	runTask(db, kafkaWriter)

	// Бесконечный цикл, который триггерится раз в час
	for range ticker.C {
		fmt.Printf("[%s] Запуск ежечасного обновления данных...\n", time.Now().Format("15:04:05"))
		runTask(db, kafkaWriter)
	}
}

// Вынесли логику обработки в отдельную функцию для удобства работы с тикером
func runTask(db *sql.DB, kafkaWriter *kafka.Writer) {
	branchIDs, err := GetAllBranchIDs(db)
	if err != nil {
		log.Printf("Ошибка получения списка филиалов: %v", err)
		return
	}
	fmt.Printf("Найдено филиалов: %d\n", len(branchIDs))

	timestamp := time.Now().Format("2006-01-02_15-04")
	ctx := context.Background()

	for _, id := range branchIDs {
		data, err := FetchBranchData(db, id)
		if err != nil {
			log.Printf("Ошибка при загрузке данных филиала %d: %v", id, err)
			continue
		}

		if len(data.Projects) == 0 {
			continue
		}

		// 1. Обработка Full JSON
		fullJSON, _ := json.MarshalIndent(data, "", "  ")
		fullFileName := fmt.Sprintf("fullProjects/branch_%d_full.json", id) // Убрал timestamp из аргументов Sprintf, так как в строке формата не было под него плейсхолдера
		if err := os.WriteFile(fullFileName, fullJSON, 0644); err != nil {
			log.Printf("Ошибка записи %s: %v", fullFileName, err)
			continue
		}

		// Отправляем Full JSON в Кафку (компактный вариант без отступов MarshalIndent)
		compactFullJSON, _ := json.Marshal(data)
		err = kafkaWriter.WriteMessages(ctx, kafka.Message{
			Key:   []byte(fmt.Sprintf("full_report_branch_%d", id)),
			Value: compactFullJSON,
		})
		if err != nil {
			log.Printf("Ошибка отправки full_report для филиала %d в Кафку: %v", id, err)
		}

		// 2. Обработка Report JSON
		report := TransformToTextReport(data)
		reportJSON, _ := json.MarshalIndent(report, "", "  ")
		reportFileName := fmt.Sprintf("reportsProjects/branch_%d_report.json", id)
		if err := os.WriteFile(reportFileName, reportJSON, 0644); err != nil {
			log.Printf("Ошибка записи %s: %v", reportFileName, err)
			continue
		}

		// Отправляем Report JSON в Кафку
		compactReportJSON, _ := json.Marshal(report)
		err = kafkaWriter.WriteMessages(ctx, kafka.Message{
			Key:   []byte(fmt.Sprintf("text_report_branch_%d", id)),
			Value: compactReportJSON,
		})
		if err != nil {
			log.Printf("Ошибка отправки text_report для филиала %d в Кафку: %v", id, err)
		}

		fmt.Printf("Филиал %d: файлы сохранены, данные отправлены в Кафку [%s]\n", id, timestamp)
	}

	fmt.Println("Итерация обработки завершена успешно. Ждем следующий час...")
}