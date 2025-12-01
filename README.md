# 📋 TaskFlow Pro - Task Management System

<p align="center">
  <img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo">
</p>

<p align="center">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=for-the-badge&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/TailwindCSS-3.4-38B2AC?style=for-the-badge&logo=tailwind-css&logoColor=white" alt="Tailwind CSS">
  <img src="https://img.shields.io/badge/License-MIT-green.svg?style=for-the-badge" alt="License">
</p>

## 🌟 About TaskFlow Pro

**TaskFlow Pro** is a modern, full-featured task management system built with Laravel 12. It helps individuals and teams stay organized, productive, and in control of their tasks with an intuitive interface and powerful features.

### ✨ Key Features

- 🔐 **User Authentication** - Secure login/registration with Laravel Breeze
- 📝 **CRUD Operations** - Create, Read, Update, Delete tasks 
- 🗑️ **Soft Delete & Trash** - Recover accidentally deleted tasks
- 🔍 **Advanced Search** - Search tasks by title or description
- 🎯 **Priority Levels** - Organize tasks by Low, Medium, or High priority
- 🌍 **Multi-Language Support** - English, Arabic (العربية), and Urdu (اردو)
- 📱 **Responsive Design** - Beautiful UI with Tailwind CSS
- ⚡ **Modern Stack** - Laravel 12, PHP 8.2, Vite, Alpine.js

---


## 🚀 Quick Start

### Prerequisites

Before you begin, ensure you have the following installed:

- **PHP** >= 8.2
- **Composer** >= 2.0
- **MySQL** >= 8.0 
- **Git**

### Installation
```

1. **Install PHP dependencies**
   ```bash
   composer install
   ```

2. **Install Node dependencies**
   ```bash
   npm install
   ```

3. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Configure database**
   
   Edit `.env` file and set your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=task_management
   DB_USERNAME=root
   DB_PASSWORD=
   ```
   
   Or use SQLite (already configured):
   ```env
   DB_CONNECTION=sqlite
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Build assets**
   ```bash
   npm run build
   ```

7. **Start development server**
   ```bash
   php artisan serve
   ```

8. **Visit the application**
   
   Open your browser and navigate to: `http://localhost:8000`

---

## 🛠️ Development

### Run in development mode

```bash
# Terminal 1 - Laravel server
php artisan serve

# Terminal 2 - Vite dev server (hot reload)
npm run dev
```

### Using Composer Scripts

```bash
# Complete setup (install + migrate + build)
composer setup

# Run all dev services (server + queue + logs + vite)
composer dev

# Run tests
composer test
```

---

## 📚 Usage Guide

### Creating a Task

1. Navigate to **Dashboard**
2. Click **"Create Task"** button
3. Fill in:
   - **Title** (required, unique)
   - **Description** (required)
   - **Priority** (Low/Medium/High)
4. Click **"Save Task"**

### Viewing Tasks

- Go to **"View Tasks"** to see all active tasks
- Use the **search bar** to filter tasks
- Tasks are displayed with their priority badges

### Updating a Task

1. Click **"Edit"** on any task
2. Modify the details
3. Click **"Update Task"**

### Deleting Tasks

- **Soft Delete**: Click "Delete" - task moves to trash
- **Restore**: Go to "Trash" and click "Restore"
- **Permanent Delete**: In trash, click "Delete Permanently"

### Changing Language

Click the language dropdown in the navigation bar and select:
- English
- العربية (Arabic)
- اردو (Urdu)

---

## 🗂️ Project Structure

```
task_management_system/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── TaskController.php      # Main task logic
│   │   │   └── ProfileController.php
│   │   └── Middleware/
│   │       └── SetLocale.php           # Language switching
│   └── Models/
│       ├── Task.php                    # Task model
│       └── User.php
├── database/
│   ├── migrations/
│   │   ├── create_tasks_table.php
│   │   └── add_deleted_at_to_tasks_table.php
│   └── seeders/
├── resources/
│   ├── views/
│   │   ├── pages/
│   │   │   ├── create.blade.php        # Create task form
│   │   │   ├── view.blade.php          # Task list
│   │   │   ├── update.blade.php        # Edit task form
│   │   │   └── trash.blade.php         # Deleted tasks
│   │   ├── dashboard.blade.php
│   │   └── layouts/
│   └── lang/
│       ├── en/messages.php
│       ├── ar/messages.php
│       └── ur/messages.php
├── routes/
│   └── web.php                         # Application routes
├── public/
├── tests/
└── composer.json
```

---

## 🔧 Configuration

### Database

The application supports both **MySQL** and **SQLite**. By default, SQLite is configured for quick setup.

**Switch to MySQL:**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### Localization

Add new languages by creating translation files:

```bash
mkdir resources/lang/fr
touch resources/lang/fr/messages.php
```

Update `SetLocale` middleware to include the new locale.

---

## 🧪 Testing

Run the test suite:

```bash
# Run all tests
php artisan test

# Run specific test
php artisan test --filter TaskControllerTest

# Run with coverage
php artisan test --coverage
```

---

## 🔐 Security

### Authentication

- User authentication powered by **Laravel Breeze**
- Email verification available
- Password reset functionality included

### Best Practices

- All routes are protected with `auth` and `verified` middleware
- CSRF protection enabled on all forms
- SQL injection prevention via Eloquent ORM
- XSS protection with Blade templating

**Report vulnerabilities:** If you discover a security issue, please email [your-email@example.com](mailto:your-email@example.com)

---

## 🤝 Contributing

Contributions are welcome! Please follow these steps:

1. **Fork the repository**
2. **Create a feature branch**
   ```bash
   git checkout -b feature/amazing-feature
   ```
3. **Commit your changes**
   ```bash
   git commit -m 'Add some amazing feature'
   ```
4. **Push to the branch**
   ```bash
   git push origin feature/amazing-feature
   ```
5. **Open a Pull Request**

### Code Style

This project follows **PSR-12** coding standards. Run Laravel Pint before committing:

```bash
./vendor/bin/pint
```

---

## 📝 API Documentation

API endpoints are available under `/api` prefix (requires Sanctum token):

| Method | Endpoint | Description |
|--------|----------|-------------|
| GET | `/api/tasks` | List all tasks |
| POST | `/api/tasks` | Create a task |
| GET | `/api/tasks/{id}` | Get task details |
| PUT | `/api/tasks/{id}` | Update a task |
| DELETE | `/api/tasks/{id}` | Delete a task |

---

## 🛣️ Roadmap

- [ ] Add task categories/tags
- [ ] Implement task assignments (multi-user)
- [ ] Add due dates and reminders
- [ ] Email notifications
- [ ] Task comments and attachments
- [ ] Dashboard analytics
- [ ] Export tasks (PDF, CSV)
- [ ] Mobile app (React Native)
- [ ] Real-time updates with WebSockets
- [ ] Dark mode support

---

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

---

## 🙏 Acknowledgments

- [Laravel Framework](https://laravel.com) - The PHP framework for web artisans
- [Tailwind CSS](https://tailwindcss.com) - A utility-first CSS framework
- [Alpine.js](https://alpinejs.dev) - Lightweight JavaScript framework
- [Laravel Breeze](https://laravel.com/docs/breeze) - Minimal authentication scaffolding

---

## 📞 Contact & Support

- **Author:** Zain Ul Abiddeen
- **Email:** zain65.apply@gmail.com
- **GitHub:** [@Zaingoya65](https://github.com/Zaingoya65)

---

## 💖 Support the Project

If you find this project helpful, please consider:

- ⭐ Starring the repository
- 🐛 Reporting bugs
- 💡 Suggesting new features
- 🔀 Contributing code
- 📢 Sharing with others

---

<p align="center">Made with ❤️ using Laravel</p>
#   T a s k F l o w - p r o - l a r a v e l - 8  
 