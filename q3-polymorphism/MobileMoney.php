<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 3

require_once 'PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private string $phoneNumber,
        private string $network = 'MTN MoMo'
    ) {
    }

    public function getName(): string
    {
        return $this->network;
    }

    public function pay(float $amount): string
    {
        return sprintf(
            'Paid GHS %.2f via %s (%s). Transaction fee: GHS %.2f',
            $amount,$this->network,
            $this->phoneNumber,$amount * 0.01
        );
    }
}