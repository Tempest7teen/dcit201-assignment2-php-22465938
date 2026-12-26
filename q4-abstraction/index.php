<?php
// Name: Alvin Dziedzorm Avevor
// Student ID: 22465938
// Question 4: Abstraction

declare(strict_types=1);

require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';
require_once 'saveReport.php';

$rows = [
    ["Student ID" => "22465938", "Name" => "Alvin Avevor", "Lab 1" => 18, "Lab 2" => 20, "Total" => 38],
    ["Student ID" => "11112222", "Name" => "Ama Mensah", "Lab 1" => 15, "Lab 2" => 17, "Total" => 32],
    ["Student ID" => "33334444", "Name" => "Kofi Boateng", "Lab 1" => 19, "Lab 2" => 16, "Total" => 35],
];

$csv = new CsvExporter("DCIT 201 Lab Scores", "2026-12-26");
$markdown = new MarkdownExporter("DCIT 201 Lab Scores", "2026-12-26");

echo "--- CSV ---\n";
echo $csv->export($rows);
echo "\n";

echo "--- Markdown ---\n";
echo $markdown->export($rows);
echo "\n";

echo "Saved: " . saveReport($csv, $rows, "lab-scores") . "\n";
echo "Saved: " . saveReport($markdown, $rows, "lab-scores") . "\n";
echo "\n";

try {
    new ReportExporter("Test", "2026-12-26");
} catch (Error $e) {
    echo "ReportExporter cannot be created: " . $e->getMessage() . "\n";
}