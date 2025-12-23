# Marathon Registration System (PHP Native MVC)

This is a simple Marathon Registration system built with native PHP (PDO), MySQL, and Bootstrap 5. It features user authentication with role-based access control (Admin and Runner), a runner dashboard for registration, and an admin dashboard for managing race categories, price rates, shipping options, and registrations.

## Features
-   **User Authentication**: Session-based login/logout with `password_hash`/`password_verify`.
-   **Role-Based Access Control**: Separate dashboards for `ADMIN` and `RUNNER` roles.
-   **Middleware/Guards**: Protects admin and runner pages based on user roles.
-   **MVC Structure**: Clean and simple MVC pattern with a single entry point (`public/index.php`) and clean URLs.
-   **Runner Dashboard**: Display runner's personal info and registration history.
-   **Runner Registration**: Form to register for a race with dynamic price calculation (race category, runner type, shipping option, shirt size).
-   **Admin Dashboard**: Summary of runners and registrations by status.
-   **Admin CRUD**: Manage Race Categories, Price Rates, Shipping Options.
-   **Admin Registration Management**: View all registrations, filter by status, update status, assign bib numbers, create payment records.
-   **Modern UI**: Built with Bootstrap 5.3 for a responsive and modern look.

## Setup Instructions

These instructions assume you have XAMPP (or a similar Apache + MySQL + PHP environment) installed on your Windows machine.

### 1. Project Placement

1.  Extract (or clone) this project into your XAMPP `htdocs` directory.
    For example: `C:\xampp\htdocs\marathon\`

### 2. Configure Apache Virtual Host (Recommended for Clean URLs)

1.  Open your Apache `httpd-vhosts.conf` file. You can usually find it at `C:\xampp\apache\conf\extra\httpd-vhosts.conf`.
2.  Add the following Virtual Host configuration:

    ```apache
    <VirtualHost *:80>
        DocumentRoot "C:/xampp/htdocs/marathon/public"
        ServerName marathon.local
        <Directory "C:/xampp/htdocs/marathon/public">
            Options Indexes FollowSymLinks
            AllowOverride All
            Require all granted
        </Directory>
    </VirtualHost>
    ```
    *   **Note**: Adjust `DocumentRoot` if your path differs.
3.  Save the file.
4.  Open your system's `hosts` file. You can usually find it at `C:\Windows\System32\drivers\etc\hosts`.
5.  Add the following line to the end of the `hosts` file:

    ```
    127.0.0.1       marathon.local
    ```
    *   You might need administrator privileges to edit the `hosts` file.
6.  Save the `hosts` file.
7.  Restart your Apache server from the XAMPP Control Panel.

Now you can access the application via `http://marathon.local/`.

**Alternative (if you don't want Virtual Hosts):**
You can access the application via `http://localhost/marathon/public/`. However, the routing might require minor adjustments to the `RewriteBase` in `public/.htaccess` if not using `/marathon/public/` as the base. The current `.htaccess` is configured for `/marathon/public/`.

### 3. Database Setup

1.  Start MySQL from the XAMPP Control Panel.
2.  Open phpMyAdmin (usually `http://localhost/phpmyadmin/`).
3.  Create a new database named `marathon_db`.
4.  Select the `marathon_db` database.
5.  Go to the "Import" tab.
6.  Click "Choose File" and select the `chombueng_marathon_schema_seed.sql` file from your project root.
7.  Click "Go" to import the schema and seed data.

### 4. Database Connection Configuration

1.  Open `app/config/db.php`.
2.  Verify or update the following constants based on your MySQL setup:

    ```php
    define('DB_HOST', '127.0.0.1'); // Or 'localhost'
    define('DB_NAME', 'marathon_db');
    define('DB_USER', 'root'); // Your DB username
    define('DB_PASS', '');     // Your DB password (often empty for XAMPP root user)
    define('DB_CHARSET', 'utf8mb4');
    ```
    *   **Important**: If you changed the `DB_PASS` for your `root` MySQL user, update it here.

### 5. Generate Password Hashes (Optional but Recommended)

The `chombueng_marathon_schema_seed.sql` file comes with pre-generated bcrypt hashes for `adminpass` and `runner123`. For production or if you want to use different passwords, you can generate new hashes.

1.  Open a command prompt (or PowerShell) in your project root (`C:\xampp\htdocs\marathon\`).
2.  Run the `generate_hash.php` script:
    ```bash
    php generate_hash.php your_desired_password
    ```
3.  Copy the generated hash and replace the corresponding hash in the `users` table in your `marathon_db` (via phpMyAdmin) or directly in `chombueng_marathon_schema_seed.sql` before importing.

## Testing Login (Default Credentials)

After completing the setup, you can access the application at `http://marathon.local/` (or `http://localhost/marathon/public/`). You will be redirected to the login page.

Use the following default credentials:

### Admin User
-   **Email**: `admin@cbm.local`
-   **Password**: `adminpass` (hashed in DB)

### Runner Users
-   **Email**: `somchai.runner@cbm.local`
-   **Password**: `runner123` (hashed in DB)
-   **Email**: `suda.runner@cbm.local`
-   **Password**: `runner123` (hashed in DB)
-   **Email**: `preecha.runner@cbm.local` (Disabled/Senior Eligible)
-   **Password**: `runner123` (hashed in DB)

Try logging in with different roles and navigating to their respective dashboards and protected pages to verify the role-based access control.

Enjoy!
