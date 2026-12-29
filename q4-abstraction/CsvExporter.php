<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q4 (Abstraction - CsvExporter.php)

declare(strict_types=1);

require_once 'ReportExporter.php';

class CsvExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        return implode(',', $columns);
    }

    protected function formatRow(array $row): string
    {
        return implode(',', array_values($row));
    }

    protected function formatFooter(int $count): string
    {
        return sprintf('Total rows: %d (%s)', $count, $this->stamp($this->date));
    }

    public function getFileExtension(): string
    {
        return 'csv';
    }
}
