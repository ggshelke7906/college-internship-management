# COLLEGE INTERNSHIP MANAGEMENT SYSTEM
> A Complete DBMS Project built with HTML5, CSS3, Vanilla JavaScript, PHP 8+, and MySQL.

---

## 🚀 Quick Setup Instructions (XAMPP Environment)

### STEP 1: Install XAMPP
Download and install **XAMPP** (with Apache, PHP 8+, and MySQL/phpMyAdmin) from [apachefriends.org](https://www.apachefriends.org/).

### STEP 2: Start Apache & MySQL Services
1. Open the **XAMPP Control Panel**.
2. Click **Start** next to **Apache**.
3. Click **Start** next to **MySQL**.

---

### STEP 3: Copy Project Files
Extract or copy the entire project folder `college-internship-management` into your XAMPP web root folder:
```
C:\xampp\htdocs\college-internship-management
```

---

### STEP 4: Open phpMyAdmin
Open your web browser and navigate to:
```
http://localhost/phpmyadmin/
```

---

### STEP 5: Import Database Schema & Sample Data
1. Click **New** in phpMyAdmin (left panel).
2. Create a new database named: `internship_management` (Collation: `utf8mb4_unicode_ci`).
3. Select `internship_management` from the left menu.
4. Click the **Import** tab at the top.
5. Click **Choose File** and select the database SQL file:
   `C:\xampp\htdocs\college-internship-management\sql\database.sql`
6. Click **Import** (or **Go**) at the bottom.

*(Note: If you load `http://localhost/college-internship-management/` directly, the system will also automatically attempt to auto-create the database and schema if MySQL is running!)*

---

### STEP 6: Open the Application
Open your browser and navigate to:
```
http://localhost/college-internship-management/
```

---

### STEP 7: Log In Using Sample Demonstration Credentials

| Role | Email Address | Password |
| :--- | :--- | :--- |
| **Administrator** | `admin@college.com` | `Admin@123` |
| **Faculty Coordinator** | `faculty@college.com` | `Faculty@123` |
| **Student Candidate** | `student@college.com` | `Student@123` |

*(Note: On the login page, you can also click the quick demo credential links to auto-fill the login fields!)*

---

## 🔧 Database Credentials Configuration
If your XAMPP MySQL root password is not blank, edit `database.php`:

```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'YOUR_MYSQL_PASSWORD'); // Set your password here
define('DB_NAME', 'internship_management');
```

---

## 📁 Key File Map

```
college-internship-management/
├── database.php             # Reusable PDO MySQL connection with prepared statement settings
├── auth.php                 # Authentication, role permissions, and input sanitization helpers
├── login.php                # Multi-role authentication page (password_verify)
├── dashboard.php            # Dynamic role-based dashboard with live SQL COUNT cards
├── profile.php              # User profile & resume PDF upload controller
├── students/                # Student CRUD (index, add, edit, soft-delete)
├── faculty/                 # Faculty CRUD (index, add, edit, deactivate)
├── companies/               # Company CRUD (index, add, edit, archive)
├── internships/             # Internship CRUD & Multi-filter search (index, add, edit, archive)
├── applications/            # Application CRUD with duplicate constraint checks & PDF upload
├── interviews/              # Interview scheduling & evaluation rounds
├── evaluations/             # Candidate performance scorecards (1 to 5 scale)
├── feedback/                # Student & recruiter program reviews
├── reports/                 # Analytical reports powered by SQL aggregate queries (COUNT, AVG, SUM, GROUP BY)
├── sql/
│   ├── database.sql         # Database schema, table structures, constraints, & seed data
│   └── reports.sql          # Advanced SQL analytical queries
├── docs/
│   └── ER_DIAGRAM.md        # Mermaid ER Diagram
├── README.md                # Setup instructions guide
├── DOCUMENTATION.md         # DBMS Viva guide & 20 Viva questions
└── PROJECT_REPORT.md        # Complete academic project report
```
