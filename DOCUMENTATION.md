# COLLEGE INTERNSHIP MANAGEMENT SYSTEM
## DBMS Viva Guide & Core Theoretical Concepts

---

## 1. Project Conceptual Overview

### What is the College Internship Management System?
The **College Internship Management System** is a web-based database application built to streamline campus placement, internship posting, application processing, interview scheduling, performance evaluations, and recruiter feedback. It enforces role-based access control (Admin, Faculty, Student) and implements full CRUD functionality against a MySQL relational database.

---

## 2. Core DBMS Concepts Applied

### Why MySQL?
MySQL is an open-source, highly efficient Relational Database Management System (RDBMS) that supports ACID properties (Atomicity, Consistency, Isolation, Durability), foreign key constraints, index structures, and SQL standard queries.

### What is a Primary Key?
A **Primary Key (PK)** is a column (or set of columns) that uniquely identifies each row in a database table. In this project:
- `user_id` uniquely identifies each row in `users`.
- `student_id` uniquely identifies each row in `students`.
- `application_id` uniquely identifies each application in `applications`.

### What is a Foreign Key?
A **Foreign Key (FK)** is a field in one table that references the Primary Key of another table, establishing a logical link and enforcing referential integrity.
Examples in this project:
- `students.user_id` → `users.user_id`
- `internships.company_id` → `companies.company_id`
- `applications.student_id` → `students.student_id`

### What is Database Normalization?
Normalization is the process of organizing database attributes and tables to minimize data redundancy and avoid insertion, update, and deletion anomalies.
This system is normalized up to **3rd Normal Form (3NF)**:
- **1NF**: All table columns hold atomic scalar values.
- **2NF**: All non-key attributes are fully functionally dependent on primary keys.
- **3NF**: No transitive dependencies exist (e.g., student department details belong in `students`, company contact details belong in `companies`).

### What are the Entity Relationships?
1. **One-to-One (1:1)**: `users` to `students` (Each user account maps to exactly one student profile).
2. **One-to-Many (1:N)**: `companies` to `internships` (One company can post multiple internships).
3. **Many-to-Many (M:N)**: `students` to `internships` resolved via the associative entity `applications`.
4. **One-to-Many (1:N)**: `applications` to `interviews` (An application can have multiple interview rounds).
5. **One-to-Many (1:N)**: `applications` to `evaluations`.

### What is CRUD?
CRUD stands for the four basic operations of persistent storage:
- **Create**: SQL `INSERT INTO` (e.g., Student registering or submitting an application).
- **Read**: SQL `SELECT` with `WHERE`, `JOIN`, `GROUP BY` (e.g., Viewing internships or generating reports).
- **Update**: SQL `UPDATE` (e.g., Changing application status or student profile).
- **Delete**: SQL `DELETE` or Soft-Delete (setting `status = 'inactive'` or `'archived'`).

### What is a JOIN in SQL?
A `JOIN` clause combines records from two or more tables based on a related column.
- **INNER JOIN**: Returns rows with matching values in both tables (e.g., joining `applications` and `students`).
- **LEFT JOIN**: Returns all rows from the left table and matched rows from the right table (e.g., listing all students even if they haven't applied yet).

### Why are Constraints Used?
Constraints enforce business rules and data integrity directly at the database level:
- `NOT NULL`: Ensures essential fields like student name or user email cannot be empty.
- `CHECK`: Ensures GPA is between 0.00 and 4.00, and evaluation ratings are between 1 and 5.
- `FOREIGN KEY ... ON DELETE CASCADE / SET NULL`: Maintains referential integrity when parent records are modified.

### What is a UNIQUE Constraint?
A `UNIQUE` constraint ensures all values in a column or set of columns are distinct across the table.
In this project:
- `users.email` is `UNIQUE`.
- `applications(student_id, internship_id)` has a composite `UNIQUE` constraint to prevent duplicate applications.

### How Does Duplicate Application Prevention Work?
1. **Database Level**: A composite unique constraint `UNIQUE KEY (student_id, internship_id)` is defined on `applications`.
2. **PHP Backend Level**: Before inserting, PHP executes a prepared statement `SELECT application_id FROM applications WHERE student_id = ? AND internship_id = ?`. If rows exist, execution stops and a user-friendly error is returned.

### How Does Frontend-Backend-Database Communication Work?
1. **Frontend**: HTML5 forms collect user input; JS validates format client-side.
2. **HTTP Request**: Forms send POST/GET requests to PHP backend handlers.
3. **Backend Processing**: PHP validates input, checks session authorization, and connects to MySQL using PDO.
4. **Database Execution**: MySQL executes prepared SQL statements safely.
5. **Response**: PHP processes result arrays, renders HTML views, and returns HTTP responses.

### How are Passwords Stored Safely?
Passwords are **NEVER** stored as plain text. PHP's built-in `password_hash($password, PASSWORD_BCRYPT)` function hashes passwords using the Secure Bcrypt algorithm with automatic salt generation. During login, `password_verify($password, $hash)` verifies the input against the stored hash safely against timing attacks.

---

## 3. Top 20 DBMS Viva Questions & Answers

#### Q1: What is the primary objective of this project?
**Ans:** To build a centralized database system for managing college placement processes, including student profiles, corporate recruiters, internship applications, interview schedules, performance scorecards, and placement analytics.

#### Q2: What database engine did you use, and why?
**Ans:** MySQL with the InnoDB storage engine because InnoDB supports ACID transactions, foreign key constraints, row-level locking, and crash recovery.

#### Q3: Explain the structure of your `applications` table.
**Ans:** The `applications` table links `student_id` (FK) and `internship_id` (FK). It stores `resume` file path, `cover_letter`, `status` (pending/shortlisted/accepted/rejected/withdrawn), and timestamps. It contains a composite `UNIQUE(student_id, internship_id)` key.

#### Q4: How do you prevent SQL Injection in your PHP code?
**Ans:** By using **PDO Prepared Statements** with parameterized queries (using `?` placeholders) and turning off `PDO::ATTR_EMULATE_PREPARES`. Input values are transmitted separately from the SQL command structure.

#### Q5: What is the difference between soft delete and hard delete in your project?
**Ans:** Hard delete uses `DELETE FROM table`, permanently removing data. Soft delete sets `status = 'inactive'` or `'archived'`, preserving historical application integrity while hiding records from active listings.

#### Q6: How do you handle file uploads for student resumes?
**Ans:** Resumes are uploaded via multipart form data. PHP validates that the file extension is `.pdf` and size is $\le$ 5MB. Files are saved in `uploads/resumes/` with unique names (`resume_{student_id}_{timestamp}.pdf`), and only the filename string is saved in MySQL.

#### Q7: What SQL aggregate functions are used in your reports module?
**Ans:** `COUNT()`, `AVG()`, `SUM()`, along with `GROUP BY`, `ORDER BY`, `HAVING`, and conditional `CASE` expressions.

#### Q8: What happens if a company record is deleted?
**Ans:** Due to `FOREIGN KEY ON DELETE CASCADE`, associated internships and applications are cleanly deleted or archived, maintaining database consistency without orphan records.

#### Q9: How is role-based authorization implemented?
**Ans:** PHP session variables (`$_SESSION['role']`) store user roles. Page controllers invoke `require_role(['admin', 'faculty'])` to block unauthorized access.

#### Q10: How do you calculate the placement success rate in SQL?
**Ans:** `(SUM(CASE WHEN status = 'accepted' THEN 1 ELSE 0 END) * 100.0 / NULLIF(COUNT(DISTINCT student_id), 0))`.

#### Q11: Why is `user_id` stored separately in `users` and `students`?
**Ans:** To implement authentication separation (Single Responsibility Principle). `users` handles credentials and system login roles, while `students` holds domain-specific academic attributes.

#### Q12: How do you validate that GPA is between 0.00 and 4.00?
**Ans:** Server-side via PHP comparison `($gpa >= 0.0 && $gpa <= 4.0)` and database-side using a MySQL `CHECK (gpa >= 0.00 AND gpa <= 4.00)` constraint.

#### Q13: What is the purpose of `htmlspecialchars()` in PHP?
**Ans:** It converts special characters to HTML entities, preventing Cross-Site Scripting (XSS) attacks when rendering user input in HTML views.

#### Q14: Explain the `UNIQUE(student_id, internship_id)` constraint.
**Ans:** It is a composite unique index ensuring no student can create more than one row in `applications` for the same internship.

#### Q15: How are interview schedules validated?
**Ans:** PHP checks that `interview_date` is greater than or equal to current date `CURDATE()` and not after the internship application deadline.

#### Q16: What is an associative table in database design?
**Ans:** A bridge table used to break down Many-to-Many relationships into two One-to-Many relationships. In our project, `applications` acts as an associative entity between `students` and `internships`.

#### Q17: What is the benefit of `password_hash()` over `md5()`?
**Ans:** `md5()` is computationally fast and vulnerable to rainbow table attacks. `password_hash()` uses Cryptographic Bcrypt with adaptive work factor and cryptographic salts.

#### Q18: What is the difference between `WHERE` and `HAVING` in SQL?
**Ans:** `WHERE` filters individual rows before grouping; `HAVING` filters aggregated group summary rows after `GROUP BY`.

#### Q19: How do search filters work in `internships/index.php`?
**Ans:** PHP builds dynamic SQL queries appending `AND column LIKE ?` clauses based on user-selected criteria and executes them using prepared PDO statements.

#### Q20: What is referential integrity?
**Ans:** A property of relational databases guaranteeing that foreign key values always refer to a valid, existing primary key row in the parent table.
