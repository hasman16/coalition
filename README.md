# Coalition Task Management

A very simple Laravel web application for managing tasks by project.

## Features

- Create task (task name + auto priority + timestamps)
- Edit task
- Delete task
- Reorder tasks with drag-and-drop in browser
- Automatic priority re-indexing (`#1`, `#2`, ... top to bottom)
- Filter tasks by selected project in a dropdown
- Sample projects and tasks seeded for quick testing

## Tech Stack

- Laravel (project targets latest major in `composer.json`)
- PHP 8.3+
- MySQL
- Bootstrap 5 + SortableJS (CDN)

## Database Notes

- Tasks are saved in a table named **`coalition`**.
- Projects are saved in **`projects`**.
- Each task belongs to one project (`project_id`).

## Local Setup

### 1) Prerequisites

- PHP 8.3+
- Composer
- MySQL 8+

### 2) Install dependencies

```bash
composer install
```

### 3) Configure environment

```bash
cp .env.example .env
```

Then update DB settings in `.env` if needed:

```env
APP_NAME="Coalition Task Management"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=coalition_task_management
DB_USERNAME=root
DB_PASSWORD=
```

### 4) Create application key

```bash
php artisan key:generate
```

### 5) Run migrations + seed sample data

```bash
php artisan migrate:fresh --seed
```

### 6) Serve locally

```bash
php artisan serve
```

Open: `http://127.0.0.1:8000/tasks`

## Usage

1. Select a project from the dropdown.
2. Add a new task.
3. Edit task names inline and click **Save**.
4. Delete tasks when needed.
5. Drag the handle (`☰`) to reorder tasks. Priority updates automatically.

## Deploy (Simple Guide)

### 1) Server Requirements

- PHP 8.3+ with common Laravel extensions
- MySQL 8+
- Web server (Nginx or Apache)
- Composer

### 2) Deploy steps

```bash
git clone <your-repo-url>
cd coalition-task-management
composer install --no-dev --optimize-autoloader
cp .env.example .env
php artisan key:generate
```

Set production DB credentials and app URL in `.env`, then run:

```bash
php artisan migrate --force
php artisan db:seed --force
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

Point your web server document root to `/public`.

## Project Structure (Relevant Files)

- `app/Http/Controllers/TaskController.php` — task CRUD + reorder + filter handling
- `app/Models/Task.php` — task model mapped to `coalition` table
- `app/Models/Project.php` — project model
- `database/migrations/*create_projects_table.php` — projects schema
- `database/migrations/*create_tasks_table.php` — creates `coalition` schema
- `database/seeders/DatabaseSeeder.php` — sample projects and tasks
- `resources/views/tasks/index.blade.php` — UI page with drag/drop

---

Built for clarity, simplicity, and “Laravel way” structure.
