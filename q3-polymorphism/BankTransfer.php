<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q3 (Polymorphism - BankTransfer.php)

declare(strict_types=1);

require_once 'PaymentMethod.php';

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName,
    ) {
        $bankName = trim($bankName);

        if ($bankName === '') {
            throw new InvalidArgumentException('Bank name cannot be empty.');
        }

        $this->bankName = $bankName;
    }

    public function getName(): string
    {
        return sprintf('Bank Transfer (%s)', $this->bankName);
    }

    public function getFee(float $amount): float
    {
        if ($amount < 0.0 || is_nan($amount)) {
            throw new InvalidArgumentException('Amount cannot be negative.');
        }

        return 3.5;
    }
}
