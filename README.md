# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

- **Name:** Norbert Taylor
- **Student ID:** 22447815
- **Repository:** https://github.com/Norbert-11/dcit201-assignment2-php-22447815
- **AI Usage:** AI assistance was used to review code functionality and Formatting of the Readme File

## Question 1: Encapsulation (Student Academic Record)

### How to run

```bash
cd q1-encapsulation
php index.php
```

### Output

```text
Add DCIT 201 (85.5): true
Add UGBS 302 (64.5): true
Add MATH 101 (75.0): true
Add invalid score (DCIT 202, 105.0): false
Add duplicate course (DCIT 201, 90.0): false
Add malformed course (DCIT201, 80.0): false
Course count (expected 3): 3
Average (expected 75.0): 75.0
DCIT 201 grade (expected A): A
UGBS 302 grade (expected C): C
MATH 101 grade (expected B+): B+
Missing course grade (expected N/A): N/A
Empty name rejected (InvalidArgumentException): Student name cannot be empty.
Invalid ID rejected (InvalidArgumentException): Student ID must be exactly 8 digits.
Private $scores blocked (Error): Cannot access private property StudentRecord::$scores
Readonly $studentId blocked (Error): Cannot modify readonly property StudentRecord::$studentId
```

### Answer

`private` controls who can access a property, while `readonly` prevents a property from being reassigned after initialization. In `StudentRecord`, `$studentId` is `public readonly` so external code can read the student's ID without changing it after construction, while `$scores` is `private` to prevent outside code from adding invalid scores or duplicate courses without going through `addScore()`.

## Question 2: Inheritance (Campus Shop Products)

### How to run

```bash
cd q2-inheritance
php index.php
```

### Output

```text
Jasmine Rice (FD-001) - GHS 120.00 (Expires: 2026-12-20)
Jasmine Rice expired on 2026-12-28: true
Fresh Milk (FD-002) - GHS 25.00 (Expires: 2027-01-15)
Fresh Milk expired on 2026-12-28: false
Samsung TV (EL-001) - GHS 3,500.00 (Warranty: 24 months)
Samsung Galaxy S25 (EL-002) - GHS 6,500.00 (Warranty: 24 months) - 256GB
Original price: GHS 6,500.00
After 10% discount: Samsung Galaxy S25 (EL-002) - GHS 5,850.00 (Warranty: 24 months) - 256GB
$galaxyS25 instanceof Product: true
SmartPhone parent class: ElectronicItem
```

### Expected fatal error

```text
PHP Fatal error: Cannot override final method Product::getSku()
```

### Answer

`$name` and `$price` are `protected` in `Product`, so `SmartPhone` can access them through inheritance. `$sku` is `private`, meaning only `Product` can access it directly, so subclasses must read it through `getSku()`. The error occurs because `getSku()` is marked `final`, preventing subclasses like `FoodItem` from overriding it and keeping SKU retrieval consistent across all products.

## Question 3: Polymorphism (Checkout Payment Methods)

### How to run

```bash
cd q3-polymorphism
php index.php
```

### Output

```text
Amount: GHS 200.00 | Method: Mobile Money (MTN - 0244123456) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 1234 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50
Total fees: GHS 10.50
Caught: Phone number must be 10 digits starting with 0.
```

### Answers

1. How does checkout produce different results without changing its code?

   The `checkout()` function accepts a `PaymentMethod` interface rather than a specific payment class. Each payment class implements the interface and provides its own version of `getName()` and `getFee()`. When `checkout()` calls these methods, PHP resolves them at runtime and executes the implementation belonging to the actual payment object. This is polymorphism.

2. What would you do to add a Gift Voucher payment method?

   I would create a `GiftVoucher` class that implements `PaymentMethod` and defines its own `getName()` and `getFee()`. I would not need to modify the interface, existing payment classes, or `checkout()`—only add the new `GiftVoucher` instance to the payment methods array.

## Question 4: Abstraction (Report Exporters)

### How to run

```bash
cd q4-abstraction
php index.php
```

### Output

```text
=== CSV Export ===
Student,Lab 1,Lab 2
Ama Mensah,85,90
Kofi Boateng,78,82
Akosua Owusu,92,88
Total rows: 3 (Generated on 2026-12-28)

=== Markdown Export ===
## Lab Scores Report
| Student | Lab 1 | Lab 2 |
| --- | --- | --- |
| Ama Mensah | 85 | 90 |
| Kofi Boateng | 78 | 82 |
| Akosua Owusu | 92 | 88 |
Total rows: 3 (Generated on 2026-12-28)

Saved CSV: q4-abstraction/output/lab-scores.csv
Saved Markdown: q4-abstraction/output/lab-scores.md

Caught Error: Cannot instantiate abstract class ReportExporter
```

### Answers

1. Why is `export()` declared `final`, while `formatHeader()`, `formatRow()`, and `formatFooter()` are `abstract`?

   `export()` is declared `final` to ensure that every exporter follows the same export process: preparing the header, formatting each row, and generating the footer. This prevents subclasses from changing the overall process. The other three methods are abstract because different exporters need different formatting. For example, CSV uses commas, while Markdown uses headings and table separators. Each subclass must provide its own implementation.

2. What is the difference between an interface, an abstract class, and a trait?

   An interface defines methods that implementing classes must provide, without defining how they work. An abstract class can contain both completed methods and abstract methods, allowing subclasses to share common functionality while implementing specific behaviour. A trait provides reusable methods that can be included in multiple classes without requiring inheritance.
```
