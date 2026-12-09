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
| **Admin** |uwajenezafabien111@gmail.com | sangano12@@ |
| **Seller** |  nsengimana12@gmail.com | eric12@@  |
| **Buyer** | fabienuwajeneza0@gmail.com | sangano12@@ |

### Testing Guide:
1. **Admin:** Log in to view the dashboard, manage users, cars, enquiries, and moderate reports.
2. **Seller:** Log in to add a new car, edit your cars, or view enquiries for your cars.
3. **Buyer:** Log in to browse cars, submit an enquiry, or report a suspicious listing.

   

    happy path + failure path
   
   1.Happ path for registration seccessful:<img width="911" height="414" alt="Screenshot 2026-12-01 184645" src="https://github.com/user-attachments/assets/fddaa0fd-f9d8-4393-97f9-64244ca4446c" />

   
   2.Happ path for login successful:<img width="933" height="486" alt="Screenshot 2026-12-01 184708" src="https://github.com/user-attachments/assets/cb40f865-1358-4d06-87c7-5dac5342a2db" />

   
   3.Happy path for car added successful:<img width="936" height="392" alt="Screenshot 2026-11-24 112435" src="https://github.com/user-attachments/assets/0214ef0c-e22a-41f3-897e-2b6cf5019bd9" />


4.Happy path for send enquiry successful:<img width="938" height="440" alt="Screenshot 2026-11-24 113436" src="https://github.com/user-attachments/assets/def0f860-bd5c-4af9-9d4b-5e221255e8bf" />


5.Failure path for css is not appear: <img width="361" height="440" alt="Screenshot 2026-11-21 205505" src="https://github.com/user-attachments/assets/a54464fc-45dc-4e88-b6e2-adb73b7c68db" />


6.Failure path for missing in login.php:<img width="816" height="365" alt="Screenshot 2026-11-25 120847" src="https://github.com/user-attachments/assets/a2d807b6-d99d-4601-8939-a05a10a8ccf2" />


7.Failure path of missing in browse.php file:<img width="861" height="250" alt="Screenshot 2026-11-24 105857" src="https://github.com/user-attachments/assets/96e94f51-e39e-4eda-9aa8-eb77cd970dc6" />


8.Failure path for Email already registed:<img width="954" height="461" alt="Screenshot 2026-11-24 111830" src="https://github.com/user-attachments/assets/5022a16c-9014-45ea-aef1-534402fce052" />


9.Failure path for invalid email:<img width="953" height="436" alt="Screenshot 2026-11-24 111951" src="https://github.com/user-attachments/assets/a8bfda1b-5622-47e3-b873-f84e3f13dcd6" />


10.Failure path for missing code in Enqiry.php file: <img width="954" height="107" alt="Screenshot 2026-12-01 171050" src="https://github.com/user-attachments/assets/76ed3d96-072b-4810-bfc5-f0cc7e440218" />


11.Failure path for missing code in sign in error :<img width="959" height="121" alt="Screenshot 2026-12-01 171121" src="https://github.com/user-attachments/assets/6aa11c35-5464-43a5-8ecb-35d55d210382" />








   
   


   

