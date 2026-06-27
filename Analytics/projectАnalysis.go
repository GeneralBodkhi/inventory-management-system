package main

import (
	"fmt"
)

type ProjectReport struct {
	ProjectName string   `json:"project_name"`
	Missing     []string `json:"missing_parts_info"`
}

func TransformToTextReport(data *BranchData) []ProjectReport {
	var reports []ProjectReport

	for _, p := range data.Projects {
		report := ProjectReport{
			ProjectName: p.Name,
			Missing:     []string{},
		}

		for _, part := range p.Parts {
			info := fmt.Sprintf("%s: %d шт.", part.Name, part.Count)
			report.Missing = append(report.Missing, info)
		}

		reports = append(reports, report)
	}

	return reports
}