# Lab 5b: Server-Side Scripting (PHP) – CRUD Form

**Course:** BIT 21503 Web Development
**University:** Universiti Tun Hussein Onn Malaysia (UTHM)
**Student:** Nurin Umairah Binti Syukur (AI240039)

## About

A simple user management system built with PHP and MySQL. Users can register, log in, and then view, update and delete users. Every page except registration is protected by a PHP session, so it cannot be opened without logging in.

## Features

- **Create:** register a new user (matric, name, password, role)
- **Read:** list all users with their matric, name and access level
- **Update:** edit a user's matric, name and access level
- **Delete:** remove a user (with a confirmation pop-up)
- **Login / Logout** with an error message when the login fails
- **Sessions** protect every page except registration
- Passwords are stored hashed with `password_hash()`, not as plain text
- Prepared statements are used to prevent SQL injection

## Files

| File | Question | Description |
|---|---|---|
| `database.sql` | Q1–Q2 | Creates the `Lab_5b` database and the `users` table |
| `db.php` | - | Database connection settings |
| `register.php` | Q3–Q4 | Registration form that inserts a new user |
| `users.php` | Q5, Q7 | Displays all users with Update and Delete actions |
| `login.php` | Q6 | Login form with a link to registration and an error message on failure |
| `update.php` | Q7 | Update user form |
| `delete.php` | Q7 | Deletes a user |
| `auth.php` | Q9 | Session check included on every protected page |
| `logout.php` | - | Ends the session |
| `index.php` | - | Redirects to the login page |
| `style.css` | Q10 | Styling for all pages |

## Database

```sql
CREATE TABLE users (
  matric VARCHAR(10) PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL,
  role VARCHAR(10) NOT NULL
);
```

## How to Run

1. Install [XAMPP](https://www.apachefriends.org/).
2. Copy the `lab_5b` folder into `C:\xampp\htdocs\` (or inside a `lab_5` folder).
3. Open the XAMPP Control Panel and start **Apache** and **MySQL**.
4. Go to `localhost/phpmyadmin`, open the **SQL** tab, paste the contents of `database.sql` and click **Go**.
5. Open `localhost/lab_5b/register.php` and register a few users.
6. Open `localhost/lab_5b/` to log in.

   If the folder is inside `lab_5`, use `localhost/lab_5/lab_5b/...` instead.

> If your MySQL `root` user has a password, put it in `db.php`.
>
> GitHub Pages cannot run PHP, so the pages must be opened through XAMPP (or another PHP server).

## Topics Covered

- Connecting PHP to MySQL with `mysqli`
- CRUD operations (Create, Read, Update, Delete)
- HTML forms with `POST` and `GET`
- Password hashing and verification
- PHP sessions for login protection
- Styling with CSS
