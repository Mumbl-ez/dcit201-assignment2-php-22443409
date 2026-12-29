<?php
declare(strict_types=1);

// Name: Michael Asomani Quaning
// Student ID: 22443409
// Question: 2

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

echo "=== Campus Shop Products ===\n";

$today = '2026-12-28';

$expiredRice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2026-10-15');
$freshMilk = new FoodItem('Evaporated Milk', 25.50, 'FD-002', '2027-06-30');
$laptop = new ElectronicItem('HP Laptop 15', 6500.00, 'EL-101', 12);
$phone = new SmartPhone('Galaxy S25 Ultra', 12000.00, 'SP-201', 24, 512);

echo $expiredRice->getSummary() . "\n";
echo $freshMilk->getSummary() . "\n";
echo $laptop->getSummary() . "\n";
echo $phone->getSummary() . "\n\n";

echo "Is {$expiredRice->getSku()} expired on {$today}? " . ($expiredRice->isExpired($today) ? 'Yes' : 'No') . "\n";
echo "Is {$freshMilk->getSku()} expired on {$today}? " . ($freshMilk->isExpired($today) ? 'Yes' : 'No') . "\n\n";

echo "Applying 10% discount to smartphone...\n";
$phone->applyDiscount(10);
echo $phone->getSummary() . "\n\n";

echo "Is SmartPhone an instance of Product? " . ($phone instanceof Product ? 'Yes' : 'No') . "\n";
echo "Parent class of SmartPhone: " . get_parent_class($phone) . "\n";
echo "Parent class of ElectronicItem: " . get_parent_class(ElectronicItem::class) . "\n";
