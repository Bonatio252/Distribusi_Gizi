# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

This is a Laravel-based nutrition management system ("Project Gizi") for tracking school meal distribution and nutritional programs. The application manages:

- **Sekolah (Schools)**: School data and meal distribution tracking
- **Data3B**: Nutritional data for 3B programs (specific nutrition categories)
- **Distribusi**: Distribution scheduling and management 
- **PenerimaMBG**: Meal recipients and verification tracking
- **DaftarMenu**: Menu catalog management

## Development Commands

### PHP/Laravel Commands
```bash
# Install dependencies
composer install

# Run database migrations
php artisan migrate

# Seed database (if needed)
php artisan db:seed

# Serve application locally
php artisan serve

# Clear caches
php artisan config:clear
php artisan cache:clear
php artisan view:clear

# Run tests
vendor/bin/phpunit
# or
php artisan test

# Code formatting (Laravel Pint)
vendor/bin/pint

# Generate application key
php artisan key:generate
```

### Frontend Commands
```bash
# Install Node dependencies
npm install

# Development server with hot reload
npm run dev

# Production build
npm run build
```

## Architecture

### Models and Relationships
- **User**: Authentication with username-based login (not email)
- **Sekolah**: Schools with distribution tracking (`jumlah_distribusi` field)
- **Data3B**: 3B nutrition program data with `sasaran` and distribution amounts
- **Distribusi**: Distribution scheduling with `tanggal_distribusi`, `jenis_sasaran`, `jumlah_porsi_rencana`
- **PenerimaMBG**: Recipients with verification status and photo documentation
- **DaftarMenu**: Menu catalog with categories and photos

### Controllers
- **DashboardController**: Main dashboard with statistics aggregation from all models
- **LoginController**: Username-based authentication
- **SekolahController**, **Data3BController**, **DistribusiController**, etc.: Standard CRUD operations

### Key Features
- **Multi-source Statistics**: Dashboard aggregates data from Sekolah, Data3B, and Distribusi models
- **File Uploads**: Photo documentation for menus and recipients (stored in `storage/app/public/`)
- **PDF Generation**: Uses `barryvdh/laravel-dompdf` for reports
- **Legacy Route Support**: Backward compatibility routes for old menu structure

### Database Structure
- Custom migration naming with timestamps
- Photo storage in organized subdirectories
- Status tracking fields for verification workflows

### Views Structure
- Blade templates with consistent layout (`layouts/app.blade.php`)
- Resource-based views (index, create, edit, show) for each model
- Dashboard with comprehensive statistics and charts
- PDF report templates

## Important Notes

- Authentication uses `username` field instead of email
- Dashboard statistics combine data from multiple models (Sekolah + Data3B + Distribusi)
- Photo uploads are stored in `storage/app/public/` with organized subdirectories
- Legacy routes provide backward compatibility for URL structure changes
- Debug routes are available in local environment only
- API endpoints available under `/api/` prefix for AJAX/mobile integration