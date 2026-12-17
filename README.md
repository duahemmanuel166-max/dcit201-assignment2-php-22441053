# DCIT 201 Assignment 2 — Object-Oriented Programming in PHP

- **Full Name:** YOUR_FULL_NAME
- **Student ID:** 22457571
- **Repository Link:** https://github.com/duahemmanuel166-max/dcit201-assignment2-php-22457571
- **AI Usage Statement:** Used an AI assistant to help structure the PHP classes, test edge cases, and draft this README. All code was run and verified from the command line, and I can explain every line in a lab demo.

## How to Run Each Question

Open a terminal in the root repository folder (`dcit201-assignment2-php-22457571`) and run:

```bash
php q1-encapsulation/index.php
php q2-inheritance/index.php
php q3-polymorphism/index.php
php q4-abstraction/index.php

Outputs
Question 1 Output (q1-encapsulation/index.php)
Plaintext
Student: Ama Mensah (ID: 22457571)
Initial average: 0, Courses: 0
bool(true)
bool(true)
bool(true)
Score > 100 rejected: bool(false)
Duplicate course rejected: bool(false)
Bad course code rejected: bool(false)
Course count: 3
Average: 67.5
DCIT 201 score & grade: 84.5 -> A
MATH 223 score & grade: 76 -> B+
STAT 221 score & grade: 42 -> F
Unadded course grade: N/A
Empty name caught: Student name cannot be empty.
Private $scores access caught: Cannot access private property StudentRecord::$scores
Readonly $studentId change caught: Cannot modify readonly property StudentRecord::$studentId
Question 2 Output (q2-inheritance/index.php)
Plaintext
Jasmine Rice 5kg (FD-001) - GHS 120.00 - Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 35.00 - Expires: 2026-05-01
Electric Kettle (EL-010) - GHS 250.00 - Warranty: 12 months
Pixel 9a (SP-101) - GHS 4,800.00 - Warranty: 24 months - Storage: 128GB

Is Jasmine Rice 5kg (FD-001) - GHS 120.00 expired on 2026-12-17? bool(false)
Is Fresh Milk 1L (FD-002) - GHS 35.00 expired on 2026-12-17? bool(true)

After 15% discount on phone:
Pixel 9a (SP-101) - GHS 4,080.00 - Warranty: 24 months - Storage: 128GB

phone instanceof SmartPhone: bool(true)
phone instanceof ElectronicItem: bool(true)
phone instanceof Product: bool(true)
get_parent_class(SmartPhone): ElectronicItem
get_parent_class(ElectronicItem): Product
Question 3 Output (q3-polymorphism/index.php)
Plaintext
Method: Mobile Money (MTN - 0244123456) / Amount: GHS 200.00 / Fee: GHS 2.00 / Total: GHS 202.00
Method: Card ending in 4444 / Amount: GHS 200.00 / Fee: GHS 5.00 / Total: GHS 205.00
Method: Cash / Amount: GHS 200.00 / Fee: GHS 0.00 / Total: GHS 200.00
Method: Bank Transfer (GCB Bank) / Amount: GHS 200.00 / Fee: GHS 3.50 / Total: GHS 203.50

Total of all fees: GHS 10.50
Invalid mobile money number caught: Phone number must be 10 digits starting with 0.
Question 4 Output (q4-abstraction/index.php)
Plaintext
=== CSV EXPORT ===
Student,Score
Ama Mensah,88
Kwame Boateng,74
Esi Nyarko,91
Kofi Asante,65
Total records: 4 - Generated on 2026-12-17

=== MARKDOWN EXPORT ===
# DCIT 201 Lab 1 Scores

/ Student / Score /
/ --- / --- /
/ Ama Mensah / 88 /
/ Kwame Boateng / 74 /
/ Esi Nyarko / 91 /
/ Kofi Asante / 65 /

*Total records: 4 - Generated on 2026-12-17*

Saved CSV to: output/lab1-scores.csv
Saved MD to: output/lab1-scores.md

Abstract class instantiation caught: Cannot instantiate abstract class ReportExporter
Answers to Question Prompts
Question 1: private vs. readonly
private restricts access to a property so only code inside the declaring class can read or modify it directly.

readonly means a typed property can only be initialized once (such as in the constructor) and cannot be reassigned afterward—even if the property is public.

Why $studentId is public readonly and $scores is private: $studentId is safe to read from outside the class, but once a student record is created, the ID must never change. By contrast, $scores must stay private so scores can only be added through addScore() validation and read/calculated through methods like getScore(), getCourseCount(), getAverage(), and getGrade().

Question 2: Property Visibility and Overriding getSku()
Why SmartPhone can use $this->name but not $this->sku: $name is declared protected on Product, which lets Product and its child classes (ElectronicItem, SmartPhone) access it. $sku is private to Product, so subclasses cannot access $this->sku directly and must call getSku().

Overriding getSku() in FoodItem:

Plaintext
Fatal error: Cannot override final method Product::getSku()
Explanation: Because getSku() is marked final in Product, PHP forbids subclasses from overriding it so the SKU retrieval behavior cannot be altered in child classes.

Question 3: Polymorphism in checkout()
How checkout() produces different results without changing its code: checkout(PaymentMethod $method, float $amount) accepts any object implementing PaymentMethod and calls $method->getName() and $method->getFee($amount). At runtime, PHP executes the implementation belonging to whichever concrete class was passed in, without needing if, switch, or instanceof checks inside checkout().

Supporting a new payment type (such as a gift voucher): Add a new class (for example, GiftVoucher implements PaymentMethod) that implements getName() and getFee(float $amount). You do not need to modify the PaymentMethod interface or the checkout() function.

Question 4: final vs. abstract and OOP Roles
Why export() is final while formatHeader() and formatRow() are abstract: export() fixes the shared sequence of steps (header, rows, footer) so every exporter builds reports in the same order. formatHeader() and formatRow() are abstract because CSV and Markdown format headers and rows differently, forcing each subclass to provide its own format logic.

Roles of Interface, Abstract Class, and Trait:

Interface (Exportable): Defines the required public contract (export() and getFileExtension()) that any exporter must implement.

Abstract Class (ReportExporter): Holds shared properties ($title, $date), runs the final export() workflow, provides shared footer formatting, and declares abstract formatting methods.

Trait (Timestampable): Provides reusable timestamp generation (stamp()) that can be mixed into classes without using single inheritance.


