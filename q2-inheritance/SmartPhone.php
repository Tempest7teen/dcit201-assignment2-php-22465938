<?php
// Name: Alvin Dziedzorm Avevor
// Student ID: 22465938
// Question 2: Inheritance

declare(strict_types=1);

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    private int $storageGb;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths, int $storageGb)
    {
        parent::__construct($name, $price, $sku, $warrantyMonths);
        $this->storageGb = $storageGb;
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: " . $this->storageGb . "GB";
    }
}