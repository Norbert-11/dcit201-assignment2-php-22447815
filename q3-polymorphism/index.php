<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q3 (Polymorphism - index.php)

declare(strict_types=1);

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';

$amount = 200.00;
$methods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4111222233331234'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . PHP_EOL;
    $totalFees += $method->getFee($amount);
}

echo sprintf('Total fees: GHS %.2f', $totalFees) . PHP_EOL;

try {
    new MobileMoney(Network::MTN, '12345');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
