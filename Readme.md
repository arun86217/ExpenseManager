# Finance Tracker (PHP + MySQL)

A lightweight multi-user finance tracking web application built with **PHP, MySQL, jQuery, and Bootstrap**.

The system allows users to manage **income, expenses, subscriptions, EMIs, and recurring financial commitments** with a clean dashboard and reporting interface.

Designed for **shared hosting deployment**, the application automatically initializes required database tables on first run.

---

# Features

## User Management

* User registration
* Secure login with password hashing
* Session-based authentication
* Admin role support
* Admin user management panel

---

## Financial Tracking

Users can record:

* Earnings
* Expenses
* Categories
* Notes for transactions
* Date-based filters

---

## Recurring Payments

Supports tracking:

* Subscriptions
* EMIs
* Credit dues
* Recurring bills

Capabilities:

* Monthly or yearly recurrence
* Automatic due generation
* Upcoming dues tracking
* Mark dues as paid
* Automatic expense creation when dues are cleared

---

## Wallet Tracking

* Set starting wallet balance
* Calculate wallet balance automatically
* Track earnings vs expenses

---

## Dashboard

Displays:

* Total earnings
* Total expenses
* Wallet balance
* Monthly recurring commitments
* Disposable income
* Upcoming dues
* Recent expenses

---

## Reports

Analytics provided:

* Monthly earnings
* Monthly expenses
* Expense category breakdown
* Active subscription cost overview

---

# System Requirements

Server:

* PHP 7.4+
* MySQL 5.7+ or MariaDB
* Apache / Nginx

Browser support:

* Chrome
* Firefox
* Edge
* Safari

---

# Installation

## 1 Clone Repository

```bash
git clone https://github.com/arun86217/php-sqlite-expense-tracker.git
```

Or download ZIP and upload to hosting.

---

## 2 Create Database

Using hosting panel or phpMyAdmin:

Database name example:

```
finance_tracker
```

---

## 3 Configure Database

Edit:

```
config.php
```

Example:

```php
define("DB_HOST","localhost");
define("DB_USER","your_db_user");
define("DB_PASS","your_db_password");
define("DB_NAME","finance_tracker");
```

---

## 4 Upload Files

Upload project files to:

```
public_html/
```

or your web root.

---

## 5 Run Application

Open your domain:

```
https://yourdomain.com
```

The system will automatically:

* create required tables
* generate default admin account

---

# Default Admin Login

```
username: admin
password: admin123
```

Change the password immediately after first login.

---

# Database Tables

The application automatically creates:

```
user_list
settings
earnings
expenses
recurring_payments
recurring_transactions
```

Each table uses **user_id isolation** to support multiple users.

---

# Project Structure

```
/config.php
/DBConnection.php
/Master.php
/LoginRegistration.php

/index.php
/login.php
/registration.php
/auth.php

/home.php
/earnings.php
/expenses.php
/subscriptions.php
/dues.php
/wallet.php
/reports.php

/users.php
/manage_user.php

/js/
/css/
```

---

# Recurring Payment Engine

Recurring payment flow:

```
Recurring Plan Created
        ↓
Monthly Due Generated
        ↓
Due Appears in Upcoming Dues
        ↓
User Marks Due as Paid
        ↓
Expense Automatically Recorded
```

Use cases:

```
Netflix subscription
Laptop EMI
Credit card bills
Gym membership
Loan repayments
```

---

# Deployment Notes

Recommended hosting:

* Shared hosting with MySQL
* VPS with LAMP stack

Required PHP extensions:

```
mysqli
json
session
```

---

# Future Enhancements

Possible improvements:

* REST API layer
* Mobile app integration
* CSV export
* Expense graphs
* Budget limits
* Notification reminders
* Multi-currency support

---

# License

MIT License.

---

# Author

**Arun Sai Bathala**

GitHub
https://github.com/arun86217

LinkedIn
https://www.linkedin.com/in/arun-sai-bathala/
