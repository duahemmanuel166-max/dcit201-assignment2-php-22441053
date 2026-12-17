<?php

declare(strict_types=1);

/**
 * Name: Emmanuel Duah
 * Student ID: 22441053
 * Question: 2 - Inheritance (Campus Shop Products)
 */

class Product
{
    public function __construct(
        protected string $name,
        protected float $price,
        private string $sku,
    ) {
    }

    final public function getSku(): string
    {
        return $this->sku;
    }

    final public function getPrice(): float
    {
        return $this->price;
    }

    final public function getSummary(): string
    {
        return sprintf(
            '%s (%s) - GHS %s',
            $this->name,
            $this->sku,
            number_format($this->price, 2)
        );
    }

    public function applyDiscount(float $percent): void
    {
        if ($percent < 0.0 || $percent > 100.0) {
            throw new InvalidArgumentException('Discount percentage must be between 0 and 100.');
        }

        $this->price = $this->price * (1.0 - ($percent / 100.0));
    }

    public function getDetailedSummary(): string
    {
        return $this->getSummary();
    }
}

class FoodItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        private string $expiryDate,
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function isExpired(string $today): bool
    {
        return $today > $this->expiryDate;
    }

    public function getDetailedSummary(): string
    {
        return $this->getSummary() . ' - Expires: ' . $this->expiryDate;
    }
}

class ElectronicItem extends Product
{
    public function __construct(
        string $name,
        float $price,
        string $sku,
        protected int $warrantyMonths,
    ) {
        parent::__construct($name, $price, $sku);
    }

    public function getDetailedSummary(): string
    {
        return $this->getSummary() . ' - Warranty: ' . $this->warrantyMonths . ' months';
    }
}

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
    }

    public function getDetailedSummary(): string
    {
        return parent::getDetailedSummary() . ' - Storage: ' . $this->storageGb . 'GB';
    }
}

// --- Testing ---
$today = '2026-12-17';

$rice = new FoodItem('Jasmine Rice 5kg', 120.00, 'FD-001', '2027-06-30');
$milk = new FoodItem('Fresh Milk 1L', 35.00, 'FD-002', '2026-05-01');
$kettle = new ElectronicItem('Electric Kettle', 250.00, 'EL-010', 12);
$phone = new SmartPhone('Pixel 9a', 4800.00, 'SP-101', 24, 128);

echo $rice->getDetailedSummary() . "\n";
echo $milk->getDetailedSummary() . "\n";
echo $kettle->getDetailedSummary() . "\n";
echo $phone->getDetailedSummary() . "\n\n";

echo 'Is ' . $rice->getSummary() . " expired on {$today}? ";
var_dump($rice->isExpired($today));

echo 'Is ' . $milk->getSummary() . " expired on {$today}? ";
var_dump($milk->isExpired($today));

// Apply 15% discount to SmartPhone (inherited from Product)
$phone->applyDiscount(15.0);
echo "\nAfter 15% discount on phone:\n";
echo $phone->getDetailedSummary() . "\n\n";

// Inheritance checks
echo 'phone instanceof SmartPhone: ';
var_dump($phone instanceof SmartPhone);

echo 'phone instanceof ElectronicItem: ';
var_dump($phone instanceof ElectronicItem);

echo 'phone instanceof Product: ';
var_dump($phone instanceof Product);

echo 'get_parent_class(SmartPhone): ' . get_parent_class($phone) . "\n";
echo 'get_parent_class(ElectronicItem): ' . get_parent_class(ElectronicItem::class) . "\n";