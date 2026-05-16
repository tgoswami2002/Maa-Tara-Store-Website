<<<<<<< HEAD
# Maa-Tara-Store
A Website for online glass and mirror selling Store
=======
# Maa Tara Store - Glass & Hardware Website

This is a complete, fully functional website for "Maa Tara Store," a Glass & Hardware business. It features a modern, fast, mobile-responsive, and SEO-optimized design with a comprehensive set of functionalities for both customers and administrators.

## Table of Contents
1.  [Features](#features)
2.  [Tech Stack](#tech-stack)
3.  [Installation & Setup](#installation--setup)
    *   [Prerequisites](#prerequisites)
    *   [Database Setup](#database-setup)
    *   [Project Configuration](#project-configuration)
    *   [Web Server Setup](#web-server-setup)
    *   [File Permissions](#file-permissions)
4.  [Usage](#usage)
    *   [Customer Access](#customer-access)
    *   [Admin Access](#admin-access)
5.  [Important Notes](#important-notes)

## Features
-   **Pages:** Home, About Us, Products, Services, Gallery, Contact, Customer Login/Signup, Customer Profile, My Inquiries, Admin Login, Admin Dashboard.
-   **Frontend:** Fully responsive design, SEO meta tags, fast loading, clean UI/UX.
-   **Products:** Dynamic product display with search/filters, inquiry cart system.
-   **Inquiries:** Contact form, inquiry submission for cart items, email notifications for new inquiries (simulated).
-   **User Management:** Secure signup, login, profile management for customers.
-   **Admin Panel:**
    *   Add / Edit / Delete products.
    *   Manage customer inquiries (view, update status, delete).
    *   Manage gallery images (upload, delete).
    *   View registered customers.
    *   Change site settings (contact info, payment toggles, etc.).
-   **Integrations:** WhatsApp chat button.
-   **Security:** Secure authentication (password hashing), prevention against SQL injection (using prepared statements).

## Tech Stack
-   **Frontend:** HTML5, CSS3 (Custom + Bootstrap 5), JavaScript (Custom + Bootstrap JS)
-   **Backend:** PHP (>= 8.0)
-   **Database:** MySQL (or MariaDB)
-   **UI Framework:** Bootstrap 5
-   **Database Interaction:** PHP MySQLi extension (procedural style in some places, object-oriented in others)

## Installation & Setup

### Prerequisites
Before you begin, ensure you have the following installed on your system:
-   **Web Server:** Apache or Nginx (with PHP support)
-   **PHP:** Version 8.0 or higher
-   **MySQL/MariaDB:** Database server
-   **phpMyAdmin** (Optional, for easier database management)

### 1. Clone the Repository
Download or clone this project to your web server's document root (e.g., `htdocs` for Apache XAMPP, `www` for WAMP, or your Nginx web root).
```bash
# If you downloaded a zip, extract it to your web server directory.
# If using git:
# git clone [repository-url] Maa Tara Store Website
```
Rename the extracted folder to `Maa Tara Store Website` or any name you prefer, and note down the full path.

### 2. Database Setup
1.  **Create a new MySQL database.** You can name it `maatara_store` or any other name you prefer.
2.  **Import the database schema:**
    *   Open `phpMyAdmin` or your preferred MySQL client.
    *   Select the newly created database (`maatara_store`).
    *   Go to the "Import" tab and upload the `database.sql` file located in the project root. This will create all necessary tables and populate some initial data (admin user, sample products, gallery images, site settings).

### 3. Project Configuration
Edit the `include/config.php` file with your database credentials and site-specific settings:

```php
<?php
// PHP 8+
//
// **DATABASE CONFIGURATION**
define('DB_SERVER', 'localhost'); // Your database host
define('DB_USERNAME', 'root');   // Your database username
define('DB_PASSWORD', '');       // Your database password
define('DB_NAME', 'maatara_store'); // The name of the database you created

// **SITE CONFIGURATION**
define('SITE_NAME', 'Maa Tara Store');
// Base URL of the website. 
// IMPORTANT: Change 'http://localhost/Maa%20Tara%20Store%20Website/' 
// to your actual domain or local development URL with a trailing slash.
// Example: 'http://localhost/myproject/' or 'https://yourdomain.com/'
define('BASE_URL', 'http://localhost/Maa%20Tara%20Store%20Website/'); 

// **SECURITY**
// CHANGE THIS TO A RANDOM, LONG STRING FOR PRODUCTION!
define('PASSWORD_SALT', 'c441dc73a2168dba96838a0f9b76c8d76d634237'); 
define('ADMIN_PASSWORD_SALT', 'd2b0b234a9b24b2db03e30d7b9d620e2e9b8953f');

// **EMAIL CONFIGURATION**
// Email address for sending notifications from the site
define('SITE_EMAIL', 'no-reply@yourdomain.com'); 
// Email address to receive inquiry notifications (change to your admin email)
define('ADMIN_EMAIL', 'admin@yourdomain.com'); 

// ... other settings ...
?>
```
**Important:**
-   Ensure `BASE_URL` is correctly set to your project's URL.
-   **Change `PASSWORD_SALT` and `ADMIN_PASSWORD_SALT` to unique, random strings** for security in a production environment.
-   Update `SITE_EMAIL` and `ADMIN_EMAIL` to your actual email addresses.

### 4. Web Server Setup
-   **Apache:** If you're using XAMPP/WAMP, simply place the project folder in `htdocs` or `www`. The site should be accessible via `http://localhost/Maa%20Tara%20Store%20Website/`.
-   **Nginx:** Configure a server block to point to the project's root directory. Example:
    ```nginx
    server {
        listen 80;
        server_name yourdomain.com; # Or localhost for local development
        root /path/to/Maa\ Tara\ Store\ Website; # Adjust this path
        index index.php index.html index.htm;

        location / {
            try_files $uri $uri/ /index.php?$query_string;
        }

        location ~ \.php$ {
            include snippets/fastcgi-php.conf;
            fastcgi_pass unix:/var/run/php/php8.2-fpm.sock; # Adjust PHP-FPM socket path
            fastcgi_param SCRIPT_FILENAME $document_root$fastcgi_script_name;
            include fastcgi_params;
        }
    }
    ```
    (Ensure your PHP-FPM service is running and correctly configured).

### 5. File Permissions
Ensure the `uploads/` directory (and its subdirectories `products/` and `gallery/`) has write permissions for your web server. This allows images to be uploaded correctly.
On Linux/macOS, you might use:
```bash
sudo chmod -R 775 uploads/
sudo chown -R www-data:www-data uploads/ # Adjust user/group as per your web server
```
On Windows, ensure the IIS/Apache user has modify permissions.

## Usage

### Customer Access
-   **Website Homepage:** Access via `http://localhost/Maa%20Tara%20Store%20Website/` (or your configured `BASE_URL`).
-   **Customer Registration:** `http://localhost/Maa%20Tara%20Store%20Website/signup.php`
-   **Customer Login:** `http://localhost/Maa%20Tara%20Store%20Website/login.php`
-   **Customer Profile:** `http://localhost/Maa%20Tara%20Store%20Website/profile.php`

### Admin Access
-   **Admin Login:** `http://localhost/Maa%20Tara%20Store%20Website/admin/`
    -   **Default Username:** `admin`
    -   **Default Password:** `admin123`
    -   **IMPORTANT: Change the admin password immediately after your first login** via the `site_settings` page in the admin panel, or directly in the database.

## Important Notes
-   **Security:** While measures like password hashing and prepared statements are implemented, always follow best security practices for production environments. Regularly update dependencies and server software.
-   **Email Sending:** The `mail()` function in PHP often requires proper SMTP configuration on your server to send actual emails. For full functionality, consider using a library like PHPMailer with an SMTP service (e.g., SendGrid, Mailgun) in a production environment.
-   **Image Placeholders:** The provided `assets/img/` and `uploads/products/` / `uploads/gallery/` directories contain placeholder images. You should replace these with your actual product and gallery images.
-   **Payment Gateway:** The payment gateway toggle is implemented in `site_settings.php`, but actual integration with Razorpay/Stripe APIs requires further development and API key configuration (which should be handled securely and not committed to public repositories).
-   **Error Reporting:** Error reporting is set to `E_ALL` and `display_errors` to `1` in `config.php` for development. **For production, set `display_errors` to `0` and implement robust error logging.**
>>>>>>> b387ccf (Initial Files)
# Maa-Tara-Store-Website
