# 📝 Task Manager

A simple PHP & MySQL task management web app with user authentication, task CRUD, priority levels, due dates, and a live analog + digital clock widget.

## Features

- **User Auth** — Register, Login, Logout, Forgot/Reset Password
- **Task Management** — Add, Edit, Delete, Mark Complete
- **Filters & Sorting** — Filter by All / Completed / Pending; sort by Date, Deadline, or Priority
- **Priority Levels** — Low, Medium, High
- **Live Clock Widget** — Analog + Digital clock on the dashboard
- **Responsive UI** — Built with Bootstrap 5

## Tech Stack

| Layer    | Technology          |
|----------|---------------------|
| Backend  | PHP (procedural)    |
| Database | MySQL               |
| Frontend | HTML, CSS, Bootstrap 5 |

## Project Structure

```
task-manager/
├── assets/
│   └── css/
│       └── style.css
├── tasks.php           # Main dashboard (protected)
├── login.php
├── register.php
├── logout.php
├── forgot-password.php
├── reset-password.php
├── db.example.php      # DB config template (copy → db.php)
├── task_manager.sql    # Database schema
└── .gitignore
```

## Setup

### 1. Clone the repo

```bash
git clone https://github.com/your-username/task-manager.git
cd task-manager
```

### 2. Create the database

Import the schema into MySQL:

```bash
mysql -u root -p < task_manager.sql
```

Or open `task_manager.sql` in phpMyAdmin and import it.

### 3. Configure DB credentials

```bash
cp db.example.php db.php
```

Edit `db.php` and fill in your MySQL username and password.

### 4. Configure mail (for password reset)

In `forgot-password.php`, update:

```php
$resetLink = "http://yourdomain.com/reset-password.php?token=$token";
$headers   = "From: no-reply@yourdomain.com";
```

For local development, you can use [Mailtrap](https://mailtrap.io) or skip email and test the reset flow manually via the DB token.

### 5. Run locally

Place the project folder in your web server's root:

- **XAMPP** → `htdocs/task-manager/`
- **WAMP** → `www/task-manager/`
- **Laravel Valet / MAMP** → configure accordingly

Then visit: `http://localhost/task-manager/login.php`

## Database Schema

```sql
-- Users table
CREATE TABLE Users (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    username   VARCHAR(50) UNIQUE NOT NULL,
    email      VARCHAR(100) UNIQUE NOT NULL,
    password   VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Tasks table
CREATE TABLE Tasks (
    id         INT AUTO_INCREMENT PRIMARY KEY,
    user_id    INT NOT NULL,
    task       TEXT NOT NULL,
    completed  BOOLEAN DEFAULT FALSE,
    priority   ENUM('low', 'medium', 'high') DEFAULT 'medium',
    due_date   DATE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(id) ON DELETE CASCADE
);
```

## Security Notes

> ⚠️ This project is a learning/portfolio project. For production use, consider:

- Switching from `mysqli_real_escape_string` to **prepared statements** throughout
- Adding **CSRF tokens** on all forms
- Enforcing **HTTPS**
- Using a proper mail service (SMTP via PHPMailer) for password resets

## License

MIT
