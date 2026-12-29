<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 2

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);
    }

    public function getSummary(): string
    {
        return parent::getSummary() . " | Storage: {$this->storageGb}GB";
    }
}