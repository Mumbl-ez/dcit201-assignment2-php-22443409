<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 3

require_once 'PaymentMethod.php';

class CashOnDelivery implements PaymentMethod
{
    public function __construct(
        private string $deliveryAddress
    ) {
    }

    public function getName(): string
    {
        return 'Cash on Delivery';
    }

    public function pay(float $amount): string
    {
        return sprintf(
            'GHS %.2f due in cash upon delivery to %s. No transaction fee.',
            $amount,$this->deliveryAddress
        );
    }
}