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