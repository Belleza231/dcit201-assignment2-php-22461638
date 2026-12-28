<?php
declare(strict_types=1);

// Name: Gifty Ntow
// Student ID: 22461638
// Question 2: Inheritance

require_once __DIR__ . '/FoodItem.php';
require_once __DIR__ . '/ElectronicItem.php';
require_once __DIR__ . '/SmartPhone.php';

echo "CAMPUS SHOP PRODUCT MANAGEMENT\n";
echo "==============================\n\n";

// Create two food items
$food1 = new FoodItem("Jasmine Rice 5kg", 120.00, "FD-001", "2026-01-15");
$food2 = new FoodItem("Milk 1L", 25.00, "FD-002", "2027-06-30");

// Create an electronic item
$electronic = new ElectronicItem("Laptop", 4500.00, "EL-001", 24);

// Create a smartphone
$phone = new SmartPhone("Samsung Galaxy", 3500.00, "SP-001", 12, 256);

// Print product summaries
echo "PRODUCT DETAILS\n";
echo $food1->getSummary() . PHP_EOL;
echo $food2->getSummary() . PHP_EOL;
echo $electronic->getSummary() . PHP_EOL;
echo $phone->getSummary() . PHP_EOL;

// Check expiry dates
echo "\nEXPIRY CHECK\n";
echo "Jasmine Rice expired: ";
var_export($food1->isExpired("2026-12-28"));

echo "\nMilk expired: ";
var_export($food2->isExpired("2026-12-28"));

// Apply discount to smartphone
echo "\n\nSMARTPHONE DISCOUNT\n";
echo "Before discount: " . $phone->getSummary() . PHP_EOL;

$phone->applyDiscount(10);

echo "After 10% discount: " . $phone->getSummary() . PHP_EOL;

// Demonstrate inheritance
echo "\nINHERITANCE TEST\n";

var_export($phone instanceof Product);

echo "\nParent class of SmartPhone: ";
echo get_parent_class($phone);

echo "\nSmartPhone is a Product: ";
echo is_subclass_of($phone, Product::class) ? "Yes" : "No";

echo "\n\nTEST COMPLETED\n";