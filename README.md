# DCIT 201 Assignment 2: Object-Oriented Programming in PHP

- **Name:** Alvin Dziedzorm Avevor
- **Student ID:** 22465938
- **Repository:** https://github.com/Tempest7teen/dcit201-assignment2-php-22465938

## How to run

You need PHP 8.1 or newer. Each question is in its own folder and runs on its own. Open a terminal in the repository folder, then:

**Question 1: Encapsulation**
```
cd q1-encapsulation
php index.php
```

**Question 2: Inheritance**
```
cd q2-inheritance
php index.php
```

**Question 3: Polymorphism**
```
cd q3-polymorphism
php index.php
```

**Question 4: Abstraction**
```
cd q4-abstraction
php index.php
```

---

## Question 1: Encapsulation (Student Academic Record)

### Output
```
Student: Alvin Avevor (22465938)
Add DCIT 201 = 85: true
Add DCIT 203 = 72: true
Add CBAS 210 = 64.5: true
Add DCIT 207 = 105 (above 100): false
Add DCIT 201 again (duplicate): false
Add dcit201 (bad format): false
Courses: 3
Score for DCIT 203: 72
Average: 73.83
Grade for DCIT 201: A
Grade for DCIT 203: B
Grade for CBAS 210: C
Grade for DCIT 999: N/A
Average with no scores: 0
Empty name rejected: Name cannot be empty
Bad ID rejected: Student ID must be exactly 8 digits
Accessing $scores failed: Cannot access private property StudentRecord::$scores
Changing $studentId failed: Cannot modify readonly property StudentRecord::$studentId
```

### The difference between private and readonly

`private` controls **who** can use a property. Only code inside the class can read it or change it, and code outside the class cannot touch it at all.

`readonly` controls **when** a property can be changed. It can be set once, in the constructor, and after that it can never change, not even from inside the class. Who can read it still depends on its visibility (public, protected or private).

### Why $studentId is public readonly and $scores is private

The student ID is not secret, so other code is allowed to read it, which is why it is public. But it must never change after the record is created, which is why it is readonly. Together, everyone can see the ID but nobody can change it.

The scores need to change, because new courses are added over time, so they cannot be readonly. But they must only change through `addScore()`, which checks the course code format, the 0 to 100 range and duplicates. If `$scores` were public, any code could add an invalid score like 150 or change an existing one, so it is private and can only be reached through the class's methods.

---

## Question 2: Inheritance (Campus Shop Products)

### Output
```
Jasmine Rice 5kg (FD-001) - GHS 120.00 | Expires: 2027-06-30
Fresh Milk 1L (FD-002) - GHS 25.00 | Expires: 2026-12-20
Bluetooth Speaker (EL-001) - GHS 350.00 | Warranty: 6 months
Tecno Spark 20 (EL-002) - GHS 2400.00 | Warranty: 12 months | Storage: 128GB

Today is 2026-12-26
Rice expired? No
Milk expired? Yes

After 10% discount: Tecno Spark 20 (EL-002) - GHS 2160.00 | Warranty: 12 months | Storage: 128GB

SmartPhone is a Product? Yes
SmartPhone is an ElectronicItem? Yes
Parent of SmartPhone: ElectronicItem
Parent of ElectronicItem: Product
```

### Why SmartPhone can use $this->name but not $this->sku

`$name` is declared `protected` in Product. Protected properties can be used by the class itself and by every class that extends it, so SmartPhone (which extends ElectronicItem, which extends Product) can use `$this->name` directly.

`$sku` is declared `private` in Product. Private properties can only be used by code written inside Product itself, not even by its subclasses. SmartPhone can only get the SKU by calling `getSku()`, which is a public method of Product.

### Trying to override getSku() in FoodItem

I added this method to FoodItem:

```php
public function getSku(): string
{
    return "FAKE";
}
```

Error:
```
Fatal error: Cannot override final method Product::getSku() in C:\Users\DELL\Desktop\dcit201-assignment2-php-22465938\q2-inheritance\FoodItem.php on line 25
Stack trace:
#0 C:\Users\DELL\Desktop\dcit201-assignment2-php-22465938\q2-inheritance\index.php(8): require_once()
#1 {main}
```

`getSku()` is declared `final` in Product, and a final method cannot be overridden by any subclass. PHP stops as soon as it loads FoodItem, before any of the program runs. This protects the SKU, because no subclass can change what getSku() returns. I removed the method afterwards so the code runs again.

---

## Question 3: Polymorphism (Checkout Payment Methods)

### Output
```
Amount: GHS 200.00 | Method: MTN Mobile Money (0241234567) | Fee: GHS 2.00 | Total: GHS 202.00
Amount: GHS 200.00 | Method: Card ending in 4242 | Fee: GHS 5.00 | Total: GHS 205.00
Amount: GHS 200.00 | Method: Cash | Fee: GHS 0.00 | Total: GHS 200.00
Amount: GHS 200.00 | Method: Bank Transfer (GCB Bank) | Fee: GHS 3.50 | Total: GHS 203.50

Total of all fees: GHS 10.50

Invalid mobile money number rejected: Phone number must be 10 digits starting with 0
```

### How checkout() gives a different result for each object

checkout() only knows that it has been given a `PaymentMethod`. It calls `$method->getFee()` and `$method->getName()`, and PHP runs the version of those methods from the object's actual class. A MobileMoney object works out 1%, a CardPayment works out 2.5%, CashPayment returns 0 and BankTransfer returns a flat 3.50. The code inside checkout() never changes and never checks the type with if, switch or instanceof. Each object decides its own name and fee, and the interface guarantees that every payment method has both methods.

### Adding a new payment type such as a gift voucher

I would only need to **add** one new class, for example `GiftVoucher`, that implements the `PaymentMethod` interface and has its own `getName()` and `getFee()`. Then I would create a GiftVoucher object and pass it to checkout().

I would **not** need to change checkout(), the PaymentMethod interface, or any of the existing payment classes. checkout() already works with anything that implements PaymentMethod.

---

## Question 4: Abstraction (Report Exporters)

### Output
```
--- CSV ---
Student ID,Name,Lab 1,Lab 2,Total
22465938,Alvin Avevor,18,20,38
11112222,Ama Mensah,15,17,32
33334444,Kofi Boateng,19,16,35
Records: 3 | Generated on 2026-12-26

--- Markdown ---
# DCIT 201 Lab Scores

| Student ID | Name | Lab 1 | Lab 2 | Total |
| --- | --- | --- | --- | --- |
| 22465938 | Alvin Avevor | 18 | 20 | 38 |
| 11112222 | Ama Mensah | 15 | 17 | 32 |
| 33334444 | Kofi Boateng | 19 | 16 | 35 |

Records: 3 | Generated on 2026-12-26

Saved: output/lab-scores.csv
Saved: output/lab-scores.md

ReportExporter cannot be created: Cannot instantiate abstract class ReportExporter
```

The saved files are in `q4-abstraction/output`.

### Why export() is final while formatHeader() and formatRow() are abstract

The steps of exporting are the same for every format: the header, then one line for each row, then the footer. export() is `final` so that no subclass can change or break that order.

What is different between formats is how each step looks. CSV uses commas, while Markdown uses a heading and a table with pipes. So formatHeader() and formatRow() are `abstract`: ReportExporter leaves them empty, and every subclass must write its own version.

### The roles of the interface, the abstract class and the trait

- **Exportable (interface)** is the contract. It says what any exporter must be able to do: `export()` and `getFileExtension()`. saveReport() depends only on this interface, so it works with any exporter, including ones added later.
- **ReportExporter (abstract class)** holds the shared data and code: the title, the date, the footer and the fixed steps in export(). It leaves the format-specific parts abstract for CsvExporter and MarkdownExporter to fill in.
- **Timestampable (trait)** is a reusable piece of code, the stamp() method, that is copied into ReportExporter with `use`. It is not a parent class and not a contract, so it could also be used by classes that have nothing to do with exporting.

---

## AI use statement

I used Claude AI for assistance in this assignment. I asked questions about things I didn't understand, such as the php syntax, constructor property promotion, readonly, regular expressions, match, enums, traits and require_once. Claude also explained concepts and error messages, and helped me presents my ideas and points to write this README.