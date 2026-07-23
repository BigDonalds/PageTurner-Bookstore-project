# PageTurner Bookstore - Installation Guide

## System Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- PHP extensions: PDO, MySQL, session, JSON

## Installation Steps

### 1. Upload Files
Upload all files from the `bookstore` directory to your web server's document root (like `public_html` or `www`).

### 2. Create Database
1. Open phpMyAdmin or your MySQL management tool
2. Create a new database called `bookstore_db`
3. Import the SQL schema from `sql/schema.sql`

### 3. Configure Database Connection
Edit `config/database.php` and update:
```php
define('DB_HOST', 'localhost');      // Your database host
define('DB_NAME', 'bookstore_db');   // Database name
define('DB_USER', 'your_username');  // Your MySQL username
define('DB_PASS', 'your_password');  // Your MySQL password
```

### 4. Default Login
- **Admin:** username: `admin`, password: `password`

### 5. Verify Installation
Open your website URL in a browser. You should see the PageTurner Bookstore homepage.

## Troubleshooting
- **Blank page:** Check PHP error logs
- **Database error:** Verify database credentials in `config/database.php`
- **CSS not loading:** Check file paths in `includes/header.php`

## File Structure
```
bookstore/
├── admin/          # Admin panel pages
├── api/            # AJAX API endpoints
├── config/         # Database configuration
├── css/            # Stylesheets
├── docs/           # Installation guide
├── help/           # Help wiki pages
├── includes/       # PHP includes (header, footer, functions)
├── js/             # JavaScript file
├── sql/            # Database schema
├── uploads/        # User uploaded files
│   ├── images/     # Book images
│   └── videos/     # Video files
└── *.php           # Main PHP pages
```
