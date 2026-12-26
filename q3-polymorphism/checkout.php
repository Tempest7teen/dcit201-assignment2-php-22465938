<?php
// Name: Alvin Dziedzorm Avevor
// Student ID: 22465938
// Question 3: Polymorphism

declare(strict_types=1);

require_once 'PaymentMethod.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;
    return sprintf("Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f", $amount, $method->getName(), $fee, $total);
}