# Elegance Salon Management System

A production-ready Salon Management System built with **Laravel 10**, featuring a premium luxury UI, Role-Based Access Control (RBAC), and comprehensive management modules.

## Features

-   **Public Facing**:
    -   Luxury Landing Page
    -   Multi-step Appointment Booking Wizard (Services -> Staff -> Time -> Details)
-   **Admin Dashboard**:
    -   **Overview**: Revenue charts, stats cards.
    -   **Calendar**: Weekly view of appointments using FullCalendar.
    -   **Management**: Services, Staff (with specialized roles), Clients, Inventory (with Stock Alerts).
    -   **Finance**: Manual Payment recording, Invoicing, and Financial Reports.
-   **RBAC**:
    -   **Admin**: Full access.
    -   **Staff**: View own schedule.
    -   **Client**: View history (basic).

## Installation

1.  **Clone the repository**
2.  **Install Dependencies**:
    ```bash
    composer install
    npm install
    ```
3.  **Environment Setup**:
    -   Copy `.env.example` to `.env`
    -   Configure Database credentials (`DB_DATABASE=elegance_salon`)
4.  **Database Setup**:
    ```bash
    php artisan migrate --seed
    ```
    *Seeds default Admin: `admin@elegance.com` / `password`*
5.  **Build Assets**:
    ```bash
    npm run build
    ```
6.  **Run Server**:
    ```bash
    php artisan serve
    ```

## Tech Stack

-   **Backend**: Laravel 10 (PHP 8.2+)
-   **Frontend**: Tailwind CSS, Alpine.js, Blade Templates
-   **Database**: MySQL
-   **Charts**: Chart.js
-   **Calendar**: FullCalendar v6

## License
MIT
