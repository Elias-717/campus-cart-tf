# CampusCart

A campus grocery-delivery web app for AIU hostel students, built with **PHP + MySQL** (no framework). It has three roles — **customer**, **rider**, and **admin** — sharing a single session-based login.

This is a PBL (Project-Based Learning) full-stack project.

---

## Quick Links (local development)

Start **Apache** and **MySQL** in the XAMPP Control Panel first, then open:

| Page | URL |
|------|-----|
| Customer homepage | http://localhost/campus_cart/public/index.php |
| Login | http://localhost/campus_cart/public/login.html |
| Register | http://localhost/campus_cart/public/register.html |
| Cart | http://localhost/campus_cart/public/cart.php |
| Admin dashboard | http://localhost/campus_cart/public/admin/dashboard.php |
| Rider dashboard | http://localhost/campus_cart/public/rider/dashboard.php |
| phpMyAdmin (database) | http://localhost/phpmyadmin |

> The URLs include `/public/` because that's where the app's entry pages live.

---

## Tech Stack

- **Backend:** PHP (PDO, prepared statements)
- **Database:** MySQL / MariaDB 10.4
- **Frontend:** HTML, CSS, vanilla JavaScript
- **Auth:** PHP sessions + `password_hash` / `password_verify` (bcrypt)
- **Server:** XAMPP (Apache + MySQL)

---

## Setup (first time)

1. **Install XAMPP** (PHP 8.0 / 8.1 build, which bundles MariaDB 10.4).
2. **Copy the project** into `C:\xampp\htdocs\campus_cart`.
3. **Start Apache and MySQL** from the XAMPP Control Panel.
4. **Create the database:** open http://localhost/phpmyadmin → create a database named `campus_cart`.
5. **Import the schema:** in phpMyAdmin, select `campus_cart` → Import tab → choose `database/campus_cart.sql` → Go.
6. **Open the site:** http://localhost/campus_cart/public/index.php

Database credentials are in `app/config/env.php` (defaults: host `localhost`, user `root`, empty password — standard XAMPP).

---

## Running it (every time after setup)

1. Open the **XAMPP Control Panel**.
2. Click **Start** next to **Apache**.
3. Click **Start** next to **MySQL**.
4. Open http://localhost/campus_cart/public/index.php

---

## Project Structure

```
app/              Backend logic (not web-facing)
  config/         DB connection (db.php) and env.php
  auth/           login, register, logout, update_profile
  address/        add / edit / delete / set-default address
  admin/          product / category / order / inventory / user handlers
  order/          checkout
  rider/          delivery status handler
  middleware/     auth_guard.php
  utils/          response.php, validators.php
public/           Web-facing pages (entry point)
  index.php       Customer homepage
  products.php    Product catalog
  cart.php        Cart + checkout
  profile.php     Account page
  addresses.php   Address management
  admin/          Admin pages (guarded by admin_guard.php)
  rider/          Rider pages (guarded by rider_guard.php)
database/         SQL schema dump (campus_cart.sql)
storage/logs/     Runtime logs
```

## Roles

| Role | ROLE_ID | Lands on |
|------|---------|----------|
| Customer | 1 | `public/index.php` |
| Rider | 2 | `public/rider/dashboard.php` |
| Admin | 3 | `public/admin/dashboard.php` |

To get a customer account, just register at the Register page.

---

## Development Team

- Kyaw Zin Win
- May Myat Noe Lwin
- Elias Nashwan
- Maryam Hussaina

© 2025 CampusCart | All Rights Reserved
