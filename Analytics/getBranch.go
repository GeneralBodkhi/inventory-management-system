package main

import (
	"database/sql"
)

func GetAllBranchIDs(db *sql.DB) ([]int, error) {
	query := `SELECT id FROM branches ORDER BY id ASC`
	
	rows, err := db.Query(query)
	if err != nil {
		return nil, err
	}
	defer rows.Close()

	var ids []int
	for rows.Next() {
		var id int
		if err := rows.Scan(&id); err != nil {
			return nil, err
		}
		ids = append(ids, id)
	}

	return ids, nil
}