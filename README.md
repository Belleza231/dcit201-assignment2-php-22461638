# DCIT 201 – Assignment 2: Object-Oriented Programming Principles in PHP

## Student Information

- Student Name: Gifty Ntow
- Student ID: 22461638
- Course Code: DCIT 201
- Programming Language: PHP

## GitHub Repository

[DCIT 201 Assignment 2 – PHP](https://github.com/Belleza231/dcit201-assignment2-php-22461638)



# Project Structure

The assignment is divided into four folders:

1. `q1-encapsulation` – Encapsulation
2. `q2-inheritance` – Inheritance
3. `q3-polymorphism` – Polymorphism
4. `q4-abstraction` – Abstraction

Each folder contains PHP classes and an `index.php` file for testing.

# How to Run the Programs

Make sure PHP is installed on your computer.

Open PowerShell in the main assignment folder and use the following commands.

### Question 1: Encapsulation

bash
php q1-encapsulation/index.php


### Question 2: Inheritance

bash
php q2-inheritance/index.php

### Question 3: Polymorphism

bash
php q3-polymorphism/index.php


### Question 4: Abstraction

bash
php q4-abstraction/index.php




# QUESTION 1: ENCAPSULATION

## Program Output

text
STUDENT ACADEMIC RECORD
========================
Student Name: Gifty Ntow
Student ID: 22461638

ADDING COURSE SCORES
bool(true)
bool(true)
bool(true)

TESTING INVALID SCORES
Score above 100: bool(false)
Duplicate course: bool(false)
Bad course code: bool(false)

ACADEMIC RESULTS
Number of courses: 3
Average score: 76
DCIT 201 Grade: A
DCIT 202 Grade: B+
DCIT 203 Grade: C+
DCIT 205 Grade: N/A

TESTING ENCAPSULATION
Empty name rejected: Name cannot be empty.
Private scores protected: Cannot access from outside.
Readonly student ID protected: Cannot be changed.

TEST COMPLETED


## Explanation: Private and Readonly

The `private` access modifier allows a property or method to be accessed only inside the class where it is declared. This protects sensitive information from being accessed directly outside the class.

The `readonly` modifier allows a property to be assigned only once. After it has been initialized, its value cannot be changed.

The `$studentId` property is public readonly because it needs to be accessible outside the class for reading, but it should not be changed after the student record is created.

The `$scores` property is private because scores should only be added or accessed through controlled methods that validate the information.



# QUESTION 2: INHERITANCE

## Program Output

text
CAMPUS SHOP PRODUCT MANAGEMENT
==============================

PRODUCT DETAILS
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expiry Date: 2026-01-15
Milk 1L (FD-002) - GHS 25.00 | Expiry Date: 2027-06-30
Laptop (EL-001) - GHS 4500.00 | Warranty: 24 months
Samsung Galaxy (SP-001) - GHS 3500.00 | Warranty: 12 months | Storage: 256GB

EXPIRY CHECK
Jasmine Rice expired: true
Milk expired: false

SMARTPHONE DISCOUNT
Before discount: Samsung Galaxy (SP-001) - GHS 3500.00 | Warranty: 12 months | Storage: 256GB
After 10% discount: Samsung Galaxy (SP-001) - GHS 3150.00 | Warranty: 12 months | Storage: 256GB

INHERITANCE TEST
true
Parent class of SmartPhone: ElectronicItem
SmartPhone is a Product: Yes

TEST COMPLETED


## Why SmartPhone Can Access `$this->name` but Not `$this->sku`

The `$name` property is protected in the Product class. Protected properties can be accessed inside the class and its subclasses. Therefore, SmartPhone can access `$this->name` through inheritance.

The `$sku` property is private. Private properties can only be accessed directly inside the class where they are declared. Therefore, SmartPhone cannot access `$this->sku` directly. It must use the public `getSku()` method inherited from Product.

## Attempting to Override getSku()

The `getSku()` method in Product is declared final. This means subclasses cannot override or redefine it.

If I try to declare another `getSku()` method inside FoodItem, PHP produces an error similar to:

text
Fatal error: Cannot override final method Product::getSku()


This happens because the final keyword prevents subclasses from changing the implementation of that method.



# QUESTION 3: POLYMORPHISM

## Program Output

text
CAMPUS SHOP CHECKOUT SYSTEM
===========================

Payment: Mobile Money (MTN) - 0241234567 | Amount: GHS 200.00 | Fee: GHS 2.00 | Total: GHS 202.00
Payment: Card ending in 3456 | Amount: GHS 200.00 | Fee: GHS 5.00 | Total: GHS 205.00
Payment: Cash Payment | Amount: GHS 200.00 | Fee: GHS 0.00 | Total: GHS 200.00
Payment: Bank Transfer (GCB Bank) | Amount: GHS 200.00 | Fee: GHS 3.50 | Total: GHS 203.50

TOTAL FEES: GHS 10.50

INVALID PHONE NUMBER TEST
Invalid number rejected: Phone number must be 10 digits starting with 0.

TEST COMPLETED


## How checkout() Uses Polymorphism

The checkout() function accepts any object that implements the PaymentMethod interface.

Although the function does not change, each payment object provides its own implementation of getName() and getFee().

For example, Mobile Money charges 1%, Card Payment charges 2.5%, Cash Payment charges no fee, and Bank Transfer charges a flat fee of GHS 3.50.

This is polymorphism because different objects respond differently to the same method calls.

## Adding a New Payment Method

To support a new payment type such as a gift voucher, I would create a new class called GiftVoucher that implements the PaymentMethod interface.

The class would provide its own getName() and getFee() methods.

I would not need to change the existing checkout() function because it already accepts any object that implements the PaymentMethod interface.



# QUESTION 4: ABSTRACTION

## Program Output

text
STUDENT REPORT EXPORT SYSTEM
============================

CSV REPORT
----------
Student,Course,Score
Gifty Ntow,DCIT 201,85
Ama Mensah,DCIT 201,78
Kofi Asare,DCIT 201,92
3 records
Generated on 2026-12-28

MARKDOWN REPORT
---------------
# Student Lab Scores

| Student | Course | Score |
| --- | --- | --- |
| Gifty Ntow | DCIT 201 | 85 |
| Ama Mensah | DCIT 201 | 78 |
| Kofi Asare | DCIT 201 | 92 |
3 records
Generated on 2026-12-28

SAVING REPORTS
CSV saved to: q4-abstraction/output/student_scores.csv
Markdown saved to: q4-abstraction/output/student_scores.md

ABSTRACTION TEST
Cannot instantiate ReportExporter: Cannot instantiate abstract class ReportExporter

TEST COMPLETED


## Why export() Is Final While formatHeader() and formatRow() Are Abstract

The export() method is final because it contains the common steps required to generate a report. These steps include creating the header, formatting each row and adding the footer.

Making it final prevents subclasses from changing the main export process.

The formatHeader() and formatRow() methods are abstract because different exporters need different formatting styles.

For example, CsvExporter separates values with commas, while MarkdownExporter uses Markdown headings and tables.

## Comparing the Interface, Abstract Class and Trait

**Interface:**

The Exportable interface defines the methods that every report exporter must provide. It ensures that all exporters follow the same structure.

**Abstract Class:**

The ReportExporter abstract class provides shared properties and methods for report generation. It also defines abstract methods that subclasses must implement.

**Trait:**

The Timestampable trait provides reusable functionality for adding a generation date to reports. It allows the same method to be reused without creating another parent class.



# CONCLUSION

This assignment demonstrates the four major Object-Oriented Programming principles in PHP.

- Encapsulation protects data using access modifiers.
- Inheritance allows classes to reuse properties and methods from parent classes.
- Polymorphism allows different objects to respond differently to the same method calls.
- Abstraction hides implementation details and provides a common structure for related classes.

The four questions were implemented and tested successfully using PHP.
