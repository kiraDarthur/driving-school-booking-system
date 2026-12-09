@'
# Driving School Booking System

A full-stack web application designed to streamline driving lesson scheduling, instructor availability management, and student bookings.

## Overview
This platform allows driving school students to register, log in, schedule driving lessons, filter their bookings by date, and cancel upcoming sessions, while enforcing scheduling constraints and role-based access control.

## Key Features
- **Authentication & Role Management:** User registration and login supporting `admin` and `user` roles with session protection.
- **Lesson Scheduling:** Interactive booking form capturing student name, contact details, instructor selection, and lesson date.
- **Smart Scheduling Validation:**
  - Restricts students to a maximum of **one driving lesson per day**.
  - Checks **instructor availability** in real time to prevent double-booking.
- **Booking Management:**
  - Students can view only their own scheduled lessons.
  - Search and filter lessons by date.
  - Cancel upcoming lessons prior to the scheduled date.

## Tech Stack
- **Back-end:** PHP (PDO)
- **Database:** MySQL
- **Front-end:** HTML5, Bootstrap 5, JavaScript (Fetch API)

## Local Setup
1. Place the project folder inside your local web server root (`htdocs` in XAMPP or equivalent).
2. Create a MySQL database named `autoescola` and import the provided SQL schema (`alunos.sql`).
3. Configure your database credentials in `ligacao/acesso.php`.
4. Access `http://localhost/Arthur_Fonseca40784/index.php` in your browser.
'@ | Out-File -FilePath "README.md" -Encoding utf8

@'
*.log
.DS_Store
Thumbs.db
'@ | Out-File -FilePath ".gitignore" -Encoding utf8
