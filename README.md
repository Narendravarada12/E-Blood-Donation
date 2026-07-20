# 🩸 E-Blood Donation System

A full-stack web application built with **Laravel 10+ + Blade + Tailwind CSS + MySQL** to connect blood donors with patients in need.

---

## 🚀 Quick Setup (VS Code)

### Prerequisites
- PHP 8.1+
- Composer
- MySQL
- Node.js (for assets if needed)

---

### Step 1 — Clone / Extract the Project
Extract the ZIP into your desired folder and open it.

---

### Step 2 — Install Dependencies
```bash
composer install
```

---

### Step 3 — Environment Setup
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` and set your database credentials:
```env
DB_DATABASE=eblood
DB_USERNAME=root
DB_PASSWORD=your_password
```

---

### Step 4 — Create Database
Log in to MySQL and run:
```sql
CREATE DATABASE eblood CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

---

### Step 5 — Run Migrations & Seed
```bash
php artisan migrate --seed
```

This creates all tables and seeds:
- 4 badges (First Donation, Bronze, Silver, Gold)
- 1 admin account
- 10 sample donors
- 7 blood requests
- 15 sample donations

---

### Step 6 — Start the Server
```bash
php artisan serve
```

Visit: **http://localhost:8000**

---

## 🔐 Login Credentials

### User (Donor)
| Email | Password |
|-------|----------|
| arjun@example.com | password123 |
| narendra@example.com | password123 |
| chaitanya@example.com | password123 |

Register new accounts at `/register`

### Admin
| Email | Password |
|-------|----------|
| admin@eblood.com | admin@123 |

Admin panel: **http://localhost:8000/admin/login**

---

## 📁 Project Structure

```
eblood/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php       # Login, Register, Password Reset
│   │   │   ├── UserController.php       # Dashboard, Profile, Donors, Badges
│   │   │   ├── AdminController.php      # Admin Panel
│   │   │   ├── BloodRequestController.php
│   │   │   └── DonationController.php
│   │   └── Middleware/
│   │       └── AdminMiddleware.php      # Protects admin routes
│   └── Models/
│       ├── User.php
│       ├── Admin.php
│       ├── BloodRequest.php
│       ├── Donation.php
│       └── Badge.php
├── database/
│   ├── migrations/                      # 6 migration files
│   └── seeders/                         # 5 seeders
├── resources/views/
│   ├── layouts/
│   │   ├── app.blade.php               # User layout
│   │   └── admin.blade.php             # Admin layout
│   ├── auth/                           # Login, Register, Password Reset
│   ├── user/                           # Dashboard, Profile, Requests, Donors, Badges
│   └── admin/                          # Dashboard, Users, Requests, Donations
├── routes/
│   └── web.php                         # All routes
└── config/
    └── auth.php                        # User + Admin guards
```

---

## ✨ Features

### User Side
- ✅ Register / Login / Forgot Password
- ✅ Dashboard with stats and active requests
- ✅ Submit blood requests with urgency levels
- ✅ Browse and filter blood requests
- ✅ Find donors by blood group / city / state
- ✅ Donate blood directly from request page
- ✅ Donation history
- ✅ Badge/Achievement system (First, Bronze, Silver, Gold)
- ✅ Profile management with availability toggle

### Admin Panel
- ✅ Separate admin login (different guard)
- ✅ Dashboard with analytics + charts
- ✅ Approve / Reject blood requests
- ✅ Activate / Deactivate users
- ✅ View all donations
- ✅ Filter and search across all sections

### API Ready
- `POST /api/v1/login` — Returns Sanctum token
- `GET /api/v1/donors` — List donors (filterable)
- `GET /api/v1/requests` — List active blood requests

---

## 🛡️ Security
- Passwords hashed with Bcrypt
- CSRF protection on all forms
- Role-based access (user/admin guards)
- Input validation on all forms
- Admin middleware protecting all `/admin/*` routes

---

## 🗄️ Database Tables
| Table | Purpose |
|-------|---------|
| users | Donor accounts |
| admins | Admin accounts |
| blood_requests | Patient blood requests |
| donations | Donation records |
| badges | Badge definitions |
| user_badges | User-badge pivot |
| password_reset_tokens | Password resets |

---

## 🎨 Tech Stack
- **Backend:** Laravel 10+
- **Frontend:** Blade Templates + Tailwind CSS (CDN)
- **Charts:** Chart.js
- **Icons:** Font Awesome 6
- **Database:** MySQL
- **Auth:** Laravel Guards (user + admin)
- **API Auth:** Laravel Sanctum
