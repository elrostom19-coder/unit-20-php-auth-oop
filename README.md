# School & Student Portal - Unit 20 (PHP Level 2)

Authentication and security layer for the Unit 19 portal, built for the Grade 3 Semester 1 field training guide, Unit 20. PDO connections, hashed passwords, sessions and role-based access control on top of the same `students` table.

## Files

| File | Purpose |
| --- | --- |
| `config.php` | PDO connection to `school_db` inside a `try`/`catch` |
| `auth_check.php` | Session protection used by every private page |
| `register.php` | Creates an account: sanitized username, hashed password, role |
| `login.php` | Verifies the password and stores the session, then redirects by role |
| `logout.php` | Clears and destroys the session |
| `nav.php` | Navigation bar with the signed-in name and a Logout link |
| `index.php` | Admin dashboard: add, list and delete students (admin only) |
| `student.php` | Result check for signed-in users |
| `owner.php` | Owner report: totals, pass rate and every result (owner only) |
| `sql/school_db.sql` | Creates `school_db`, the `users` table with `ENUM('admin','owner','student')`, the `students` table and the three accounts |

## Requirements

XAMPP (Apache + MySQL/phpMyAdmin) or any PHP 8 + MySQL setup.

## Setup

1. Copy this folder into `C:\xampp\htdocs` and rename it `school_portal_l2`.
2. Start Apache and MySQL from the XAMPP Control Panel.
3. Import `sql/school_db.sql` in phpMyAdmin. The `users` table is `id`, `username` (VARCHAR 50, unique), `password` (VARCHAR 255) and `role` (`ENUM('admin','owner','student')`, default `student`).
4. `config.php` connects as `root` with an empty password. Change it there if your MySQL uses a password.

## Accounts

| Username | Password | Lands on |
| --- | --- | --- |
| `admin` | `Admin@123` | `index.php` - admin dashboard |
| `owner` | `Owner@123` | `owner.php` - owner report |
| `student` | `Student@123` | `student.php` - result check |

New accounts can be created on `register.php` with any of the three roles. Passwords are stored with `password_hash()` and checked with `password_verify()`, never compared as plain text.
