# TMS - Task Management System (Professional Dashboard)

A state-of-the-art Task Management System built with **Laravel 12**, **Blade**, and **Tailwind CSS**. This application features a premium, high-contrast admin dashboard designed for maximum productivity and professional project tracking.

## 🚀 Key Features
- **Premium Admin Interface**: High-contrast Navy/White design with professional typography (Outfit & Inter).
- **AJAX-Powered CRUD**: Seamless task management (Create, Read, Update, Delete) without page reloads.
- **File Management**: Integrated system for managing project documents and assets.
- **Responsive Layout**: Fully optimized for Desktop, Tablet, and Mobile devices with a slide-over sidebar.
- **Role-Based Branding**: "Test Mode" indicators and customized branding for professional environments.
- **SweetAlert2 Integration**: Elegant notifications and confirmation modals for all user actions.

## 🛠️ Tech Stack
- **Backend**: Laravel 12 (PHP 8.2+)
- **Frontend**: Laravel Blade, Tailwind CSS, Alpine.js
- **Database**: MySQL / PostgreSQL
- **UI Components**: Custom CSS, SweetAlert2, Google Fonts (Outfit & Inter)

## 📦 Setup Instructions

Follow these steps to set up the project locally:

### 1. Prerequisites
Ensure you have the following installed:
- PHP 8.2 or higher
- Composer
- Node.js & NPM
- XAMPP / WAMP or any local database server

### 2. Clone the Repository
```bash
git clone https://github.com/YOUR_USERNAME/task-manager.git
cd task-manager
```

### 3. Install Dependencies
```bash
composer install
npm install && npm run dev
```

### 4. Environment Setup
Create a copy of the environment file and generate the application key:
```bash
cp .env.example .env
php artisan key:generate
```

### 5. Database Configuration
1. Create a new database named `task_manager` in your SQL server.
2. Update your `.env` file with your database credentials:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_manager
DB_USERNAME=root
DB_PASSWORD=
```

### 6. Run Migrations
```bash
php artisan migrate
```

### 7. Start the Server
```bash
php artisan serve
```
Visit `http://127.0.0.1:8000` in your browser.

## 📝 Credentials (Test Mode)
- **Email**: test@example.com (Or register a new account)
- **Password**: password

## 📄 License
This project is open-source and licensed under the [MIT license](LICENSE).
