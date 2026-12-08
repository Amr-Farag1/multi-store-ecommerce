# Multi-Vendor E-Commerce Platform

A web-based multi-vendor e-commerce platform built with Laravel. The project provides a centralized marketplace where multiple vendors can manage their stores and products, while customers can browse and purchase products.

## Overview

This project aims to provide an online marketplace that supports multiple vendors within one platform, with centralized management and customer shopping functionality.

## Tech Stack

- **Backend:** PHP, Laravel 9
- **Database:** MySQL
- **Frontend:** HTML, CSS, JavaScript, Blade
- **Build Tool:** Vite
- **Authentication & API:** Laravel Fortify, Laravel Sanctum
- **Additional Packages:** Laravel Socialite, Stripe PHP SDK, Pusher

## Requirements

Before running the project, make sure you have:

- PHP 8.0.2 or higher
- Composer
- MySQL
- Node.js and NPM

## Installation

1. Clone the repository:

   ```bash
   git clone https://github.com/Amr-Farag1/multi-vendor-ecommerce.git
   ```

2. Navigate to the project directory:

   ```bash
   cd multi-vendor-ecommerce
   ```

3. Install PHP dependencies:

   ```bash
   composer install
   ```

4. Create your environment file:

   ```bash
   cp .env.example .env
   ```

5. Generate the application key:

   ```bash
   php artisan key:generate
   ```

6. Configure your database credentials in the `.env` file.

7. Run database migrations:

   ```bash
   php artisan migrate
   ```

8. Install frontend dependencies:

   ```bash
   npm install
   ```

9. Build frontend assets:

   ```bash
   npm run build
   ```

10. Start the development server:

    ```bash
    php artisan serve
    ```

## Project Structure

```text
app/
bootstrap/
config/
database/
lang/
public/
resources/
routes/
storage/
tests/
```

## Environment Configuration

Update the following values in your `.env` file according to your local environment:

```env
APP_NAME="Multi Vendor Store"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_database_username
DB_PASSWORD=your_database_password
```

## Contributing

Contributions, suggestions, and improvements are welcome.

## License

This project is currently provided without a specified open-source license.
