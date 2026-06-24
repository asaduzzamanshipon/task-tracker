# TaskFlow — Task Tracker
**CSE 471 · Web and Internet Programming · Group Project**
Southeast University, Department of Computer Science & Engineering

---

## Live Demo & Repository
| | Link |
|---|---|
| 🌐 Live Website | _https://your-app.onrender.com_ |
| 📁 GitHub Repo | _https://github.com/your-group/task-tracker_ |

---

## Tech Stack
| Layer | Technology |
|---|---|
| Backend | Laravel 10 (PHP 8.1+) |
| Frontend | Blade + Vanilla CSS + JS |
| Database | MySQL 8 |
| Auth | Laravel Session Auth + bcrypt |
| Hosting | Render / InfinityFree |

---

## Features
- ✅ **User Registration & Login** with bcrypt password hashing
- ✅ **CRUD Operations** — Create, Read, Update, Delete tasks
- ✅ **Task Attributes** — Title, Description, Priority (Low/Medium/High), Status (Pending/In Progress/Completed), Due Date, Category
- ✅ **Search** — Live full-text search across title, description, category
- ✅ **Filters** — Filter by Status, Priority, Category, with sorting
- ✅ **Dashboard** — Stats overview, recent tasks, upcoming deadlines, high-priority tasks
- ✅ **Overdue Detection** — Automatic highlighting of overdue tasks
- ✅ **Quick Toggle** — One-click complete/undo without opening edit form
- ✅ **Pagination** — 10 tasks per page with query-string persistence
- ✅ **Security** — CSRF tokens, SQL injection prevention (Eloquent ORM), Policy-based authorisation

---

## Prerequisites
- PHP >= 8.1 (`php -v`)
- Composer (`composer -V`)
- MySQL 8
- Node.js (optional, only if compiling assets)

---

## Local Setup

### 1. Clone the repository
```bash
git clone https://github.com/your-group/task-tracker.git
cd task-tracker
```

### 2. Install PHP dependencies
```bash
composer install
```

### 3. Configure environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env` with your database credentials:
```
DB_DATABASE=task_tracker
DB_USERNAME=root
DB_PASSWORD=your_password
```

### 4. Create the database
```sql
CREATE DATABASE task_tracker CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 5. Run migrations & seed demo data
```bash
php artisan migrate --seed
```

Demo account seeded:
- **Email:** `demo@example.com`
- **Password:** `password`

### 6. Start the dev server
```bash
php artisan serve
```

Visit **http://localhost:8000**

---

## Running Tests
```bash
php artisan test
# or
./vendor/bin/phpunit
```

15 test cases covering authentication, CRUD, search, filters, authorisation, and edge cases.

---

## Deployment (Render)

1. Push code to GitHub.
2. Create a new **Web Service** on [render.com](https://render.com).
3. Set **Build Command:** `composer install --no-dev && php artisan migrate --seed`
4. Set **Start Command:** `php artisan serve --host=0.0.0.0 --port=$PORT`
5. Add environment variables from `.env.example`.
6. Add a **PostgreSQL** or **MySQL** database add-on and update `DB_*` vars.

---

## Project Structure
```
app/
  Http/Controllers/
    AuthController.php        # Register, Login, Logout
    DashboardController.php   # Dashboard stats
    TaskController.php        # Full CRUD + search
  Models/
    User.php                  # User model
    Task.php                  # Task model with scopes
  Policies/
    TaskPolicy.php            # Ownership-based authorisation
database/
  migrations/                 # DB schema
  seeders/DatabaseSeeder.php  # Demo data
resources/views/
  layouts/app.blade.php       # Master layout
  welcome.blade.php           # Landing page
  dashboard.blade.php         # Dashboard
  auth/{login,register}       # Auth pages
  tasks/{index,create,edit,show} # Task CRUD pages
  partials/                   # Reusable components
public/
  css/app.css                 # All styles
  js/app.js                   # Minimal JS
routes/web.php                # All routes
tests/Feature/TaskTrackerTest.php  # 15 test cases
```

---

## Task Division

| Member | Role | Responsibilities |
|---|---|---|
| Member 1 | Frontend Lead | Layout, CSS, Blade templates, responsive design |
| Member 2 | Backend Lead | Controllers, Models, Routes, Business logic |
| Member 3 | Database | Migrations, Seeders, ER Diagram, Query optimisation |
| Member 4 | Security & Testing | Auth, Policy, CSRF, Validation, 15 test cases |
| Member 5 | Documentation | README, Report, Architecture diagram, References |

---

## Security Measures
- **Password Hashing** — `bcrypt` via Laravel's `Hash::make()`
- **CSRF Protection** — `@csrf` on every form; verified by middleware
- **SQL Injection Prevention** — Eloquent ORM with parameterised queries
- **Authorisation** — `TaskPolicy` ensures users can only CRUD their own tasks
- **Input Validation** — Server-side `Request::validate()` on all inputs
- **Session Security** — `session()->regenerate()` on login; invalidation on logout
- **XSS Prevention** — Blade's `{{ }}` escapes all output by default

---

## License
MIT — for academic use only.
# task-tracker
