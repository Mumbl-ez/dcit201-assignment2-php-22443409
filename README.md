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