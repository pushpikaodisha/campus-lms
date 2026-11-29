# Campus LMS

> Role-Based Private Campus Student & Notice Management System

![PHP 8+ (PDO)](https://img.shields.io/badge/PHP_8%2B_(PDO)-1e293b?style=flat-square) ![MySQL 8](https://img.shields.io/badge/MySQL_8-1e293b?style=flat-square) ![Bootstrap 5](https://img.shields.io/badge/Bootstrap_5-1e293b?style=flat-square) ![CSRF + RBAC](https://img.shields.io/badge/CSRF_%2B_RBAC-1e293b?style=flat-square) ![License](https://img.shields.io/badge/License-MIT-blue?style=flat-square)

![Campus LMS Official Banner](docs/banner.svg)

## 📌 Executive Overview

Role-based campus administration portal built with PHP (PDO) and MySQL, featuring secure session authentication, CSRF protection, student records CRUD, campus notices publishing, CSV exports, and printable student ID cards.

### Key Features
- Role-based authentication (`HttpOnly` cookies, `password_hash`, session regeneration, CSRF tokens)
- Admin dashboard with student/course stats, multi-field search, record editing, and CSV export (`admin/export_students.php`)
- Campus notices publisher (`admin/notices.php`) synced to student profiles
- Student self-registration, profile updates, password management, and printable ID card (`student/id_card.php`)
- Pre-seeded with 6 demo students and 3 campus notices in `database/schema.sql`

---

## 🏛️ System Architecture

![Campus LMS Architecture Diagram](docs/diagram.svg)

---

## 📷 Live Application Interface

Below is a genuine live capture rendered from the running local application:

![Campus LMS Live Interface](docs/preview.png)

---

## 🛠️ Tech Stack

- **PHP 8+ (PDO Prepared Statements)**
- **MySQL / MariaDB (InnoDB, utf8mb4)**
- **Bootstrap 5.3 & Font Awesome 6**
- **Vanilla JavaScript**

---

## 🚀 How to Run

1. **Clone the repository:**
   ```bash
   git clone https://github.com/pushpikaodisha/campus-lms.git
   cd campus-lms
   ```

2. Import `database/schema.sql` into MySQL/MariaDB and configure `includes/config.php` (or set `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).

3. Open `http://localhost/campus-lms/` or run `php -S localhost:8000`.

### Demo Accounts (Local Development Only)

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `password` |
| Student | `kavindu.p` | `password` |

---

## 👨‍💻 Author & Lead Maintainer

<table>
  <tr>
    <td align="center" width="150" valign="middle">
      <a href="https://github.com/pushpikaodisha">
        <img src="https://github.com/pushpikaodisha.png" width="105" height="105" style="border-radius: 50%;" alt="Pushpika Odisha" />
      </a>
      <br /><br />
      <b>Pushpika Odisha</b><br />
      <sub><i>Full-Stack Engineer</i></sub>
    </td>
    <td valign="top">
      <p>
        Designed, engineered, and maintained by <b>Pushpika Odisha</b>. Full-Stack Engineer focused on building scalable web architectures, robust backend systems, and responsive, high-performance digital experiences.
      </p>
      <p>
        <a href="https://github.com/pushpikaodisha"><img src="https://img.shields.io/badge/GitHub-pushpikaodisha-181717?style=flat-square&amp;logo=github&amp;logoColor=white" alt="GitHub Profile" /></a>
        <a href="mailto:pushpikaodisha.contact@gmail.com"><img src="https://img.shields.io/badge/Email-pushpikaodisha.contact%40gmail.com-EA4335?style=flat-square&amp;logo=gmail&amp;logoColor=white" alt="Contact Email" /></a>
        <a href="https://github.com/pushpikaodisha?tab=repositories"><img src="https://img.shields.io/badge/Portfolio-Featured_Repositories-2563EB?style=flat-square&amp;logo=codeforces&amp;logoColor=white" alt="Portfolio" /></a>
      </p>
    </td>
  </tr>
</table>

---

## 📄 License

Distributed under the **MIT License**.
