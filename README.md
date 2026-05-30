# 🐾 PawsHome — Pet Adoption Management System

A complete, fully-functional Pet Adoption Management System built with **PHP, MySQL, Bootstrap 5, JavaScript, and AJAX**.

---

## ✨ Features

### Public Pages
- 🏠 **Home** — Hero section, featured pets, how-it-works, category filters
- 🔍 **Pet Listings** — Searchable, filterable grid with pagination
- 🐾 **Pet Detail** — Full info page with adoption request form
- ℹ️ **About** — Mission, team, and statistics
- 💬 **Contact** — AJAX-powered contact form

### Authentication
- 🔐 **Admin Login** — Separate secure admin portal
- 👤 **User Register / Login** — With password strength meter
- 🚪 **Logout** — Both admin and user sessions

### User Dashboard
- 📊 Dashboard with stats (requests, favourites)
- ❤️ Favourites — Save and manage favourite pets
- 📋 Adoption Requests — Track status of applications
- 👤 Profile — Edit name, phone, address, and password

### Admin Dashboard
- 📊 **Dashboard** — Live stats, recent pets, recent requests, category chart
- 🐾 **Manage Pets** — Full CRUD with AJAX, image upload, bulk delete, featured toggle
- 👥 **Manage Users** — Search, activate/deactivate, delete users
- 📝 **Adoption Requests** — Approve / Reject / Complete with modal details
- 📬 **Messages** — View, mark-read, and delete contact messages
- 📈 **Reports** — Pie/bar charts (Chart.js), top breeds, adoption rate
- 🔧 **Profile** — Edit admin name, email, and password

---

## 🗄️ Database Tables

| Table               | Description                           |
|---------------------|---------------------------------------|
| `admins`            | Admin accounts                        |
| `users`             | Public user accounts                  |
| `pets`              | Pet records with all metadata         |
| `adoption_requests` | User adoption applications            |
| `favorites`         | User's saved/favourite pets           |
| `contacts`          | Messages from the contact form        |

---

## 📁 Folder Structure

```
pawsHome/
├── .htaccess                 ← Apache config + security
├── index.php                 ← Root redirect
├── 404.php                   ← Custom 404 page
│
├── config/
│   ├── config.php            ← App + DB constants
│   └── auth.php              ← Auth helpers, sanitize, upload
│
├── database/
│   ├── Database.php          ← PDO singleton wrapper
│   └── pawshome.sql          ← Full SQL dump (run this first)
│
├── models/
│   ├── Pet.php
│   ├── User.php
│   ├── Admin.php
│   ├── AdoptionRequest.php
│   └── Favorite.php
│
├── controllers/              ← AJAX endpoints (return JSON)
│   ├── PetController.php
│   ├── AuthController.php
│   ├── AdoptionController.php
│   ├── UserController.php
│   ├── AdminController.php
│   └── ContactController.php
│
├── views/
│   ├── partials/             ← Reusable components
│   │   ├── navbar.php
│   │   ├── footer.php
│   │   ├── sidebar.php       ← Admin sidebar
│   │   └── topnav.php        ← Admin top bar
│   │
│   ├── public/               ← Public-facing pages
│   │   ├── index.php
│   │   ├── pets.php
│   │   ├── pet-detail.php
│   │   ├── about.php
│   │   ├── contact.php
│   │   ├── login.php
│   │   └── register.php
│   │
│   ├── user/                 ← Logged-in user area
│   │   ├── dashboard.php
│   │   ├── favorites.php
│   │   ├── requests.php
│   │   ├── profile.php
│   │   └── logout.php
│   │
│   └── admin/                ← Admin panel
│       ├── login.php
│       ├── logout.php
│       ├── dashboard.php
│       ├── pets.php
│       ├── users.php
│       ├── adoptions.php
│       ├── messages.php
│       ├── reports.php
│       └── profile.php
│
├── assets/
│   ├── css/style.css         ← Full custom stylesheet
│   ├── js/
│   │   ├── main.js           ← AJAX helpers, modals, dark mode
│   │   └── admin-pets.js     ← Pets CRUD page JS
│   └── images/
│       └── default-pet.jpg
│
└── uploads/
    └── pets/                 ← Uploaded pet images go here
```

---

## 🚀 Installation (XAMPP)

### Step 1 — Copy Project Files
```
Copy the `pawsHome` folder to:
C:\xampp\htdocs\pawsHome\
```

### Step 2 — Create the Database
1. Open your browser and go to **http://localhost/phpmyadmin**
2. Click **New** in the left panel
3. Create a database named `pawshome` (UTF8mb4, unicode_ci)
4. Select `pawshome`, click **Import**
5. Choose `pawsHome/database/pawshome.sql` and click **Go**

### Step 3 — Configure Database Connection
Open `config/config.php` and update if needed:
```php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');       // your MySQL username
define('DB_PASS', '');           // your MySQL password
define('DB_NAME', 'pawshome');
```

### Step 4 — Set App URL
In `config/config.php`, confirm:
```php
define('APP_URL', 'http://localhost/pawsHome');
```
> ⚠️ **No trailing slash.** Adjust if your folder name differs.

### Step 5 — Set Upload Permissions
Make sure `uploads/pets/` is writable. On Windows/XAMPP this is usually automatic.
On Linux/Mac:
```bash
chmod 755 uploads/pets/
```

### Step 6 — Enable Apache mod_rewrite (optional)
If you get `.htaccess` errors, open XAMPP Apache config (`httpd.conf`) and ensure:
```
AllowOverride All
```
is set for your `htdocs` directory.

### Step 7 — Open the App
- **Public site:** http://localhost/pawsHome
- **Admin panel:** http://localhost/pawsHome/views/admin/login.php

---

## 🔑 Default Credentials

### Admin Account
| Field    | Value                  |
|----------|------------------------|
| Email    | admin@pawshome.com     |
| Password | password               |

### Demo User Account
| Field    | Value              |
|----------|--------------------|
| Email    | john@example.com   |
| Password | password           |

> ⚠️ **Change all passwords immediately after first login in production!**

---

## 🛡️ Security Features

- ✅ PDO Prepared Statements (no SQL injection)
- ✅ `password_hash()` / `password_verify()` (bcrypt)
- ✅ `htmlspecialchars()` on all output (XSS prevention)
- ✅ `strip_tags()` + `trim()` input sanitisation
- ✅ File type validation using `finfo` (MIME check)
- ✅ File size limit enforcement (5 MB default)
- ✅ Session-based authentication with role separation
- ✅ Direct folder access blocked via `.htaccess`
- ✅ Security headers (X-Frame-Options, X-XSS-Protection)

---

## 🎨 Tech Stack

| Layer      | Technology                              |
|------------|-----------------------------------------|
| Backend    | PHP 8.1+ with PDO                       |
| Database   | MySQL 5.7+ / MariaDB 10.4+              |
| Frontend   | Bootstrap 5.3 + custom CSS              |
| Icons      | Bootstrap Icons 1.11                    |
| Charts     | Chart.js 4                              |
| Alerts     | SweetAlert2 + custom toast system       |
| Fonts      | Google Fonts (Nunito + Playfair Display)|
| JS         | Vanilla ES2020 — no jQuery              |

---

## 🌟 Key UI/UX Highlights

- 🌙 **Dark Mode** — Toggle persisted in localStorage
- 📱 **Fully Responsive** — Mobile, tablet, desktop
- ⚡ **AJAX CRUD** — No full page reloads on the pets table
- 🖼️ **Drag-and-drop Image Upload** — With live preview
- ✅ **Bulk Delete** — Select multiple pets and delete at once
- 💫 **Smooth Animations** — Fade-up cards, hover effects
- 🔔 **Toast Notifications** — Non-blocking success/error feedback
- 💬 **SweetAlert2 Confirms** — For destructive actions

---

## 📝 Customisation Tips

### Change the app name
Edit `config/config.php`:
```php
define('APP_NAME', 'MyPetShelter');
```
Then search-replace "PawsHome" in the view files.

### Change items per page
```php
define('ITEMS_PER_PAGE', 12);  // config/config.php
```

### Add a new pet category
1. Add option to the `ENUM` in `pets` table (SQL `ALTER TABLE`)
2. Add the option to category `<select>` fields in `views/admin/pets.php`
3. Add the emoji/link in `views/public/index.php` category row

### Enable email notifications
Add PHPMailer via Composer:
```bash
composer require phpmailer/phpmailer
```
Then call it from `controllers/AdoptionController.php` after a status change.

---

## 🐛 Troubleshooting

| Problem                       | Fix                                                      |
|-------------------------------|----------------------------------------------------------|
| Blank page / PHP errors       | Enable error reporting: add `error_reporting(E_ALL); ini_set('display_errors',1);` to `config/config.php` temporarily |
| Images not uploading          | Check `uploads/pets/` exists and is writable             |
| Database connection failed    | Verify credentials in `config/config.php`                |
| `.htaccess` 500 error         | Disable or remove `.htaccess`, or enable `mod_rewrite`   |
| Session not persisting        | Ensure `session_start()` is called via `auth.php`        |
| AJAX returns HTML not JSON    | A PHP error is being output — check error logs           |

---

## 📄 License

This project is provided for **educational purposes**. Free to use, modify, and distribute.

---

*Built with ❤️ for animal lovers everywhere. Every pet deserves a home.*
