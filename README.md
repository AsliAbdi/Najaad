# INLAPMS - Phase 1: System Foundation & Authentication

The Integrated National Land Administration and Property Management System (INLAPMS) is built using a custom Core PHP MVC architecture, MySQL, and Bootstrap 5.

## Technology Stack & Core Specs
- **Frontend**: HTML5, CSS3, Bootstrap 5, Javascript ES6, Leaflet.js, Chart.js.
- **Backend**: PHP 8.2+, Core OOP PHP MVC Framework, PDO Database Layer.
- **Database**: MySQL 8+ with prepared statements, indexes, and constraints.
- **Security**: Role-Based Access Control (RBAC), Bcrypt password hashing, CSRF & XSS protection, Audit logging system, Secure Session management.

---

## Directory Structure

```text
inlapms/
├── app/
│   ├── config/
│   │   └── config.php         # Application constants & database config
│   ├── core/
│   │   ├── App.php            # URL Router and Dispatcher
│   │   ├── Controller.php     # Base Controller
│   │   ├── Database.php       # PDO connection manager (Singleton)
│   │   ├── Model.php          # Base Model
│   │   ├── Session.php        # Secure Session management & CSRF token generator
│   │   ├── Request.php        # Request data sanitizer, CSRF/XSS helpers
│   │   └── EmailService.php   # SMTP notification engine using PHPMailer
│   ├── controllers/
│   │   ├── AuthController.php # Login, logout, registration routes
│   │   └── DashboardController.php # Dashboard views & admin approvals
│   ├── middleware/
│   │   └── AuthMiddleware.php # Authentication validation middleware
│   ├── models/
│   │   ├── User.php           # User account model
│   │   ├── Role.php           # Access role model
│   │   ├── SystemSetting.php  # Settings reader/writer model
│   │   └── AuditLog.php       # Audit logging model
│   └── views/                 # View Templates
│       ├── layouts/           # Page structural layouts
│       ├── auth/              # Registration and login forms
│       └── dashboard/         # Role-specific dashboard layouts
├── database/
│   ├── schema.sql             # SQL database table definitions & seedings
│   └── setup.php              # Automated installer/database setup script
├── lib/
│   └── phpmailer/             # Auto-included PHPMailer library files
├── public/
│   ├── .htaccess              # Apache URL rewrite mapping
│   ├── index.php              # App Front Controller entry point
│   └── assets/                # Static assets (css, js, images)
└── README.md                  # Installation and Setup Guide
```

---

## Installation & Database Setup Guide

### 1. Database Connection & System Configuration
Open `app/config/config.php` and specify your local MySQL environment database settings:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', 'your_password_here');
define('DB_NAME', 'inlapms');
define('APP_URL', 'http://localhost/inlapms');
```

### 2. Auto-Run Installer
In your command line workspace directory, execute the installer script using PHP:
```bash
php database/setup.php
```
This script will automatically:
1. Create the MySQL database if it does not exist.
2. Initialize all tables defined in `database/schema.sql`.
3. Seed default roles.
4. Auto-generate the default Super Administrator account.

**Default Administrator Account Credentials:**
- **Username**: `admin`
- **Password**: `Password123!`
- **Email**: `admin@inlapms.gov.so`

*(Alternatively, you can manually import `database/schema.sql` inside phpMyAdmin or MySQL client, then insert the administrator user).*

### 3. Server Configuration & URL Rewriting
For clean URLs (e.g. `/login` instead of `/public/index.php?url=login`), ensure that Apache's `mod_rewrite` module is enabled. 
The application includes rewrite rules in the root `.htaccess` mapping routes dynamically.

---

## Email Notification Setup
1. SMTP credentials are read from the `system_settings` table in the database.
2. To configure your SMTP relay provider (e.g., Mailtrap, Gmail, Mailgun), update the corresponding configuration rows in the `system_settings` table (keys: `smtp_host`, `smtp_port`, `smtp_username`, `smtp_password`, `smtp_secure`, `smtp_from_email`, `smtp_from_name`).
3. You can test your connection using the built-in diagnostic tool at:
   `http://localhost/inlapms/public/test_email.php`

---

## Verification Plan & Diagnostic Tools
- Access **Diagnostics Panel**: Run `http://localhost/inlapms/public/test_email.php` in your browser. This displays a checklist verifying database connection status, seeded roles, admin profile status, and lets you trigger a test SMTP email.
- Access **System Portals**:
  - Login Page: `http://localhost/inlapms/login`
  - Registration Page: `http://localhost/inlapms/register`
- **Register a New Citizen**: Go to `/register`, fill out the form requesting the "Citizen" role, and submit.
  - An email is immediately sent to the Super Admin's email (`admin_email` config key).
  - The audit log records the `USER_REGISTRATION_REQUEST` event.
- **Approve Citizen**: Log in as `admin` (password: `Password123!`).
  - View the "Pending Registrations" table.
  - Click **Approve**.
  - The citizen receives a confirmation email.
  - The citizen's account status is updated to `active` and logged in audit trails.
