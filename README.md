# Lately Café Inventory and Sales Management System with Point of System

A web-based information system for a café, built with **Laravel 13** and **Laravel Breeze**. It covers product and category records, stock tracking, a point-of-sale (POS) screen, sales history, management reports and role-based access for Admin and Staff users.

> **Course:** IT 110 · Final Project (Laravel Information Management System) · 1st Semester, SY 2026–2027
> **Section:** AIBJ2
> **Repository:** https://github.com/stefaney-tech/Final-Lara-Proj-AIBJ2-Buladaco-Bilbao-Moca

---

## 1. Group Members

| #   | Member                        | Role         | GitHub                                                          |
| --- | ----------------------------- | ------------ | --------------------------------------------------------------- |
| 1   | Princess Stefaney S. Buladaco | Group Leader | [dev-member1-Buladaco](https://github.com/stefaney-tech)        |
| 2   | Bernie Bilbao                 | Member       | [dev-member2-Bilbao](https://github.com/glennberniebilbao-cmyk) |
| 3   | Ranier James Moca             | Member       | [dev-member3-Moca](https://github.com/RJMOCA-0905)              |

## 2. Modules and Branches

| Member       | Branch                 | Module                                                            | What it includes                                                                                                                                                                                                                                   |
| ------------ | ---------------------- | ----------------------------------------------------------------- | -------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| 1 – Buladaco | `dev-member1-Buladaco` | **Authentication, Dashboard and Integration**                     | Breeze login, Admin/Staff roles, role middleware (only Admin can delete), Netflix-style staff login, admin-managed Staff Accounts with photos, Profile page, Dashboard with summary cards and a Chart.js sales chart, shared layout and navigation |
| 2 – Bilbao   | `dev-member2-Bilbao`   | **Main Records: Products** and **Supporting Module: Categories**  | Products CRUD (list, create, view, edit, delete) with image upload, search and pagination; Categories CRUD linked to products                                                                                                                      |
| 3 – Moca     | `dev-member3-Moca`     | **Transactions: Sales / POS**, plus **Inventory** and **Reports** | POS checkout, sales history and details, void sale (restores stock), inventory stock in / out / adjustment with movement history, date-range reports with print layout                                                                             |

Pull Requests were opened from each member's branch to `main` and merged by the Group Leader.

## 3. Features

- **Login with roles:** Admin signs in with email and password. Staff pick their profile (name and photo) and enter their password. Only an Admin can create staff accounts.
- **Role-based access:** Only Admin can delete products and categories, manage staff accounts and edit profile information or passwords. Staff cannot change their own profile details.
- **Dashboard:** summary cards, inventory alerts, an interactive seven-day sales chart (Chart.js) and recent sales.
- **Products and categories:** full CRUD, image upload, search, pagination and server-side validation.
- **Inventory:** stock in, stock out and adjustment, a full movement history and low-stock / out-of-stock status.
- **POS:** product grid, order ticket, Cash / GCash / Debit Card / Credit Card payment and automatic stock deduction.
- **Sales history:** filters by transaction number, status and date; transaction details; voiding a sale restores stock and logs the movement.
- **Reports:** date-range sales and inventory reports with a print-friendly layout.
- **Validation and feedback:** server-side validation with error messages on forms and flash messages after create, update and delete.

## 4. Entity Relationship Diagram (ERD)

![ERD](docs/erd.png)

## 5. Setup Steps

**Requirements:** PHP 8.3 or newer, Composer 2, Node.js 20.19+ (or 22.12+) and npm, Git.

```bash
# 1. Clone the repository
git clone https://github.com/stefaney-tech/Final-Lara-Proj-AIBJ2-Buladaco-Bilbao-Moca.git
cd Final-Lara-Proj-AIBJ2-Buladaco-Bilbao-Moca

# 2. Install PHP dependencies
composer install

# 3. Create the environment file
cp .env.example .env            # Windows (Command Prompt): copy .env.example .env

# 4. Generate the application key
php artisan key:generate

# 5. Create the SQLite database file (the default connection in .env)
touch database/database.sqlite  # Windows (Command Prompt): type nul > database\database.sqlite

# 6. Create the tables and load the demo data
php artisan migrate --seed

# 7. Link the public storage folder (needed for product and staff photos)
php artisan storage:link

# 8. Install and run the front-end assets
npm install
npm run dev
```

In a second terminal, start the application:

```bash
php artisan serve
```

Open **http://127.0.0.1:8000** in your browser. Optional: set `APP_NAME="Lately Café"` in `.env`.

To run the automated tests: `php artisan test`

## 6. Default Login Accounts (from the seeder)

| Role  | Name  | Email                        | Password    |
| ----- | ----- | ---------------------------- | ----------- |
| Admin | Admin | `admin_latelycafe@gmail.com` | `Admin123@` |
| Staff | Staff | `staff_latelycafe@gmail.com` | `Staff123@` |

**How to sign in:** on the login page choose **Admin** and enter the email and password, or choose **Staff**, click your profile and enter the password. Staff do not type an email.

| Action                                                        | Admin |     Staff      |
| ------------------------------------------------------------- | :---: | :------------: |
| Dashboard, Products (view, add, edit), Categories (add, edit) |  ✅   |       ✅       |
| Inventory, POS, Sales history, Reports                        |  ✅   |       ✅       |
| Delete products and categories                                |  ✅   |       ❌       |
| Create, edit, deactivate and delete staff accounts            |  ✅   |       ❌       |
| Edit own profile and password                                 |  ✅   | ❌ (read-only) |

## 7. Screenshots

### Member 1 – Authentication, Dashboard and Integration

|                    Login (Admin)                    |            Login (Staff profile picker)             |
| :-------------------------------------------------: | :-------------------------------------------------: |
| ![Login Admin](docs/screenshots/01-login-admin.png) | ![Login Staff](docs/screenshots/02-login-staff.png) |

|                    Dashboard                    |                      Staff Accounts                       |
| :---------------------------------------------: | :-------------------------------------------------------: |
| ![Dashboard](docs/screenshots/03-dashboard.png) | ![Staff Accounts](docs/screenshots/04-staff-accounts.png) |

|                     Profile (Admin)                     |               Profile (Staff, read-only)                |
| :-----------------------------------------------------: | :-----------------------------------------------------: |
| ![Profile Admin](docs/screenshots/05-profile-admin.png) | ![Profile Staff](docs/screenshots/06-profile-staff.png) |

### Member 2 – Products and Categories

|                   Products                    |                     Product details                      |
| :-------------------------------------------: | :------------------------------------------------------: |
| ![Products](docs/screenshots/07-products.png) | ![Product details](docs/screenshots/08-product-show.png) |

|                  Add / Edit Product                   |                    Categories                     |
| :---------------------------------------------------: | :-----------------------------------------------: |
| ![Product form](docs/screenshots/09-product-form.png) | ![Categories](docs/screenshots/10-categories.png) |

### Member 3 – Sales, Inventory and Reports

|                 POS                 |                      Sales History                      |
| :---------------------------------: | :-----------------------------------------------------: |
| ![POS](docs/screenshots/11-pos.png) | ![Sales History](docs/screenshots/12-sales-history.png) |

|                     Sale Details                      |                    Inventory                    |
| :---------------------------------------------------: | :---------------------------------------------: |
| ![Sale Details](docs/screenshots/13-sale-details.png) | ![Inventory](docs/screenshots/14-inventory.png) |

|             Management Reports              |
| :-----------------------------------------: |
| ![Reports](docs/screenshots/15-reports.png) |

## 8. Technology Stack

Laravel 13 · PHP 8.3 · Laravel Breeze (Blade) · SQLite · Tailwind CSS 3 · Alpine.js · Chart.js 4 · Vite 7

---

_Lately Café Management System · IT 110 Final Project_
