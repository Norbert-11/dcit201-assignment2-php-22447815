<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q4 (Abstraction - saveReport.php)

declare(strict_types=1);

require_once 'Exportable.php';

function saveReport(Exportable $e, array $rows, string $basename): string
{
    $outputDir = __DIR__ . DIRECTORY_SEPARATOR . 'output';

    if (!is_dir($outputDir)) {
        mkdir($outputDir, 0775, true);
    }

    $safeBasename = basename(trim($basename));

    if ($safeBasename === '' || $safeBasename === '.' || $safeBasename === '..') {
        throw new InvalidArgumentException('Report basename cannot be empty.');
    }

    $content = $e->export($rows);
    $extension = ltrim($e->getFileExtension(), '.');
    $filePath = $outputDir . DIRECTORY_SEPARATOR . $safeBasename . '.' . $extension;

    if (file_put_contents($filePath, $content) === false) {
        throw new RuntimeException(sprintf('Failed to save report to %s.', $filePath));
    }

    return $filePath;
}
