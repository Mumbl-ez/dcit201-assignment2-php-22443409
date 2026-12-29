<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 4

class TextExporter extends ReportExporter
{
    protected function formatHeader(): string
    {
        return "=== {$this->title} ===\n";
    }

    protected function formatRow(array $row): string
    {
        return sprintf("- %-10s | Score: %3d | Grade: %s\n", $row['course'], $row['score'],$row['grade']);
    }
}