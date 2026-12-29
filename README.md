# dcit201-assignment2-php-22443409

- **Full Name:** Michael Asomani Quaning
- **Student ID:** 22443409
- **Public Repository:** https://github.com/Mumbl-ez/dcit201-assignment2-php-22443409

## How to Run Each Question

From the repository root folder, run each question from the command line:

- **Question 1 (Encapsulation):**
  cd q1-encapsulation
  php index.php
- **Question 2 (Inheritance):**
  cd q2-inheritance
  php index.php
- **Question 3 (Polymorphism):**
  cd q3-polymorphism
  php index.php
- **Question 4 (Abstraction):**
  cd q4-abstraction
  php index.php


## Question 1: Encapsulation (`q1-encapsulation`)

### Output
```text
=== Testing StudentRecord ===
Student: Michael Asomani Quaning (22443409)

Add DCIT 201 (85): true
Add MATH 223 (72): true
Add STAT 221 (66): true

Add score above 100 (DCIT 203, 105): false
Add duplicate course (DCIT 201, 90): false
Add bad course code (dcit205, 80): false

Course count: 3
Average: 74.33
Grade for DCIT 201: A
Grade for MATH 223: B
Grade for STAT 221: C+
Grade for DCIT 299 (not added): N/A

Caught empty name: Name cannot be empty.
Caught private property access: Cannot access private property StudentRecord::$scores
Caught readonly modification: Cannot modify readonly property StudentRecord::$studentId
```
### Answer
Difference between private and readonly:
private controls visibility, only code inside the same class can read or modify the property. readonly controls mutability, the property can be assigned only
once and cannot be changed afterward, even from inside the class.

Why $studentId is public readonly while $scores is private:
A student ID never changes once created, so making it public readonly allows external code to read it safely without needing a getter, while preventing anyone from modifying it. By contrast, $scores must remain modifiable over time (as new courses are added via addScore()), so it cannot be readonly; making it private ensures outside code cannot directly add invalid scores, overwrite existing ones, or bypass validation.


## Question 2: Inheritance (`q2-inheritance`)

### Output
```text
=== Campus Shop Products ===
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2026-10-15
Evaporated Milk (FD-002) - GHS 25.50 | Expires: 2027-06-30
HP Laptop 15 (EL-101) - GHS 6500.00 | Warranty: 12 months
Galaxy S25 Ultra (SP-201) - GHS 12000.00 | Warranty: 24 months | Storage: 512GB

Is FD-001 expired on 2026-12-28? Yes
Is FD-002 expired on 2026-12-28? No

Applying 10% discount to smartphone...
Galaxy S25 Ultra (SP-201) - GHS 10800.00 | Warranty: 24 months | Storage: 512GB

Is SmartPhone an instance of Product? Yes
Parent class of SmartPhone: ElectronicItem
Parent class of ElectronicItem: Product
```

### Answer
Why SmartPhone can use $this->name but not $this->sku:
In Product, $name is declared protected, which means it is visible inside Product and all subclasses that inherit from it (ElectronicItem, SmartPhone). $sku is declared private, which restricts direct access strictly to Product itself—subclasses cannot read or modify it directly and must use the inherited getSku() method instead.

Fatal error: Cannot override final method Product::getSku() in ...\FoodItem.php on line ...
Because getSku() is marked final in Product, PHP forbids any subclass from changing its implementation. This guarantees that every product's SKU is returned accurately and cannot be altered by a child class.


## Question 3: Polymorphism (`q3-polymorphism`)

### Output
```text
=== Campus Shop Checkout (Polymorphism) ===
[MTN MoMo] Paid GHS 250.00 via MTN MoMo (0241234567). Transaction fee: GHS 2.50
[Card Payment] Paid GHS 250.00 via Card ending in 4821 (Michael Asomani Quaning). Processing fee: GHS 6.25
[Cash on Delivery] GHS 250.00 due in cash upon delivery to Bani Hostel, University of Ghana. No transaction fee.
```

### Answer
How checkout() gives a different result for each object without changing its code: 
checkout() type-hints the PaymentMethod interface instead of a specific class. At runtime, PHP uses dynamic dispatch (polymorphism) to call the getName() and pay() implementations belonging to whichever concrete object (MobileMoney, CardPayment, or CashOnDelivery) was passed in.

Adding a new payment type (e.g., a Gift Voucher):
To support a new payment method, I would only need to create a new class (e.g., GiftVoucher) that implements PaymentMethod and defines getName() and pay(). I would not need to change PaymentMethod or the checkout() function at all.


## Question 4: Abstraction (`q4-abstraction`)

### Output
```text
# Semester Results (CSV)
Course,Score,Grade
DCIT 201,85,A
MATH 223,72,B
STAT 221,66,C+
Generated: 2026-12-29 01:48:45 | Total rows: 3

=== Semester Results (Text) ===
- DCIT 201   | Score:  85 | Grade: A
- MATH 223   | Score:  72 | Grade: B
- STAT 221   | Score:  66 | Grade: C+
Generated: 2026-12-29 01:48:45 | Total rows: 3
```

### Answer
Why export() is final while formatHeader() and formatRow() are abstract: 
Making export() final enforces a consistent export workflow (header → rows → footer) across every subclass so no child class can accidentally skip a step or break the structure. Making formatHeader() and formatRow() abstract forces each concrete subclass (CsvExporter, TextExporter) to provide its own formatting rules without altering the overall process.

Roles of the interface, abstract class and trait
Interface (Exportable): Defines a strict contract—any class implementing it must provide an export(array $rows): string method.

Abstract class (ReportExporter): Provides shared structure, state ($title), and a fixed template method (export()), while leaving format-specific details abstract for subclasses to implement.

Trait (Timestampable): Enables horizontal code reuse by mixing the getTimestamp() helper method into ReportExporter without using up inheritance.


## AI Tool Usage Statement

I used an AI assistant (Gemini) while working on this assignment to help me set up the repository structure, install and locate the PHP CLI interpreter on Windows, troubleshoot errors in IntelliJ IDEA and PowerShell, draft the explanations and formatting for this README.md file. I ran, tested, and verified the code and outputs locally for each question before committing them to GitHub.