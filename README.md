# Library Management System

A robust, clean, and scalable Library Management System developed with Laravel. This project was built to demonstrate proficiency in creating production-ready applications, strictly adhering to clean code practices, SOLID principles, and modern architectural patterns suitable for enterprise environments.

## Architecture & Code Quality

Instead of clustering business logic within the controllers (a common anti-pattern), this application implements a **Service Layer Architecture**.

*   **Service Classes (`BookService.php`, `BorrowingService.php`):** Responsible for executing domain logic. This keeps the controllers slim, readable, and exclusively focused on handling HTTP requests and responses.
*   **Form Requests (`StoreBookRequest.php`, `UpdateBookRequest.php`):** Validation logic and authorization gates securely manage incoming data prior to it ever reaching the controller.
*   **Database Design:** Eloquent ORM is used with correctly structured migrations, featuring cascading foreign keys and properly indexed relationships.
*   **Views:** Clean, unopinionated Blade components built with Tailwind CSS, ensuring responsiveness alongside maintainable UI logic.

## Key Features

*   **Role-Based Access Control (RBAC):** Distinct `admin` and `member` roles. Admins manage the catalog and oversee all borrowings; members can browse the catalog and initiate book checkouts.
*   **Inventory Tracking:** The system safely tracks `total_copies` versus `available_copies` preventing over-borrowing through decrement/increment logic within the Service layer.
*   **Borrowing Workflow:** Members can borrow books specifying a due date, and admins or members can execute book returns which intelligently updates inventory count.

## Local Setup & Quick Start

To make testing incredibly easy without complex environment dependencies, the application comes configured to use **SQLite** out of the box.

### 1. Clone & Install
```bash
git clone https://github.com/SachithGamage12/LMS.git
cd LMS
composer install
npm install
npm run build
```

### 2. Environment Variables
If the `.env` file does not exist, copy the example:
```bash
cp .env.example .env
php artisan key:generate
```
*(Ensure `DB_CONNECTION=sqlite` is set in your `.env` and remove other DB configurations).*

### 3. Database Preparation
Create the SQLite database file and migrate with seeders:
```bash
touch database/database.sqlite
php artisan migrate:fresh --seed
```

### 4. Serve the Application
```bash
php artisan serve
```
Navigate to `http://localhost:8000`.

## Test Accounts

The automatic database seeder provisions two functional endpoints for immediate testing:

**Admin Account**
*   **Email:** `admin@example.com`
*   **Password:** `password`

**Member Account**
*   **Email:** `member@example.com`
*   **Password:** `password`
