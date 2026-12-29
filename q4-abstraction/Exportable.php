<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q4 (Abstraction - Exportable.php)

declare(strict_types=1);

interface Exportable
{
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
