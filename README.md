# Accounting Backend

This is the Laravel backend API for the Accounting application.

## Prerequisites

- PHP >= 8.1
- Composer
- MySQL/MariaDB

## Installation Instructions

1. Navigate to the Backend directory:
   ```bash
   cd Backend
   ```
2. Install PHP dependencies using Composer:
   ```bash
   composer install
   ```
3. Copy the environment configuration file:
   ```bash
   cp .env.example .env
   ```
   *(If you are on Windows Command Prompt, use `copy .env.example .env`)*

4. Generate the application key:
   ```bash
   php artisan key:generate
   ```
5. Configure your database settings inside the `.env` file:
   ```text
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=your_database_name
   DB_USERNAME=your_database_user
   DB_PASSWORD=your_database_password
   ```

## Database Migration & Seeding

After configuring your `.env` file with the correct database credentials, run the following commands to create the tables and seed them with initial data (like Master COA, Categories, and Samples):

1. **Run migrations** to create tables in the database:
   ```bash
   php artisan migrate
   ```

2. **Run database seeders** to populate the initial required data:
   ```bash
   php artisan db:seed
   ```

> **Tip:** You can run both migration and seeding in a single command using:
> ```bash
> php artisan migrate --seed
> ```

## Running the Application

Start the local development server:
```bash
php artisan serve
```
The API will be available at `http://localhost:8000`.
