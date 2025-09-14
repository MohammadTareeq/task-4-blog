# Blog App – Secure PHP Project

A simple, secure blog application built with PHP. Users can register, log in, and view blog posts. Users with elevated roles (editor or admin) can create, edit, and delete posts.

---

## Features

### User Authentication
- Secure user registration and login with **password hashing**.

### Role-Based Access Control
- User roles: **user**, **editor**, **admin**.
- Different permissions for managing blog posts based on role.

### Post Management
- **Editor** and **admin** can create and edit posts.
- **Admin** can delete any post.

### Database
- Uses **MySQL** to store users and posts.

### Security
- Protection against common web vulnerabilities.
- **Password Hashing:** Passwords are hashed using `password_hash()`.
- **Prepared Statements:** All database queries use prepared statements to prevent SQL injection.
- **XSS Prevention:** The `e()` helper function (uses `htmlspecialchars()`) escapes all user-generated content.
- **Role-Based Access:** `requireRole()` restricts access based on user roles.

## File Structure
assets/  ## CSS files<br>
css/style.css # Custom styles<br> 
includes/ # Core application files<br>
auth.php # Defines requireRole() for access control<br>
config.php # Database connection & e() escape helper<br>
footer.php # Common HTML footer<br>
header.php # Common HTML header & session handling<br>
public/ # Web root (accessible via browser)<br>
index.php # Home page displaying blog posts<br>
login.php # User login<br>
register.php # User registration<br>
create_post.php # Create new posts<br>
edit_post.php # Edit existing posts<br>
delete_post.php # Delete posts<br>
unauthorized.php # Access denied page<br>
db.sql # SQL script for database and tables<br>

## Setup

1. **Database**
   - Import `db.sql` into your MySQL database to create the `blog` database and the `users` & `posts` tables.

2. **Configuration**
   - Update database credentials in `includes/config.php` if different from default:
     ```php
     host: localhost
     user: root
     password: (empty)
     ```

3. **Deployment**
   - Place application files in your web server's root directory.
   - Make sure the `public/` folder is the document root.

---

## Security Highlights

- SQL Injection Prevention with **Prepared Statements**
- Passwords hashed with `password_hash()`
- XSS Protection using `e()` function
- Role-based access control using `requireRole()`

---

## Outcome

A secure, role-based blog application with clean code, safe database operations, and protection against common web vulnerabilities.



---

