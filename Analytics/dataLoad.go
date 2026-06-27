package main

import (
	"database/sql"
)

type Part struct {
	Name  string `json:"part_name"`
	Count int    `json:"count"`
}

type Project struct {
	ID    int    `json:"id"`
	Name  string `json:"name"`
	Parts []Part `json:"missing_parts"`
}

type BranchData struct {
	BranchID int       `json:"branch_id"`
	City     string    `json:"city"`
	Projects []Project `json:"projects"`
}

func FetchBranchData(db *sql.DB, branchID int) (*BranchData, error) {
	query := `
		SELECT 
			b.id, b.city, p.id, p.name, pt.name, pp.count
		FROM branches b
		JOIN projects p ON b.id = p.branch_id
		JOIN project_parts pp ON p.id = pp.project_id
		JOIN part_types pt ON pp.part_type_id = pt.id
		WHERE b.id = $1 AND pp.is_available = false
		ORDER BY p.id`

	rows, err := db.Query(query, branchID)
	if err != nil {
		return nil, err
	}
	defer rows.Close()

	data := &BranchData{BranchID: branchID, Projects: []Project{}}
	projectMap := make(map[int]*Project)
	var projectIDs []int 

	for rows.Next() {
		var pID, bID, pCount int
		var bCity, pName, ptName string

		err := rows.Scan(&bID, &bCity, &pID, &pName, &ptName, &pCount)
		if err != nil {
			return nil, err
		}

		data.City = bCity
		if _, exists := projectMap[pID]; !exists {
			projectMap[pID] = &Project{ID: pID, Name: pName, Parts: []Part{}}
			projectIDs = append(projectIDs, pID)
		}
		projectMap[pID].Parts = append(projectMap[pID].Parts, Part{Name: ptName, Count: pCount})
	}

	for _, id := range projectIDs {
		data.Projects = append(data.Projects, *projectMap[id])
	}

	return data, nil
}