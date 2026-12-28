<?php
declare(strict_types=1);

// Name: Gifty Ntow
// Student ID: 22461638
// Question 3: Polymorphism

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Payment: %s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

echo "CAMPUS SHOP CHECKOUT SYSTEM\n";
echo "===========================\n\n";

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$amount = 200.00;
$totalFees = 0.00;

foreach ($payments as $payment) {
    echo checkout($payment, $amount) . PHP_EOL;
    $totalFees += $payment->getFee($amount);
}

echo "\nTOTAL FEES: GHS " . number_format($totalFees, 2) . PHP_EOL;

// Test invalid mobile money number
echo "\nINVALID PHONE NUMBER TEST\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
    echo $invalidPayment->getName();
} catch (InvalidArgumentException $error) {
    echo "Invalid number rejected: " . $error->getMessage();
}

echo "\n\nTEST COMPLETED\n";