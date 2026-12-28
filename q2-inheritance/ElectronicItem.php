<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q2 (Inheritance - ElectronicItem.php)

declare(strict_types=1);

require_once 'Product.php';

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths,
    ) {
        parent::__construct($name, $price, $sku);

        $this->setWarrantyMonths($warrantyMonths);
    }

    public function getWarrantyMonths(): int
    {
        return $this->warrantyMonths;
    }

    public function setWarrantyMonths(int $warrantyMonths): void
    {
        if ($warrantyMonths < 0) {
            throw new InvalidArgumentException('Warranty months cannot be negative.');
        }

        $this->warrantyMonths = $warrantyMonths;
    }

    public function getSummary(): string
    {
        $unit = $this->warrantyMonths === 1 ? 'month' : 'months';

        return sprintf('%s (Warranty: %d %s)', parent::getSummary(), $this->warrantyMonths, $unit);
    }
}
