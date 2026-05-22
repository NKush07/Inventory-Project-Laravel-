# Project Setup Guide

Welcome! This guide will walk you through setting up and running this Laravel project on your local machine.

## Prerequisites

Before you begin, ensure you have the following installed on your system:

- **PHP 8.2 or higher** - [Download](https://www.php.net/downloads.php)
- **Composer** - [Download](https://getcomposer.org/download/)
- **Node.js and npm** - [Download](https://nodejs.org/)
- **Git** - [Download](https://git-scm.com/)
- **Database** - MySQL 8.0+ or SQLite

## Installation Steps

### Step 1: Clone or Download the Project

```bash
# If cloning from a repository
git clone <repository-url>
cd project_lara

# Or navigate to the project directory if already downloaded
cd project_lara
```

### Step 2: Install PHP Dependencies

Run Composer to install all required PHP packages:

```bash
composer install
```

### Step 3: Install Node Dependencies

Install JavaScript dependencies for frontend assets:

```bash
npm install
```

### Step 4: Environment Configuration

Create a `.env` file from the example file:

```bash
cp .env.example .env
```

Then generate the application key:

```bash
php artisan key:generate
```

### Step 5: Configure Database

Edit the `.env` file and set your database connection details:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

Or use SQLite (easier for local development):

```env
DB_CONNECTION=sqlite
DB_DATABASE=/full/path/to/database.sqlite
```

### Step 6: Run Database Migrations

Create the database tables:

```bash
php artisan migrate
```

### Step 7: Build Frontend Assets

Compile CSS and JavaScript:

```bash
npm run build
```

For development with hot reload:

```bash
npm run dev
```

## Running the Project

### Start the Development Server

In one terminal, start the Laravel development server:

```bash
php artisan serve
```

The application will be available at `http://localhost:8000`

### Start the Frontend Development Server (Optional)

If you're making frontend changes, run in another terminal:

```bash
npm run dev
```

## Running Tests

Execute the test suite:

```bash
php artisan test
```

## Troubleshooting

- **Permission Issues**: Ensure `storage` and `bootstrap/cache` directories are writable
- **Database Error**: Verify your database credentials in `.env`
- **Missing Dependencies**: Run `composer install` and `npm install` again
- **Port Already in Use**: Change the port with `php artisan serve --port=8001`

## Additional Commands

```bash
# Clear application cache
php artisan cache:clear

# Clear configuration cache
php artisan config:clear

# Run database seeders
php artisan db:seed

# Create a new migration
php artisan make:migration migration_name

# Create a new model
php artisan make:model ModelName
```

For more information, visit the [Laravel Documentation](https://laravel.com/docs).
