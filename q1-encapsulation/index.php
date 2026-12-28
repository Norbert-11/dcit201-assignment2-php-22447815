<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q1 (Encapsulation - index.php)

declare(strict_types=1);

require_once 'StudentRecord.php';

$student = new StudentRecord('22447815', 'Norbert Taylor');

echo "Add DCIT 201 (85.5): ";
var_export($student->addScore('DCIT 201', 85.5));
echo PHP_EOL;

echo "Add UGBS 302 (64.5): ";
var_export($student->addScore('UGBS 302', 64.5));
echo PHP_EOL;

echo "Add MATH 101 (75.0): ";
var_export($student->addScore('MATH 101', 75.0));
echo PHP_EOL;

echo "Add invalid score (DCIT 202, 105.0): ";
var_export($student->addScore('DCIT 202', 105.0));
echo PHP_EOL;

echo "Add duplicate course (DCIT 201, 90.0): ";
var_export($student->addScore('DCIT 201', 90.0));
echo PHP_EOL;

echo "Add malformed course (DCIT201, 80.0): ";
var_export($student->addScore('DCIT201', 80.0));
echo PHP_EOL;

echo "Course count (expected 3): " . $student->getCourseCount() . PHP_EOL;
echo "Average (expected 75.0): " . number_format($student->getAverage(), 1) . PHP_EOL;
echo "DCIT 201 grade (expected A): " . $student->getGrade('DCIT 201') . PHP_EOL;
echo "UGBS 302 grade (expected C): " . $student->getGrade('UGBS 302') . PHP_EOL;
echo "MATH 101 grade (expected B+): " . $student->getGrade('MATH 101') . PHP_EOL;
echo "Missing course grade (expected N/A): " . $student->getGrade('STAT 112') . PHP_EOL;

try {
    new StudentRecord('22447815', '   ');
    echo "FAIL: Empty name was accepted" . PHP_EOL;
} catch (Throwable $e) {
    echo "Empty name rejected (" . $e::class . "): " . $e->getMessage() . PHP_EOL;
}

try {
    new StudentRecord('12345', 'Norbert Taylor');
    echo "FAIL: Invalid ID was accepted" . PHP_EOL;
} catch (Throwable $e) {
    echo "Invalid ID rejected (" . $e::class . "): " . $e->getMessage() . PHP_EOL;
}

try {
    $scores = $student->scores;
    echo "FAIL: Private \$scores was accessible" . PHP_EOL;
} catch (Throwable $e) {
    echo "Private \$scores blocked (" . $e::class . "): " . $e->getMessage() . PHP_EOL;
}

try {
    $student->studentId = '99999999';
    echo "FAIL: Readonly \$studentId was modified" . PHP_EOL;
} catch (Throwable $e) {
    echo "Readonly \$studentId blocked (" . $e::class . "): " . $e->getMessage() . PHP_EOL;
}
