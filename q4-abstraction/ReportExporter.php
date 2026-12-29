<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q4 (Abstraction - ReportExporter.php)

declare(strict_types=1);

require_once 'Exportable.php';
require_once 'Timestampable.php';

abstract class ReportExporter implements Exportable
{
    use Timestampable;

    public function __construct(
        protected string $title,
        protected string $date,
    ) {
        $title = trim($title);
        $date = trim($date);

        if ($title === '') {
            throw new InvalidArgumentException('Report title cannot be empty.');
        }

        if ($date === '') {
            throw new InvalidArgumentException('Report date cannot be empty.');
        }

        $this->title = $title;
        $this->date = $date;
    }

    abstract protected function formatHeader(array $columns): string;

    abstract protected function formatRow(array $row): string;

    abstract protected function formatFooter(int $count): string;

    final public function export(array $rows): string
    {
        $columns = $rows === [] ? [] : array_keys($rows[0]);
        $lines = [$this->formatHeader($columns)];

        foreach ($rows as $row) {
            $lines[] = $this->formatRow($row);
        }

        $lines[] = $this->formatFooter(count($rows));

        return implode(PHP_EOL, $lines);
    }
}
