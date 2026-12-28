<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q2 (Inheritance - Product.php)

declare(strict_types=1);

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku,
    ) {
        if (trim($this->sku) === '') {
            throw new InvalidArgumentException('SKU cannot be empty.');
        }

        $this->setName($name);
        $this->setPrice($price);
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): void
    {
        $trimmed = trim($name);

        if ($trimmed === '') {
            throw new InvalidArgumentException('Product name cannot be empty.');
        }

        $this->name = $trimmed;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function setPrice(float $price): void
    {
        if ($price < 0.0 || is_nan($price)) {
            throw new InvalidArgumentException('Price cannot be negative.');
        }

        $this->price = $price;
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0.0 || $percent > 100.0 || is_nan($percent)) {
            throw new InvalidArgumentException('Discount percentage must be between 0 and 100.');
        }

        $this->price *= (1.0 - ($percent / 100.0));
    }

    public function getSummary(): string
    {
        return sprintf('%s (%s) - GHS %s', $this->name, $this->sku, number_format($this->price, 2));
    }
}
