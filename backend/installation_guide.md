# KolkataCommercials Backend Installation & Testing Guide

This guide describes the setup procedure, configuration setup, and testing workflow for the **KolkataCommercials** PHP backend.

---

## 1. System Requirements
* **Operating System**: Windows / Linux / macOS (compatible with XAMPP)
* **PHP Version**: PHP 8.2+ (verified on PHP 8.2.12 CLI)
* **PHP Extensions**: `PDO`, `pdo_mysql`, `openssl`, `zip` (enabled in php.ini)
* **Database**: MySQL 8.0+

---

## 2. Configuration Setup

### 2.1 Database Credentials
Open **[db.php](file:///c:/Users/jaska/Desktop/real_estate-main/backend/config/db.php)** and verify details match your local XAMPP/MySQL service:
```php
return [
    'host' => 'localhost',
    'db' => 'kolkata_commercials',
    'user' => 'root',
    'pass' => '', // Default XAMPP password is empty
    'charset' => 'utf8mb4'
];
```

### 2.2 SMTP Settings (PHPMailer)
Open **[mail.php](file:///c:/Users/jaska/Desktop/real_estate-main/backend/config/mail.php)** and enter your SMTP server credentials (e.g. Mailtrap or Gmail SMTP keys):
```php
return [
    'host' => 'smtp.mailtrap.io',
    'port' => 2525,
    'username' => 'YOUR_SMTP_USER',
    'password' => 'YOUR_SMTP_PASS',
    'encryption' => 'tls',
    'from_email' => 'noreply@kolkatacommercials.com',
    'from_name' => 'KolkataCommercials'
];
```

---

## 3. Database Migration & Seeding

1. Start your local MySQL database engine (via XAMPP Panel or terminal).
2. Load the schema script to create tables and relations:
   ```bash
   mysql -u root -p < backend/db/schema.sql
   ```
3. Run the seeder script to populate default users, admins, and verified commercial properties in Kolkata:
   ```bash
   C:\xampp\php\php.exe backend/db/seed.php
   ```
   * *This registers a super-administrator user: `admin@kolkatacommercials.com` / `Admin@Kolkata2026`*
   * *This registers a mock property lister user: `lister@kolkatacommercials.com` / `Lister@Kolkata2026`*

---

## 4. Starting the Server

Launch the PHP built-in server inside the `backend` root:
```powershell
C:\xampp\php\php.exe -S localhost:8000
```
This serves the API router directly on `http://localhost:8000`.

---

## 5. API Testing Instructions

You can import the Postman collection file **[kolkatacommercials.postman_collection.json](file:///c:/Users/jaska/Desktop/real_estate-main/backend/kolkatacommercials.postman_collection.json)** directly to run requests.

### Testing Checklist:
1. **Verify Search (Public)**
   * Fire a `GET http://localhost:8000/api/properties/search?city=Kolkata&property_type=Warehouse` request.
   * Verify it pulls the seeded properties list and lists the pagination indices.
2. **User Registration & OTP**
   * Fire a `POST http://localhost:8000/api/auth/register` with name, email, phone, password.
   * Retrieve the OTP from the database `email_verifications` table or local debug logs.
   * Verify the account by firing a `POST http://localhost:8000/api/auth/verify-email` with email and OTP.
3. **User Authentication & CRUD**
   * Log in with a `POST http://localhost:8000/api/auth/login` to retrieve the JWT token.
   * Fire a `POST http://localhost:8000/api/properties` adding the header `Authorization: Bearer <JWT_TOKEN>`.
4. **Admin Approvals**
   * Log in as admin: `POST http://localhost:8000/api/admin/login` (using `admin@kolkatacommercials.com` / `Admin@Kolkata2026`).
   * Retrieve stats: `GET http://localhost:8000/api/admin/stats`.
   * Approve listing: `PUT http://localhost:8000/api/admin/properties/<id>/approve`.
