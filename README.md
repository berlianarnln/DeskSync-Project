# 🏢 DeskSync - Backend REST API (Week 1)

DeskSync is a robust team task management and daily standup reporting system built with an enterprise-grade REST API architecture using **Laravel 11** and **Laravel Sanctum**.

## 🚀 Core Features (Week 1 Verified)
- **Robust Authentication**: Secure Register, Login, and Logout functionality powered by Bearer Tokens (Laravel Sanctum).
- **Consistent JSON Response**: All endpoints return uniform data structures via a unified *Custom API Response Trait*, ensuring structural integrity that recruiters notice.
- **Business Logic Constraints**: Strict validation limiting daily standup submissions to a maximum of one entry per user per day to prevent data duplication (409 Conflict).
- **Role-Based Access Control (RBAC)**: Dynamic permission management via a *Custom Role Middleware* (Members are strictly forbidden from accessing managerial consolidation endpoints / 403 Forbidden).

## 🛠️ Tech Stack
- **Framework**: Laravel 13
- **Authentication**: Laravel Sanctum
- **Database**: MySQL

## 📦 Project Setup & Installation Guide

1. **Clone the Repository**
```bash
   git clone [https://github.com/berlianarnln/DeskSync-Project.git]
   cd DeskSync-Project/desksync-backend
```

2. **Install Dependencies**
```bash
   composer install
```

3. **Environment Setup**
- Copy .env.example to .env
- Configure your local database credentials (DB_DATABASE, DB_USERNAME, DB_PASSWORD) inside the .env file.

4. **Generate Application Key & Run Migrations with Seeders**
```bash
   php artisan key:generate
   php artisan migrate:fresh --seed
```
(This process will automatically populate the database with default Manager and Member accounts for seamless testing).

5. **Start the Local Development Server**
```bash
   php artisan serve
```
The API endpoints are now fully operational and ready for Postman testing at http://127.0.0.1:8000/api