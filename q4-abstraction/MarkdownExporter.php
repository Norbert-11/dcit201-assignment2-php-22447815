<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q4 (Abstraction - MarkdownExporter.php)

declare(strict_types=1);

require_once 'ReportExporter.php';

class MarkdownExporter extends ReportExporter
{
    protected function formatHeader(array $columns): string
    {
        if ($columns === []) {
            return sprintf('## %s', $this->title);
        }

        $header = '| ' . implode(' | ', $columns) . ' |';
        $separator = '| ' . implode(' | ', array_fill(0, count($columns), '---')) . ' |';

        return sprintf("## %s\n%s\n%s", $this->title, $header, $separator);
    }

    protected function formatRow(array $row): string
    {
        $values = array_map(
            static fn(mixed $value): string => (string) $value,
            array_values($row)
        );

        return '| ' . implode(' | ', $values) . ' |';
    }

    protected function formatFooter(int $count): string
    {
        return sprintf('Total rows: %d (%s)', $count, $this->stamp($this->date));
    }

    public function getFileExtension(): string
    {
        return 'md';
    }
}
