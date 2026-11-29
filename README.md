# Campus LMS

A web-based management system for private campuses built with PHP (PDO), MySQL, and Bootstrap 5, featuring role-based access control for administrators and students.

## Features

- **Role-Based Authentication**: Secure session handling (`HttpOnly`, `SameSite=Lax`), password hashing (`password_hash` / `password_verify`), CSRF protection, and session regeneration on login.
- **Admin Dashboard**: Student and course statistics, recent registrations list, student search by NIC/name/course, record editing, CSRF-protected deletion, CSV export (`admin/export_students.php`), and campus notices management (`admin/notices.php`).
- **Student Portal**: Self-registration, profile view with contact updates, campus notices feed, printable Student ID Card (`student/id_card.php`), and password management.
- **Demo Seed Data**: Pre-seeded with 6 sample student accounts and 3 campus notices.
- **Responsive UI**: Bootstrap 5 and Font Awesome 6 layout.

## Tech Stack

- **Backend**: PHP 8+ (PDO with prepared statements)
- **Database**: MySQL / MariaDB (`InnoDB`, `utf8mb4`)
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5

## Setup Instructions

1. Clone the repository into your web server document root (`htdocs` or `www`):
   ```bash
   git clone https://github.com/<username>/campus-lms.git
   ```
2. Import [`database/schema.sql`](database/schema.sql) into MySQL/MariaDB.
3. Configure database credentials in `includes/config.php` (or via `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` environment variables; see `includes/config.example.php`).
4. Open `/campus-lms/` in your browser.

### Default Accounts (Local Development Only)

- **Admin**: Username `admin` / Password `password` (change immediately after first login)
- **Demo Students**: e.g. `kavindu.p` / `password`

## Project Structure

```text
/campus-lms/
├── admin/
│   ├── dashboard.php
│   ├── delete_student.php
│   ├── export_students.php
│   ├── notices.php
│   ├── search_student.php
│   └── update_student.php
├── assets/
│   ├── css/style.css
│   └── js/script.js
├── database/
│   └── schema.sql
├── includes/
│   ├── config.php
│   ├── config.example.php
│   ├── footer.php
│   └── header.php
├── student/
│   ├── change_password.php
│   ├── id_card.php
│   ├── profile.php
│   └── register.php
├── index.php
├── login.php
└── logout.php
```
