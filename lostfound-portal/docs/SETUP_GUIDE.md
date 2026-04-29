# Setup Guide (XAMPP)

## 1) Copy Project Into XAMPP

1. Copy the folder `lostfound-portal/` into `C:\xampp\htdocs\lostfound-portal`
2. Ensure Apache + MySQL are running in XAMPP Control Panel.

## 2) Create Database

1. Open phpMyAdmin: `http://localhost/phpmyadmin`
2. Import SQL file: `lostfound-portal/database/lostfound_portal.sql`

This creates database `lostfound_portal`, tables, view, trigger, and stored procedure.

## 3) Configure App URL + DB Credentials

1. Copy `lostfound-portal/config/local.php.example` to `lostfound-portal/config/local.php`
2. Edit `lostfound-portal/config/local.php`:
   - `app.base_url` should match your local URL:
     - `http://localhost/lostfound-portal/public`
   - DB config (default XAMPP):
     - host `127.0.0.1`, user `root`, pass empty

## 4) Seed Demo Accounts + Sample Items

Open:
- `http://localhost/lostfound-portal/public/setup/seed.php`

Click "Run Seeder". This creates:
- Admin: `admin@campus.local` / `Admin@123`
- Students: `asha@student.local` / `Student@123`, `ravi@student.local` / `Student@123`
- Sample lost/found items

After seeding, delete `lostfound-portal/public/setup/seed.php`.

## 5) Run

Open:
- `http://localhost/lostfound-portal/public`

## 6) Stored Procedure (Monthly Report)

In phpMyAdmin SQL tab:

```sql
CALL sp_monthly_lost_found_report(2026, 4);
```

## 7) Trigger Check (Claim Approved -> Returned)

1. Login as student, submit a claim on any item.
2. Login as admin, approve the claim.
3. The item status becomes `Returned` automatically (trigger).

