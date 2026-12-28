<?php
// Name: GIFTY AFUA AHEMAH NTOW
// Student ID: 22461638
// Question 1: Encapsulation

declare(strict_types=1);

require_once 'StudentRecord.php';

echo "STUDENT ACADEMIC RECORD\n";
echo "========================\n";

$record = new StudentRecord("22461638", "Gifty Ntow");

echo "Student Name: " . $record->getName() . "\n";
echo "Student ID: " . $record->studentId . "\n\n";

echo "ADDING COURSE SCORES\n";

var_dump($record->addScore("DCIT 201", 85.0));
var_dump($record->addScore("DCIT 202", 78.0));
var_dump($record->addScore("DCIT 203", 65.0));

echo "\nTESTING INVALID SCORES\n";

echo "Score above 100: ";
var_dump($record->addScore("DCIT 204", 120.0));

echo "Duplicate course: ";
var_dump($record->addScore("DCIT 201", 90.0));

echo "Bad course code: ";
var_dump($record->addScore("dcit201", 70.0));

echo "\nACADEMIC RESULTS\n";

echo "Number of courses: " . $record->getCourseCount() . "\n";
echo "Average score: " . $record->getAverage() . "\n";

echo "DCIT 201 Grade: " . $record->getGrade("DCIT 201") . "\n";
echo "DCIT 202 Grade: " . $record->getGrade("DCIT 202") . "\n";
echo "DCIT 203 Grade: " . $record->getGrade("DCIT 203") . "\n";
echo "DCIT 205 Grade: " . $record->getGrade("DCIT 205") . "\n";

echo "\nTESTING ENCAPSULATION\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    echo $record->scores;
} catch (Error $e) {
    echo "Private scores protected: Cannot access from outside.\n";
}

try {
    $record->studentId = "12345678";
} catch (Error $e) {
    echo "Readonly student ID protected: Cannot be changed.\n";
}

echo "\nTEST COMPLETED\n";