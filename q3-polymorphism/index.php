<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 3

require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashOnDelivery.php';

function checkout(PaymentMethod $method, float$amount): void
{
    echo "[{$method->getName()}] " . $method->pay($amount) . "\n";
}

echo "=== Campus Shop Checkout (Polymorphism) ===\n";

$methods = [
    new MobileMoney('0241234567', 'MTN MoMo'),
    new CardPayment('Michael Asomani Quaning', '4821'),
    new CashOnDelivery('Bani Hostel, University of Ghana'),
];

$amount = 250.00;

foreach ($methods as$method) {
    checkout($method,$amount);
}
