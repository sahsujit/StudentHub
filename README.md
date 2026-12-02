
# StudentHub - Student Management System

StudentHub is a web-based Student Management System developed as a Class 12 Computer Science project. It allows students to register, log in, manage their profiles, and update their account information.

## Live Website

https://studenthub-ccrc.infinityfreeapp.com/

## Features

- Student registration and login
- Province and district selection
- Automatic district loading based on selected province
- Student dashboard
- View and update student profile
- Change password
- Form validation using JavaScript
- Secure password hashing using PHP

## Technologies Used

- HTML
- CSS
- JavaScript
- PHP
- MySQL

## Project Structure

```text
student_management/
│
├── index.php
├── register.php
├── login.php
├── dashboard.php
├── profile.php
├── update_profile.php
├── change_password.php
├── logout.php
├── config.example.php
├── style.css
├── script.js
│
└── database/
    └── student_management.sql
```

## Database

Database name: student_management

Main table: students

The students table stores student information such as name, email, password, province, district, and registration date.

## Installation and Setup

1. Install PHP, MySQL, and Apache.
2. Clone or download this repository.
3. Create a MySQL database named `student_management`.
4. Import `database/student_management.sql`.
5. Copy `config.example.php` and create a local `config.php`.
6. Update the database connection details in `config.php`.
7. Start Apache and MySQL.
8. Open the project in your browser.

## Security

- Passwords are stored using password hashing.
- Database credentials are excluded from the public repository.
- JavaScript validates user input before form submission.

## Author

**Sujit Sah**

GitHub: https://github.com/sahsujit

## License

This project was developed for educational purposes.
