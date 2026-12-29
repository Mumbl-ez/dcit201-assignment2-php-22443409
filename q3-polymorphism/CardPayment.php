<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 3

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    public function __construct(
        private string $cardHolder,
        private string $lastFourDigits
    ) {
    }

    public function getName(): string
    {
        return 'Card Payment';
    }

    public function pay(float $amount): string
    {
        return sprintf(
            'Paid GHS %.2f via Card ending in %s (%s). Processing fee: GHS %.2f',
            $amount,$this->lastFourDigits,
            $this->cardHolder,$amount * 0.025
        );
    }
}