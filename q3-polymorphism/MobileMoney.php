<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q3 (Polymorphism - MobileMoney.php)

declare(strict_types=1);

require_once 'Network.php';
require_once 'PaymentMethod.php';

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone,
    ) {
        $phone = trim($phone);

        if (preg_match('/^0\d{9}$/', $phone) !== 1) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }

        $this->phone = $phone;
    }

    public function getName(): string
    {
        return sprintf('Mobile Money (%s - %s)', $this->network->value, $this->phone);
    }

    public function getFee(float $amount): float
    {
        if ($amount < 0.0 || is_nan($amount)) {
            throw new InvalidArgumentException('Amount cannot be negative.');
        }

        return round($amount * 0.01, 2);
    }
}
