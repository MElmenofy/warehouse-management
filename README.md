# Warehouse Management System API

## Requirements
- PHP 8.2+
- MySQL 5.7+
- Composer

## Installation

```bash
# Clone the repository
git clone <repository-url>
cd warehouse-management

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate key
php artisan key:generate

# Run migrations and seeders
php artisan migrate --seed

# Start the server
php artisan serve