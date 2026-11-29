# Campus LMS

A web-based campus management system built with **PHP (PDO)**, **MySQL**, and **Bootstrap 5**, featuring role-based portals for administrators and students.

![PHP](https://img.shields.io/badge/PHP-8%2B-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-8.0-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

## Preview

![Campus LMS Preview](docs/preview.png)

## Key Features

- **Role-Based Authentication**: Secure session handling (`HttpOnly`, `SameSite=Lax`), `password_hash` verification, session regeneration on login, and CSRF protection.
- **Admin Dashboard**: Student and course statistics, recent registrations table, multi-field search (NIC, name, course), record editing, CSRF-protected deletion, and CSV export (`admin/export_students.php`).
- **Campus Notices**: Publish and manage campus-wide announcements from the admin panel (`admin/notices.php`) with automatic feed display in student profiles.
- **Student Portal**: Self-registration, contact info updates, password management, and a printable Student ID Card (`student/id_card.php`).
- **Demo Seed Data**: Pre-seeded with 6 sample student accounts and 3 campus notices in [`database/schema.sql`](database/schema.sql).

## Tech Stack

- **Backend**: PHP 8+ (PDO with prepared statements)
- **Database**: MySQL / MariaDB (`InnoDB`, `utf8mb4`)
- **Frontend**: HTML5, CSS3, JavaScript, Bootstrap 5, Font Awesome 6

## Quick Start

1. Clone the repository into your web server document root (`htdocs` or `www`):
   ```bash
   git clone https://github.com/pushpikaodisha/campus-lms.git
   ```
2. Import [`database/schema.sql`](database/schema.sql) into MySQL/MariaDB.
3. Configure database credentials in `includes/config.php` (or via `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS` environment variables; see [`includes/config.example.php`](includes/config.example.php)).
4. Open `http://localhost/campus-lms/` (or run `php -S localhost:8000`).

### Demo Accounts (Local Development Only)

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `password` |
| Student | `kavindu.p` | `password` |

## Project Structure

```text
campus-lms/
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
├── docs/
│   └── preview.png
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
├── logout.php
└── README.md
```

## License

This project is licensed under the [MIT License](LICENSE).
