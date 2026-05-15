# Student Management System

A simple full CRUD web app built with PHP and MySQL. Capstone of Week 1.

## What it does

- **C**reate a student (add to database via form)
- **R**ead all students (list them on the home page)
- **U**pdate a student (edit their details)
- **D**elete a student (remove from database)

## File breakdown

| File | Role |
|------|------|
| `schema.sql` | SQL to set up the database table. Run once in phpMyAdmin. |
| `db.php` | Reusable PDO database connection. Every page includes this. |
| `Student.php` | OOP class with all database methods. The "data layer". |
| `header.php` | Shared HTML head + nav bar + CSS. |
| `footer.php` | Closes the HTML tags. |
| `index.php` | Home page — lists all students. |
| `create.php` | Form to add a new student. |
| `edit.php` | Form to update an existing student. |
| `delete.php` | Removes a student, redirects back to home. |

## Architecture note

The UI files (index, create, edit, delete) never write SQL directly.
They use the `Student` class, which is the only place SQL lives.

This is a baby version of **Clean Architecture**:
if you swap MySQL for PostgreSQL, you only edit `Student.php` and `db.php`.
The UI doesn't care what's underneath.

## Security

- Every SQL query uses **prepared statements** → no SQL injection.
- Every value printed to the page uses **htmlspecialchars()** → no XSS.
- Email format is validated with `filter_var()` before saving.
- Duplicate emails are rejected (database UNIQUE constraint).
