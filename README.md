# Laravel Trial Test Application

This is a complete Laravel web application built for the Japan Company interview test. It includes all 11 levels of functionality as required.

## Features

- **User Registration & Login** - Regular users can register and login
- **Admin Login** - Separate admin login for management tasks
- **Data Management** - Create, read, update, and delete data records
- **Inquiry Form** - Users can send inquiries that are emailed to admin
- **User Management** - Admins can manage regular users
- **CSV Export** - Export data records to CSV format
- **Google Login** - Both regular and admin users can login with Google
- **Scheduled Emails** - Automatic emails sent every 5 minutes

## Installation

1. Clone the repository
2. Install dependencies: `composer install`
3. Setup environment: `cp .env.example .env`
4. Generate app key: `php artisan key:generate`
5. Run database migrations: `php artisan migrate`
6. Run database seeders: `php artisan db:seed`
7. Start the application: `php artisan serve`

## Docker Setup

This project uses Laravel Sail for Docker containers:

1. Install Docker and Docker Compose
2. Run: `./vendor/bin/sail up -d`
3. Access the application at: http://localhost

## Login Credentials

- **Regular User:**
  - Email: `test@mail.test`
  - Password: `Password1234`

- **Admin User:**
  - Email: `admin@mail.test`
  - Password: `Password1234`

## Required Environment Variables

Set these in your `.env` file for social login:

```
GOOGLE_CLIENT_ID=your_google_client_id
GOOGLE_CLIENT_SECRET=your_google_client_secret
GOOGLE_REDIRECT=http://localhost:8000/auth/google/callback
```

## Usage

1. **Login** - Use either regular or admin credentials
2. **Data List** - View all data records on the dashboard
3. **Register Data** - Add new data records with title, category, and content
4. **Edit Data** - Modify existing data records
5. **Inquiry** - Send inquiries via the inquiry form
6. **User Management** - Only accessible to admin users

## Email Configuration

The application uses Mailpit for email testing. Check emails at: http://localhost:8025

## Languages

- The entire application interface is in Japanese
- Error messages are in Japanese

## Scheduled Tasks

The application sends scheduled emails every 5 minutes when in production mode (APP_DEBUG=false).

## Technical Stack

- Laravel 12
- PHP 8.4
- MySQL
- Docker
- Laravel Sail
- Laravel Socialite (for Google login)