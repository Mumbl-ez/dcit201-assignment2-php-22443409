<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 1

require_once 'StudentRecord.php';

echo "=== Testing StudentRecord ===\n";

$student = new StudentRecord('22443409', 'Michael Asomani Quaning');
echo "Student: {$student->getName()} ({$student->studentId})\n\n";

// Valid scores
echo "Add DCIT 201 (85): " . ($student->addScore('DCIT 201', 85) ? 'true' : 'false') . "\n";
echo "Add MATH 223 (72): " . ($student->addScore('MATH 223', 72) ? 'true' : 'false') . "\n";
echo "Add STAT 221 (66): " . ($student->addScore('STAT 221', 66) ? 'true' : 'false') . "\n\n";

// Invalid scores
echo "Add score above 100 (DCIT 203, 105): " . ($student->addScore('DCIT 203', 105) ? 'true' : 'false') . "\n";
echo "Add duplicate course (DCIT 201, 90): " . ($student->addScore('DCIT 201', 90) ? 'true' : 'false') . "\n";
echo "Add bad course code (dcit205, 80): " . ($student->addScore('dcit205', 80) ? 'true' : 'false') . "\n\n";

// Summary
echo "Course count: " . $student->getCourseCount() . "\n";
echo "Average: " . $student->getAverage() . "\n";
echo "Grade for DCIT 201: " . $student->getGrade('DCIT 201') . "\n";
echo "Grade for MATH 223: " . $student->getGrade('MATH 223') . "\n";
echo "Grade for STAT 221: " . $student->getGrade('STAT 221') . "\n";
echo "Grade for DCIT 299 (not added): " . $student->getGrade('DCIT 299') . "\n\n";

// Exception / Error checks
try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Caught empty name: " . $e->getMessage() . "\n";
}

try {
    $student->scores['DCIT 999'] = 100;
} catch (Error $e) {
    echo "Caught private property access: " . $e->getMessage() . "\n";
}

try {
    $student->studentId = '99999999';
} catch (Error $e) {
    echo "Caught readonly modification: " . $e->getMessage() . "\n";
}