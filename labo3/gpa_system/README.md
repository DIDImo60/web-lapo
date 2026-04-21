# Academic GPA Management System
**Lab 3 — Web Development, 2nd Year LMD**

## Requirements
- PHP 8.1+
- MySQL 5.7+ / MariaDB 10.4+
- A web server (Apache / Nginx) **or** PHP's built-in server

---

## Setup

### 1. Database
```sql
-- In MySQL/phpMyAdmin, run:
SOURCE schema.sql;
```
Or via CLI:
```bash
mysql -u root -p < schema.sql
```

### 2. Configure database credentials
Edit `config.php`:
```php
define('DB_HOST', 'localhost');
define('DB_NAME', 'gpa_system');
define('DB_USER', 'root');
define('DB_PASS', '');
```

### 3. Run
**PHP built-in server (development):**
```bash
cd gpa_system/
php -S localhost:8000
# Open http://localhost:8000
```

**Apache:** Place the folder in `htdocs/` or `www/` and visit `http://localhost/gpa_system/`.

---

## Default Login
| Role  | Email                     | Password   |
|-------|---------------------------|------------|
| Admin | admin@university.dz       | password   |

> The seed password in schema.sql is the bcrypt hash of `password`.  
> Change it immediately via Admin → Professors after first login.

---

## Project Structure
```
gpa_system/
├── index.php              ← Front controller (?page= routing)
├── config.php             ← PDO connection + requireRole() + flash()
├── schema.sql             ← Database schema + seed admin
├── models/
│   ├── User.php
│   ├── Semester.php
│   ├── Course.php
│   ├── Enrollment.php
│   ├── Assignment.php
│   ├── Grade.php
│   └── GPA.php
├── controllers/
│   ├── AuthController.php
│   ├── AdminController.php
│   ├── ProfessorController.php
│   └── StudentController.php
├── views/
│   ├── login.php
│   ├── _header.php
│   ├── _footer.php
│   ├── admin/
│   │   ├── _sidebar.php
│   │   ├── dashboard.php
│   │   ├── semesters.php
│   │   ├── courses.php
│   │   ├── professors.php
│   │   ├── students.php
│   │   ├── enrollments.php
│   │   └── assignments.php
│   ├── professor/
│   │   └── grades.php
│   └── student/
│       ├── dashboard.php
│       └── history.php
├── api/
│   ├── grades.php         ← Professor AJAX endpoint
│   └── gpa.php            ← Student AJAX endpoint + CSV export
└── public/
    ├── css/style.css
    └── js/
        ├── professor.js   ← jQuery grade entry
        └── student.js     ← jQuery GPA display + Chart.js
```

---

## Workflow Quick Guide

### Admin
1. Create semesters → set one active
2. Create courses (linked to a semester)
3. Create professor accounts
4. Create student accounts
5. Assign professors to courses (Assignments page)
6. Enroll students in semesters (Enrollments page, checkbox list)

### Professor
1. Log in → select semester → select course
2. Grade dropdowns appear for each enrolled student
3. Click **Save Grades** — GPA is recomputed automatically via AJAX

### Student
1. Log in → Dashboard shows current semester grades + GPA
2. History page shows all semesters with a Chart.js line chart
3. Click **Export CSV** to download full grade history

---

## Security Notes
- All DB access uses PDO prepared statements — no SQL injection risk
- All output escaped with `htmlspecialchars()` — no XSS risk
- Passwords hashed with `PASSWORD_BCRYPT`
- Session timeout after 30 minutes of inactivity
- Every controller and API endpoint calls `requireRole()` first
- API endpoints return proper HTTP status codes (401, 403, 400)

---

## GPA Scale
| Grade | Points |
|-------|--------|
| A     | 4.0    |
| B     | 3.0    |
| C     | 2.0    |
| D     | 1.0    |
| F     | 0.0    |

**Formula:** `GPA = Σ(grade × credits) / Σcredits`

| GPA Range | Interpretation  |
|-----------|----------------|
| ≥ 3.7     | Distinction     |
| ≥ 3.0     | Merit           |
| ≥ 2.0     | Pass            |
| < 2.0     | Fail            |
