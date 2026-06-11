# Logistics-Delivery-Tracking-System
Logistics Delivery Tracking System is a PHP and MySQL web application for managing shipment records and allowing customers to track their cargo online using a tracking number. It includes an admin dashboard for shipment management and a public tracking page for customers.

## Features

- Admin login system
- Add new client/shipment details
- Edit shipment information
- Delete shipment records
- Change admin password
- Forgot password request
- Track shipment using tracking number
- View receiver, sender, consignment, and shipment movement details
- Shipment tracking history from database

## Requirements

Before running this project, make sure your server has:

- PHP 8.3.21 or later
- MySQL or MariaDB database
- Apache server or any PHP-supported web server
- cPanel, XAMPP, WAMP, Laragon, or live hosting account
- Browser such as Chrome, Firefox, or Edge

## Main Files

| File | Description |
|---|---|
| `config.php` | Database connection and general configuration file |
| `authentication.php` | Handles admin login, password reset, and password change |
| `admin.php` | Admin dashboard for adding, editing, deleting, and managing shipment records |
| `track-order.php` | Public tracking form where users enter tracking number |
| `trackingresult.php` | Displays full shipment tracking result |

## Database Setup

Create a MySQL database in your hosting control panel or local server.

Then create/import the required tables. The main tables used by the project are:

- `admin`
- `details`
- `detailsz`

### Suggested Table Purpose

| Table | Purpose |
|---|---|
| `admin` | Stores administrator email and password |
| `details` | Stores main shipment/client details |
| `detailsz` | Stores shipment movement/location history |

Make sure the column names in your database match the names used in the PHP files.

## Configure Database Connection

Open `config.php` and update these values with your own database details:

```php
$dbhostName = "localhost";
$dbuserName = "your_database_username";
$dbpassWord = "your_database_password";
$dbDatabaseName = "your_database_name";
```

Save the file after editing.

## How to Run on Localhost

1. Install XAMPP, WAMP, or Laragon.
2. Copy the project folder into your server folder:
   - XAMPP: `htdocs`
   - WAMP: `www`
   - Laragon: `www`
3. Start Apache and MySQL.
4. Create a database using phpMyAdmin.
5. Import or create the required tables.
6. Update the database login details in `config.php`.
7. Open the project in your browser:

```text
http://localhost/your-project-folder/
```

## How to Use the Admin Panel

Open:

```text
http://localhost/your-project-folder/admin.php
```

Login with the admin email and password stored in your `admin` database table.

After login, you can:

- Add shipment/client details
- Edit existing shipment details
- Delete shipment details
- Change admin password
- Open SMS and email pages if available in your project folder

## How to Track an Order

Open:

```text
http://localhost/your-project-folder/track-order.php
```

Enter the tracking number saved in the database. If the tracking number exists, the system will open the tracking result page and display the shipment information.

## License

This project can be used for learning, customization, and delivery/logistics website development.
