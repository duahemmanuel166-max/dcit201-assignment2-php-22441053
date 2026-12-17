<?php

declare(strict_types=1);

/**
 * Name: Emmanuel Duah
 * Student ID: 22441053
 * Question: 3 - Polymorphism (Checkout Payment Methods)
 */

enum Network: string
{
    case MTN = 'MTN';
    case Telecel = 'Telecel';
    case AirtelTigo = 'AirtelTigo';
}

interface PaymentMethod
{
    public function getName(): string;

    public function getFee(float $amount): float;
}

class MobileMoney implements PaymentMethod
{
    public function __construct(
        private Network $network,
        private string $phone,
    ) {
        if (!preg_match('/^0[0-9]{9}$/', $this->phone)) {
            throw new InvalidArgumentException('Phone number must be 10 digits starting with 0.');
        }
    }

    public function getName(): string
    {
        return 'Mobile Money (' . $this->network->value . ' - ' . $this->phone . ')';
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.01, 2);
    }
}

class CardPayment implements PaymentMethod
{
    private string $lastFour;

    public function __construct(string $cardNumber)
    {
        $digits = preg_replace('/[^0-9]/', '', $cardNumber) ?? '';
        if (strlen($digits) < 4) {
            throw new InvalidArgumentException('Card number must have at least 4 digits.');
        }

        $this->lastFour = substr($digits, -4);
    }

    public function getName(): string
    {
        return 'Card ending in ' . $this->lastFour;
    }

    public function getFee(float $amount): float
    {
        return round($amount * 0.025, 2);
    }
}

class CashPayment implements PaymentMethod
{
    public function getName(): string
    {
        return 'Cash';
    }

    public function getFee(float $amount): float
    {
        return 0.0;
    }
}

class BankTransfer implements PaymentMethod
{
    public function __construct(
        private string $bankName,
    ) {
    }

    public function getName(): string
    {
        return 'Bank Transfer (' . $this->bankName . ')';
    }

    public function getFee(float $amount): float
    {
        return 3.50;
    }
}

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        'Method: %s / Amount: GHS %s / Fee: GHS %s / Total: GHS %s',
        $method->getName(),
        number_format($amount, 2),
        number_format($fee, 2),
        number_format($total, 2)
    );
}

// --- Testing ---
/** @var PaymentMethod[] $methods */
$methods = [
    new MobileMoney(Network::MTN, '0244123456'),
    new CardPayment('4111222233334444'),
    new CashPayment(),
    new BankTransfer('GCB Bank'),
];

$amount = 200.00;
$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, $amount) . "\n";
    $totalFees += $method->getFee($amount);
}

echo "\nTotal of all fees: GHS " . number_format($totalFees, 2) . "\n";

// Invalid mobile money number test
try {
    new MobileMoney(Network::Telecel, '233201234567');
} catch (Throwable $e) {
    echo "Invalid mobile money number caught: {$e->getMessage()}\n";
}