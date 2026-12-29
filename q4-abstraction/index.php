<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 4

require_once 'CsvExporter.php';
require_once 'TextExporter.php';

$rows = [
    ['course' => 'DCIT 201', 'score' => 85, 'grade' => 'A'],
    ['course' => 'MATH 223', 'score' => 72, 'grade' => 'B'],
    ['course' => 'STAT 221', 'score' => 66, 'grade' => 'C+'],
];

$exporters = [
    new CsvExporter('Semester Results (CSV)'),
    new TextExporter('Semester Results (Text)'),
];

foreach ($exporters as$exporter) {
    echo $exporter->export($rows) . "\n";
}
