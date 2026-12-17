<?php

declare(strict_types=1);

/**
 * Name: Emmanuel Duah
 * Student ID: 22441053
 * Question: 1 - Encapsulation (Student Academic Record)
 */

class StudentRecord
{
    /** @var array<string, float> */
    private array $scores = [];

    public function __construct(
        public readonly string $studentId,
        private string $name,
    ) {
        if (!preg_match('/^[0-9]{8}$/', $this->studentId)) {
            throw new InvalidArgumentException('Student ID must be exactly 8 digits.');
        }

        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $trimmed = trim($name);
        if ($trimmed === '') {
            throw new InvalidArgumentException('Student name cannot be empty.');
        }

        $this->name = $trimmed;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} [0-9]{3}$/', $courseCode)) {
            return false;
        }

        if ($score < 0.0 || $score > 100.0) {
            return false;
        }

        if (array_key_exists($courseCode, $this->scores)) {
            return false;
        }

        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float
    {
        return $this->scores[$courseCode] ?? null;
    }

    public function getCourseCount(): int
    {
        return count($this->scores);
    }

    public function getAverage(): float
    {
        $count = count($this->scores);
        if ($count === 0) {
            return 0.0;
        }

        return round(array_sum($this->scores) / $count, 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!array_key_exists($courseCode, $this->scores)) {
            return 'N/A';
        }

        $score = $this->scores[$courseCode];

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

// --- Testing ---
$record = new StudentRecord('22457571', '  Ama Mensah  ');
echo "Student: {$record->getName()} (ID: {$record->studentId})\n";
echo "Initial average: {$record->getAverage()}, Courses: {$record->getCourseCount()}\n";

// Valid scores
var_dump($record->addScore('DCIT 201', 84.5));
var_dump($record->addScore('MATH 223', 76.0));
var_dump($record->addScore('STAT 221', 42.0));

// Invalid / rejected additions
echo "Score > 100 rejected: ";
var_dump($record->addScore('DCIT 205', 105.0));

echo "Duplicate course rejected: ";
var_dump($record->addScore('DCIT 201', 90.0));

echo "Bad course code rejected: ";
var_dump($record->addScore('dcit201', 80.0));

echo "Course count: {$record->getCourseCount()}\n";
echo "Average: {$record->getAverage()}\n";
echo "DCIT 201 score & grade: {$record->getScore('DCIT 201')} -> {$record->getGrade('DCIT 201')}\n";
echo "MATH 223 score & grade: {$record->getScore('MATH 223')} -> {$record->getGrade('MATH 223')}\n";
echo "STAT 221 score & grade: {$record->getScore('STAT 221')} -> {$record->getGrade('STAT 221')}\n";
echo "Unadded course grade: {$record->getGrade('DCIT 209')}\n";

// Empty name check
try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo "Empty name caught: {$e->getMessage()}\n";
}

// Private $scores access check
try {
    // @phpstan-ignore-next-line
    $record->scores;
} catch (Throwable $e) {
    echo "Private \$scores access caught: {$e->getMessage()}\n";
}

// Readonly $studentId mutation check
try {
    // @phpstan-ignore-next-line
    $record->studentId = '99999999';
} catch (Throwable $e) {
    echo "Readonly \$studentId change caught: {$e->getMessage()}\n";
}