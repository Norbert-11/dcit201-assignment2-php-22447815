<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q3 (Polymorphism - CashPayment.php)

declare(strict_types=1);

require_once 'PaymentMethod.php';

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        if ($amount < 0.0 || is_nan($amount)) {
            throw new InvalidArgumentException('Amount cannot be negative.');
        }

        return 0.0;
    }
}
