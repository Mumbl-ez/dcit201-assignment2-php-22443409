<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 4

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title
    ) {
    }

    final public function export(array $rows): string
    {
        $output =$this->formatHeader();
        foreach ($rows as $row) {$output .= $this->formatRow($row);
        }
        $output .= $this->formatFooter(count($rows));
        return $output;
    }

    abstract protected function formatHeader(): string;
    abstract protected function formatRow(array $row): string;

    protected function formatFooter(int $rowCount): string
    {
        return "Generated: {$this->getTimestamp()} | Total rows: {$rowCount}\n";
    }
}