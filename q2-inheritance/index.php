<?php
// Name: Alvin Dziedzorm Avevor
// Student ID: 22465938
// Question 2: Inheritance

declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'SmartPhone.php';

$today = "2026-12-26";

$rice = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2027-06-30");
$milk = new FoodItem("Fresh Milk 1L", 25.00, "FD-002", "2026-12-20");
$speaker = new ElectronicItem("Bluetooth Speaker", 350.00, "EL-001", 6);
$phone = new SmartPhone("Tecno Spark 20", 2400.00, "EL-002", 12, 128);

echo $rice->getSummary() . "\n";
echo $milk->getSummary() . "\n";
echo $speaker->getSummary() . "\n";
echo $phone->getSummary() . "\n";
echo "\n";

echo "Today is " . $today . "\n";
echo "Rice expired? " . ($rice->isExpired($today) ? "Yes" : "No") . "\n";
echo "Milk expired? " . ($milk->isExpired($today) ? "Yes" : "No") . "\n";
echo "\n";

$phone->applyDiscount(10);
echo "After 10% discount: " . $phone->getSummary() . "\n";
echo "\n";

echo "SmartPhone is a Product? " . ($phone instanceof Product ? "Yes" : "No") . "\n";
echo "SmartPhone is an ElectronicItem? " . ($phone instanceof ElectronicItem ? "Yes" : "No") . "\n";
echo "Parent of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent of ElectronicItem: " . get_parent_class('ElectronicItem') . "\n";