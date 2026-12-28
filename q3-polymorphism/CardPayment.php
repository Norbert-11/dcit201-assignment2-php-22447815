<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q3 (Polymorphism - CardPayment.php)

declare(strict_types=1);

require_once 'PaymentMethod.php';

class CardPayment implements PaymentMethod
{
    private string $lastFour;

    public function __construct(string $cardNumber)
    {
        $digitsOnly = preg_replace('/\D+/', '', $cardNumber) ?? '';

        if (strlen($digitsOnly) < 4) {
            throw new InvalidArgumentException('Card number must contain at least 4 digits.');
        }

        $this->lastFour = substr($digitsOnly, -4);
    }

    public function getName(): string
    {
        return sprintf('Card ending in %s', $this->lastFour);
    }

    public function getFee(float $amount): float
    {
        if ($amount < 0.0 || is_nan($amount)) {
            throw new InvalidArgumentException('Amount cannot be negative.');
        }

        return round($amount * 0.025, 2);
    }
}
