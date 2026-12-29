<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q4 (Abstraction - index.php)

declare(strict_types=1);

require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    ['Student' => 'Ama Mensah', 'Lab 1' => 85, 'Lab 2' => 90],
    ['Student' => 'Kofi Boateng', 'Lab 1' => 78, 'Lab 2' => 82],
    ['Student' => 'Akosua Owusu', 'Lab 1' => 92, 'Lab 2' => 88],
];

$title = 'Lab Scores Report';
$date = '2026-12-28';

$csvExporter = new CsvExporter($title, $date);
$markdownExporter = new MarkdownExporter($title, $date);

echo '=== CSV Export ===' . PHP_EOL;
echo $csvExporter->export($rows) . PHP_EOL . PHP_EOL;

echo '=== Markdown Export ===' . PHP_EOL;
echo $markdownExporter->export($rows) . PHP_EOL . PHP_EOL;

$csvPath = saveReport($csvExporter, $rows, 'lab-scores');
$markdownPath = saveReport($markdownExporter, $rows, 'lab-scores');

echo 'Saved CSV: ' . $csvPath . PHP_EOL;
echo 'Saved Markdown: ' . $markdownPath . PHP_EOL . PHP_EOL;

try {
    new ReportExporter($title, $date);
} catch (Error $e) {
    echo 'Caught Error: ' . $e->getMessage() . PHP_EOL;
}
