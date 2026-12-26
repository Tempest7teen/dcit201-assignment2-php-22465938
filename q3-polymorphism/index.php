<?php
// Name: Alvin Dziedzorm Avevor
// Student ID: 22465938
// Question 3: Polymorphism

declare(strict_types=1);

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111114242"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$totalFees = 0.0;
foreach ($methods as $method) {
    echo checkout($method, 200) . "\n";
    $totalFees += $method->getFee(200);
}

echo "\n";
echo "Total of all fees: GHS " . sprintf("%.2f", $totalFees) . "\n";
echo "\n";

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Invalid mobile money number rejected: " . $e->getMessage() . "\n";
}