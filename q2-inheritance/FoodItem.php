<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q2 (Inheritance - FoodItem.php)

declare(strict_types=1);

require_once 'Product.php';

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate,
    ) {
        parent::__construct($name, $price, $sku);

        $this->setExpiryDate($expiryDate);
    }

    public function getExpiryDate(): string
    {
        return $this->expiryDate;
    }

    public function setExpiryDate(string $expiryDate): void
    {
        $date = DateTimeImmutable::createFromFormat('Y-m-d', $expiryDate);
        $errors = DateTimeImmutable::getLastErrors();

        if (
            $date === false
            || $date->format('Y-m-d') !== $expiryDate
            || ($errors !== false && ($errors['warning_count'] > 0 || $errors['error_count'] > 0))
        ) {
            throw new InvalidArgumentException('Expiry date must be a valid YYYY-MM-DD date.');
        }

        $this->expiryDate = $expiryDate;
    }

    public function isExpired(string $today): bool
    {
        $todayDate = DateTimeImmutable::createFromFormat('Y-m-d', $today);
        $todayErrors = DateTimeImmutable::getLastErrors();

        if (
            $todayDate === false
            || $todayDate->format('Y-m-d') !== $today
            || ($todayErrors !== false && ($todayErrors['warning_count'] > 0 || $todayErrors['error_count'] > 0))
        ) {
            throw new InvalidArgumentException('Today date must be a valid YYYY-MM-DD date.');
        }

        $expiry = DateTimeImmutable::createFromFormat('Y-m-d', $this->expiryDate);

        return $todayDate > $expiry;
    }

    public function getSummary(): string
    {
        return sprintf('%s (Expires: %s)', parent::getSummary(), $this->expiryDate);
    }


}
