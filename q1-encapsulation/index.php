<?php
// Name: Alvin Dziedzorm Avevor
// Student ID: 22465938
// Question 1: Encapsulation

declare(strict_types=1);

require_once 'StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ": " . ($result ? "true" : "false") . "\n";
}

$record = new StudentRecord("22465938", "  Alvin Avevor  ");
echo "Student: " . $record->getName() . " (" . $record->studentId . ")\n";

show("Add DCIT 201 = 85", $record->addScore("DCIT 201", 85));
show("Add DCIT 203 = 72", $record->addScore("DCIT 203", 72));
show("Add CBAS 210 = 64.5", $record->addScore("CBAS 210", 64.5));
show("Add DCIT 207 = 105 (above 100)", $record->addScore("DCIT 207", 105));
show("Add DCIT 201 again (duplicate)", $record->addScore("DCIT 201", 90));
show("Add dcit201 (bad format)", $record->addScore("dcit201", 70));

echo "Courses: " . $record->getCourseCount() . "\n";
echo "Score for DCIT 203: " . $record->getScore("DCIT 203") . "\n";
echo "Average: " . $record->getAverage() . "\n";

echo "Grade for DCIT 201: " . $record->getGrade("DCIT 201") . "\n";
echo "Grade for DCIT 203: " . $record->getGrade("DCIT 203") . "\n";
echo "Grade for CBAS 210: " . $record->getGrade("CBAS 210") . "\n";
echo "Grade for DCIT 999: " . $record->getGrade("DCIT 999") . "\n";

$empty = new StudentRecord("11112222", "Ama Mensah");
echo "Average with no scores: " . $empty->getAverage() . "\n";

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name rejected: " . $e->getMessage() . "\n";
}

try {
    new StudentRecord("12345", "Kofi Boateng");
} catch (InvalidArgumentException $e) {
    echo "Bad ID rejected: " . $e->getMessage() . "\n";
}

try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Accessing \$scores failed: " . $e->getMessage() . "\n";
}

try {
    $record->studentId = "99999999";
} catch (Error $e) {
    echo "Changing \$studentId failed: " . $e->getMessage() . "\n";
}