<?php
// Name: Alvin Dziedzorm Avevor
// Student ID: 22465938
// Question 3: Polymorphism

declare(strict_types=1);

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}