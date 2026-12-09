# Online Car Marketplace System

A secure, responsive, Vanilla PHP + MySQL web marketplace where sellers list cars,
buyers browse and enquire, and admins moderate the platform.

## Stack
- **Frontend:** HTML5, CSS3, Vanilla JS (Fetch API)
- **Backend:** Vanilla PHP 8 (MVC, sessions, PDO)
- **Database:** MySQL (3NF, InnoDB)
- **No frameworks, no libraries, no Bootstrap, no jQuery.**

## Features
- Role-based auth (admin / seller / buyer) with `password_hash` & `password_verify`
- Full CRUD on cars (seller) and cars+users (admin)
- Enquiry create (buyer) + read (seller/admin)
- Report create (any logged-in user) + full admin moderation
- **Live search** with Fetch API + JSON endpoint (`api/cars_search.php`)
- CSRF on every POST form
- All output escaped via `htmlspecialchars()`
- Server-side validation and ownership checks

## Requirements
- XAMPP (PHP 8.x + MySQL/MariaDB)
- Modern browser

## Installation
1. Copy the folder to `C:\xampp\htdocs\online-car-marketplace\`
2. Start Apache + MySQL in XAMPP
3. Open phpMyAdmin → import `database/schema.sql`
4. Import `database/seed.sql`
5. To create an administrator from a new account, register through the UI and run
   `UPDATE users SET role='admin' WHERE email='your@email.com';`
6. Copy the 8 car images into `public/assets/images/`
7. Open `http://localhost/online-car-marketplace/public/`



## Routes
| Route | Description |
|-------|-------------|
| `?route=home` | Homepage |
| `?route=browse` | Browse cars (live search) |
| `?route=car_details&id=1` | Car details |
| `?route=login` / `register` | Auth |
| `?route=seller_dashboard` | Seller panel |
| `?route=buyer_dashboard` | Buyer panel |
| `?route=admin_dashboard` | Admin panel |
| `?route=profile` | Profile |

## Security checklist
- [x] `password_hash()` / `password_verify()`
- [x] CSRF tokens on every POST
- [x] `htmlspecialchars()` on all output
- [x] PDO prepared statements everywhere
- [x] Server-side validation
- [x] Session regeneration after login
- [x] Role-based authorization
- [x] Ownership checks on seller edits/deletes

## Developer
- Name: [UWAJENEZA FABIEN]
- BIT Year 3
- Student #: [224013223]

## 🔐 Test Accounts (For Lecturer/Grader)

To test the system, please use the following credentials:

| Role | Email | Password |
|------|-------|----------|
| **Admin** |uwajenezafabien111@gmail.com | sangano12@@|
| **Seller** | nsengimana12@gmail.com  | eric12@@  |
| **Buyer** | fabienuwajeneza0@gmail.com |sangano12@@  |

### Testing Guide:
1. **Admin:** Log in to view the dashboard, manage users, cars, enquiries, and moderate reports.
2. **Seller:** Log in to add a new car, edit your cars, or view enquiries for your cars.
3. **Buyer:** Log in to browse cars, submit an enquiry, or report a suspicious listing.