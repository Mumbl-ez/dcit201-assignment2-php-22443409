<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 4

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(): string
    {
        return "# {$this->title}\nCourse,Score,Grade\n";
    }

    protected function formatRow(array $row): string
    {
        return "{$row['course']},{$row['score']},{$row['grade']}\n";
    }
}