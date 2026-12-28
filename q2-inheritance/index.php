<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q2 (Inheritance - index.php)

declare(strict_types=1);

require_once 'FoodItem.php';
require_once 'ElectronicItem.php';
require_once 'SmartPhone.php';

$today = '2026-12-28';

$jasmineRice = new FoodItem('Jasmine Rice', 120.0, 'FD-001', '2026-12-20');
$freshMilk = new FoodItem('Fresh Milk', 25.0, 'FD-002', '2027-01-15');

echo $jasmineRice->getSummary() . PHP_EOL;
echo "Jasmine Rice expired on {$today}: ";
var_export($jasmineRice->isExpired($today));
echo PHP_EOL;

echo $freshMilk->getSummary() . PHP_EOL;
echo "Fresh Milk expired on {$today}: ";
var_export($freshMilk->isExpired($today));
echo PHP_EOL;

$samsungTv = new ElectronicItem('Samsung TV', 3500.0, 'EL-001', 24);
echo $samsungTv->getSummary() . PHP_EOL;

$galaxyS25 = new SmartPhone('Samsung Galaxy S25', 6500.0, 'EL-002', 24, 256);
echo $galaxyS25->getSummary() . PHP_EOL;

echo "Original price: GHS " . number_format($galaxyS25->getPrice(), 2) . PHP_EOL;
$galaxyS25->applyDiscount(10.0);
echo "After 10% discount: " . $galaxyS25->getSummary() . PHP_EOL;

echo '$galaxyS25 instanceof Product: ';
var_export($galaxyS25 instanceof Product);
echo PHP_EOL;

echo 'SmartPhone parent class: ' . get_parent_class($galaxyS25) . PHP_EOL;
