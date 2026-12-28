<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q1 Encapsulation

declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name,
    ) {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        $this->setName($name);
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $trimmed = trim($name);

        if ($trimmed === '') {
            throw new InvalidArgumentException('Student name cannot be empty.');
        }

        $this->name = $trimmed;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        $normalizedCode = strtoupper(trim($courseCode));

        if (!preg_match('/^[A-Z]{4} \d{3}$/', $normalizedCode)) {
            return false;
        }

        if ($score < 0.0 || $score > 100.0 || is_nan($score)) {
            return false;
        }

        if (array_key_exists($normalizedCode, $this->scores)) {
            return false;
        }

        $this->scores[$normalizedCode] = $score;

        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        $normalizedCode = strtoupper(trim($courseCode));

        return $this->scores[$normalizedCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        if ($this->scores === []) {
            return 0.0;
        }

        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        $score = $this->getScore($courseCode);

        if ($score === null) {
            return 'N/A';
        }

        return match (true) {
            $score >= 80.0 => 'A',
            $score >= 75.0 => 'B+',
            $score >= 70.0 => 'B',
            $score >= 65.0 => 'C+',
            $score >= 60.0 => 'C',
            $score >= 55.0 => 'D+',
            $score >= 50.0 => 'D',
            $score >= 45.0 => 'E',
            default => 'F',
        };
    }
}
