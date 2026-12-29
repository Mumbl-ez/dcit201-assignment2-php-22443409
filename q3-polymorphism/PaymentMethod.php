<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 3

interface PaymentMethod
{
    public function getName(): string;
    public function pay(float $amount): string;
}