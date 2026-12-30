# StockPilot — Inventory Management System

A beginner-friendly inventory application built with **HTML, CSS, JavaScript, PHP 8+ and MySQL**. It uses PDO prepared statements, password hashing, session-based admin authentication, CSRF tokens and database transactions for stock adjustments.

## Features

- Admin login and one-time administrator setup
- Responsive dashboard with inventory totals and low-stock alerts
- Add, edit, search and delete products
- Stock In and Stock Out with movement history and prevention of negative stock
- Supplier directory with create, edit and delete
- Purchase records (Stock In transactions)
- Date-filtered sales reports (Stock Out transactions)
- INR currency display

## Requirements

- Laragon (Apache + MySQL)
- PHP 8.0 or newer with `pdo_mysql` enabled
- MySQL 5.7+ or MariaDB 10.3+

## Install in Laragon

1. Copy the project folder to `C:\laragon\www\inventory`.
2. Start **Apache** and **MySQL** from Laragon.
3. Open phpMyAdmin (or HeidiSQL) and import `database.sql`.
   - The script creates and selects a database named `inventory_db`.
4. Open `config/database.php` and check the host, database, username and password. Laragon commonly uses `root` with an empty password by default.
5. Visit `http://localhost/inventory/setup_admin.php`.
6. Create your administrator account with a strong password.
7. **Delete `setup_admin.php` after creating the account.** The setup page refuses to create another administrator once one exists, but removing it is still recommended.
8. Visit `http://localhost/inventory/login.php` and sign in.

## How to use

1. Add suppliers from **Suppliers**.
2. Add products from **Products**. Enter a unique SKU, prices and low-stock threshold.
3. Record received goods from **Stock In / Out → Stock In**. The product quantity is updated automatically.
4. Record sales or other outgoing stock using **Stock Out**. The system will not allow stock to become negative.
5. Review **Purchase Records** for all stock-in entries.
6. Review **Sales Reports** and select a date range for stock-out totals.
7. The dashboard highlights products whose quantity is at or below their configured low-stock level.

## Important reporting note

This starter project records quantity movements, not invoice line items or immutable historical prices. Purchase and sales values are estimates calculated using the product's **current** cost/selling price. If prices change later, historical report values may also change. For production accounting, add dedicated purchase/sales invoice tables and store the unit price on each transaction.

## Project structure

```text
inventory/
├── assets/
│   ├── app.js
│   └── style.css
├── config/
│   └── database.php
├── includes/
│   ├── auth.php
│   ├── header.php
│   └── footer.php
├── database.sql
├── index.php
├── login.php
├── logout.php
├── setup_admin.php
├── products.php
├── product_form.php
├── product_delete.php
├── stock.php
├── suppliers.php
├── purchases.php
├── reports.php
└── README.md
```

## Security and implementation notes

- All database access uses PDO and parameterized queries for user-provided values.
- Passwords are stored with PHP `password_hash()` and checked with `password_verify()`.
- Session IDs are regenerated after successful login.
- State-changing POST requests include CSRF tokens.
- Stock changes use a transaction and `SELECT ... FOR UPDATE` to protect quantity updates from concurrent requests.
- Escape output with `htmlspecialchars()` to reduce cross-site scripting risk.
- Use HTTPS, backups, strong database credentials and restricted database permissions before exposing the app to a public server.

## Troubleshooting

- **Database connection failed:** confirm MySQL is running and verify `config/database.php`.
- **PDO driver error:** enable `pdo_mysql` in the PHP version used by Laragon, then restart Apache.
- **404 page:** confirm the folder is exactly `C:\laragon\www\inventory` and use `http://localhost/inventory/`.
- **Login not working:** make sure the first administrator was created through `setup_admin.php`.
