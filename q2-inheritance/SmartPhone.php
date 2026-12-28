<?php
// Name: Norbert Taylor
// Student ID: 22447815
// Question: Q2 (Inheritance - SmartPhone.php)

declare(strict_types=1);

require_once 'ElectronicItem.php';

class SmartPhone extends ElectronicItem
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        int $warrantyMonths,
        private int $storageGb,
    ) {
        parent::__construct($name, $price, $sku, $warrantyMonths);

        $this->setStorageGb($storageGb);
    }

    public function getStorageGb(): int
    {
        return $this->storageGb;
    }

    public function setStorageGb(int $storageGb): void
    {
        if ($storageGb <= 0) {
            throw new InvalidArgumentException('Storage capacity must be greater than 0 GB.');
        }

        $this->storageGb = $storageGb;
    }

    public function getSummary(): string
    {
        return sprintf('%s - %dGB', parent::getSummary(), $this->storageGb);
    }

}
