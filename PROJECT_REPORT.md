# ACADEMIC PROJECT REPORT
## COLLEGE INTERNSHIP MANAGEMENT SYSTEM

---

### 1. Title
**COLLEGE INTERNSHIP & CAMPUS PLACEMENT MANAGEMENT SYSTEM**  
A Relational Database Management System (DBMS) Web Application.

---

### 2. Abstract
The College Internship Management System is a web-based DBMS application designed to digitize and automate college placement cell workflows. It manages corporate partner onboarding, internship posting, student application tracking, technical interview scheduling, evaluation scorecards, and placement analytics. Built using PHP 8+, MySQL, HTML5, CSS3, and Vanilla JavaScript, the application enforces 3rd Normal Form database architecture, role-based access control (Admin, Faculty, Student), PDO prepared statement security, and real-time SQL analytical reporting.

---

### 3. Problem Statement
Traditional college placement processes rely on manual spreadsheets, paper resumes, and disjointed email threads. This leads to duplicate application errors, lack of visibility into student eligibility, delayed interview scheduling, inconsistent candidate evaluations, and complex manual placement reporting.

---

### 4. Objectives
1. Develop a normalized, secure MySQL database (`internship_management`) with 9 relational tables and foreign key constraints.
2. Implement multi-role authentication (Admin, Faculty, Student) with bcrypt password security.
3. Provide complete CRUD operations for Students, Faculty, Companies, Internships, Applications, Interviews, Evaluations, and Feedback modules.
4. Enforce strict data validation rules (e.g., single application per internship, 4-26 weeks duration, GPA 0.0-4.0, 1-5 rating scales).
5. Generate real-time SQL analytical reports calculating placement rates, average stipends, application status funnels, and candidate performance scores.

---

### 5. Scope
The application is designed for local deployment using XAMPP (Apache + MySQL + PHP) for college DBMS project demonstrations, placement cell administration, and academic evaluations.

---

### 6. Technology Stack
- **Frontend**: HTML5, Vanilla CSS3 (Custom Design System), Vanilla JavaScript (ES6)
- **Backend**: PHP 8+ (PDO Database Abstraction Layer)
- **Database**: MySQL RDBMS (InnoDB Engine, UTF-8 Encoding)
- **Local Server Environment**: XAMPP / Apache Web Server / phpMyAdmin

---

### 7. System Architecture
```
[ Client Browser (HTML5/CSS3/Vanilla JS) ]
                  │
                  ▼ HTTP Requests (GET/POST)
[ PHP 8+ Backend (Auth, Role Guard, Input Sanitization, PDO) ]
                  │
                  ▼ Prepared SQL Queries
[ MySQL Database (internship_management Schema, InnoDB, Foreign Keys) ]
```

---

### 8. Database Design & Tables Summary

The database `internship_management` consists of 9 normalized tables:
1. `users`: System login credentials, hashed passwords, roles (`admin`, `faculty`, `student`).
2. `students`: Student academic profiles, GPA, department, contact info, resume PDF file paths.
3. `faculty`: Faculty coordinator profiles and department affiliations.
4. `companies`: Corporate recruiter details and unique registration numbers (CIN/GST).
5. `internships`: Internship job postings, domains, stipends, duration, start/end dates, application deadlines.
6. `applications`: Student application submissions with composite `UNIQUE(student_id, internship_id)` constraint.
7. `interviews`: Scheduled technical interview rounds, interviewers, dates, times, and outcomes.
8. `evaluations`: Candidate scorecards evaluating technical skills, soft skills, teamwork, punctuality, and overall ratings (1-5 scale).
9. `feedback`: Post-internship reviews evaluating company culture, mentorship, and environment.

---

### 9. Entity-Relationship (ER) Description
- **users (1) → (1) students**: One-to-One linked profile mapping.
- **users (1) → (1) faculty**: One-to-One linked profile mapping.
- **companies (1) → (N) internships**: One company posts multiple internships.
- **students (1) → (N) applications**: One student submits multiple applications.
- **internships (1) → (N) applications**: One internship receives multiple applications.
- **applications (1) → (N) interviews**: One application can have multiple interview rounds.
- **applications (1) → (N) evaluations**: Scorecards assigned per application submission.

---

### 10. Implemented CRUD Operations

| Module | Create | Read | Update | Delete / Archive |
| :--- | :--- | :--- | :--- | :--- |
| **Students** | Register account & profile | Directory with search & branch filter | Edit GPA, phone, department | Soft Delete (`status = 'inactive'`) |
| **Faculty** | Add faculty account | Faculty list with managed count | Edit profile & department | Deactivate account |
| **Companies** | Add partner company | List with search bar | Edit contact info & location | Archive company (`status = 'archived'`) |
| **Internships** | Post internship | Search & multi-parameter filter | Edit details & approval status | Archive internship posting |
| **Applications** | Apply with PDF resume | Student & faculty submission list | Review & update status | Student withdraw application |
| **Interviews** | Schedule interview round | Interview calendar view | Reschedule & update outcome | Cancel interview |
| **Evaluations** | Submit 6-metric scorecard | Evaluation scorecards list | Modify evaluation scores | Delete scorecard record |
| **Feedback** | Submit program survey | View ratings & comments | N/A | N/A |

---

### 11. Validation & Constraint Matrix
1. **Duplicate Application Guard**: Enforced via `UNIQUE(student_id, internship_id)` and pre-insert PDO SELECT checks.
2. **Deadline & Date Checks**: Start date must be before end date; application deadline must not exceed start date.
3. **Duration Validation**: Minimum 4 weeks, maximum 26 weeks.
4. **GPA Limits**: Enforced strictly between 0.00 and 4.00.
5. **Rating Scales**: Enforced strictly between 1 and 5 for all evaluation and feedback metrics.
6. **PDF File Uploads**: Validates extension (`.pdf`) and size limit ($\le 5\text{MB}$).

---

### 12. Security Implementation
- **SQL Injection Prevention**: 100% PDO prepared statements across all database queries.
- **Password Hashing**: Cryptographic Bcrypt algorithm using `password_hash()` and `password_verify()`.
- **Session Authentication & Authorization**: Role guards (`require_login()`, `require_role()`).
- **XSS Protection**: HTML sanitization via `htmlspecialchars()` on all user outputs.

---

### 13. Reports & Analytical Queries
Uses MySQL aggregate queries (`COUNT`, `AVG`, `SUM`, `GROUP BY`, `CASE`, `INNER/LEFT JOIN`) to produce:
1. Placement Summary & Rate %
2. Application Funnel Breakdown
3. Company Hiring Performance Statistics
4. Internship Demand Metrics
5. Student Performance & Evaluation Rankings

---

### 14. Screenshots Placeholder Section

```
+-----------------------------------------------------------------------+
| [SCREENSHOT 1: Multi-Role Login Screen with Demo Autofill Credentials]|
+-----------------------------------------------------------------------+
| [SCREENSHOT 2: Admin / Faculty Dashboard with Live SQL Aggregate Cards]|
+-----------------------------------------------------------------------+
| [SCREENSHOT 3: Internship Directory with Multi-Parameter Search]      |
+-----------------------------------------------------------------------+
| [SCREENSHOT 4: Candidate Performance Evaluation Scorecard Form]       |
+-----------------------------------------------------------------------+
| [SCREENSHOT 5: Real-Time Placement Analytics & Reports Page]          |
+-----------------------------------------------------------------------+
```

---

### 15. Future Scope
- Integration with email notification gateways (PHPMailer / SMTP).
- PDF placement offer letter auto-generation.
- AI-based resume parsing and candidate skill matching.

---

### 16. Conclusion
The College Internship Management System provides a complete, robust, and beginner-friendly DBMS project demonstrating real-world database design principles, SQL queries, multi-role authorization, and web application architecture.
