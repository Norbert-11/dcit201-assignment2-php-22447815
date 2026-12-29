<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q4 (Abstraction - Timestampable.php)

declare(strict_types=1);

trait Timestampable
{
    public function stamp(string $date): string
    {
        return sprintf('Generated on %s', $date);
    }
}
