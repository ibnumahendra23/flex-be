# Flexavi Backend API

![Laravel 12](https://img.shields.io/badge/Laravel-12-FF2D20?logo=laravel&logoColor=white)
![PHP 8.2+](https://img.shields.io/badge/PHP-8.2+-777BB4?logo=php&logoColor=white)
![REST API](https://img.shields.io/badge/API-REST-009688)
![License](https://img.shields.io/badge/License-MIT-green)

A comprehensive SaaS platform backend built with Laravel 12, providing role-based access control, subscription management, and business operations APIs.

## 📋 Table of Contents

- [Overview](#overview)
- [Features](#features)
- [Tech Stack](#tech-stack)
- [Installation](#installation)
- [Configuration](#configuration)
- [Architecture](#architecture)
- [API Endpoints](#api-endpoints)
- [Database](#database)
- [Development](#development)

## 🎯 Overview

Flexavi is a multi-tenant SaaS platform designed for business management and team collaboration. The backend API provides a robust foundation for managing companies, employees, leads, projects, invoices, and more with flexible permission controls.

### Key Characteristics

- **Multi-Tenant Architecture**: Support for multiple isolated organizations
- **Role-Based Access Control**: Four distinct user roles with customizable permissions
- **Flexible Team Management**: Companies can create custom teams with granular feature access
- **Subscription Management**: Integrated Stripe payment processing for recurring billing
- **Scalable Design**: Built with efficiency and flexibility in mind

## ✨ Features

### Core Features

- **Authentication & Authorization**
  - API-based authentication with Laravel Sanctum
  - JWT token support for mobile and SPA applications
  - Multi-factor authentication support

- **User & Role Management**
  - 4 global roles: Admin, Company, Employee, Customer
  - Fine-grained permission system per team
  - Role-based feature access control

- **Company Management**
  - Multi-company support
  - Company settings and profiles
  - Subscription package management

- **Team Management**
  - Custom team creation and configuration
  - Feature-level access control per team
  - Employee assignment to multiple teams

- **Lead Management**
  - Full CRUD operations for leads
  - Lead assignment and tracking
  - Status and priority management
  - Multi-company lead ownership

- **Project Management**
  - Project creation and management
  - Team-based project access
  - Project status tracking

- **Subscription Management**
  - Package creation and pricing
  - Monthly/yearly billing options
  - Stripe integration for payments
  - Subscription lifecycle management

- **Communication**
  - Email notifications
  - Real-time events with Laravel Reverb
  - Multi-language support (English, Dutch)

### Integrations

- **Stripe**: Payment processing and subscription management
- **Cloudinary**: Image and media management
- **AWS S3**: File storage and CDN
- **OpenAI**: AI-powered features
- **Laravel Reverb**: Real-time WebSocket communication

## 🛠 Tech Stack

### Core Framework
- **Laravel 12** - Modern PHP web framework
- **PHP 8.2+** - Server-side language

### Authentication & Authorization
- **Laravel Sanctum** - API authentication
- **Spatie Laravel Translatable** - Multi-language support

### Database & ORM
- **Eloquent ORM** - Database abstraction
- **Database Migrations** - Schema versioning

### Services & Integrations
- **Laravel Cashier** - Subscription billing with Stripe
- **Stripe API** - Payment processing
- **Cloudinary** - Media management
- **AWS S3** - Cloud storage
- **OpenAI PHP** - AI integration
- **Laravel Echo** - Real-time events
- **Reverb** - WebSocket server

### Documentation & Development
- **L5 Swagger** - API documentation (OpenAPI/Swagger)
- **Laravel Tinker** - REPL for Laravel
- **IDE Helper** - PHPStorm/IDE autocompletion

### File Generation & Processing
- **DomPDF** - PDF generation
- **Maatwebsite Excel** - Excel file handling

### Development Tools
- **Vite** - Frontend asset bundler
- **Laravel IDE Helper** - Development assistance

## 📦 Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- MySQL 8.0+ or PostgreSQL
- Node.js & npm (for asset compilation)

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd flexavi-be
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node dependencies**
   ```bash
   npm install
   ```

4. **Create environment configuration**
   ```bash
   cp .env.example .env
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Configure database** (edit `.env` file)
   ```
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=flexavi
   DB_USERNAME=root
   DB_PASSWORD=
   ```

7. **Run database migrations**
   ```bash
   php artisan migrate
   ```

8. **Seed database with initial data**
   ```bash
   php artisan db:seed
   ```

9. **Build frontend assets**
   ```bash
   npm run build
   ```

10. **Generate API documentation**
    ```bash
    php artisan vendor:publish --provider="L5Swagger\L5SwaggerServiceProvider"
    ```

## ⚙️ Configuration

### Environment Variables

Key environment variables to configure in `.env`:

```env
APP_NAME=Flexavi
APP_ENV=production
APP_DEBUG=false
APP_URL=https://api.flexavi.com

# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=flexavi

# Mail
MAIL_FROM_ADDRESS=noreply@flexavi.com
MAIL_FROM_NAME=Flexavi

# Stripe
STRIPE_PUBLIC_KEY=your_stripe_public_key
STRIPE_SECRET_KEY=your_stripe_secret_key
STRIPE_WEBHOOK_SECRET=your_webhook_secret

# Cloudinary
CLOUDINARY_URL=cloudinary://key:secret@cloud

# AWS S3
AWS_ACCESS_KEY_ID=your_key
AWS_SECRET_ACCESS_KEY=your_secret
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=your_bucket

# OpenAI
OPENAI_API_KEY=your_api_key

# Laravel Reverb (WebSocket)
REVERB_APP_ID=your_app_id
REVERB_APP_KEY=your_app_key
REVERB_APP_SECRET=your_app_secret
```

### Queue Configuration

Background jobs can be processed via:

```bash
# Run the queue worker
php artisan queue:work

# Or use the included script
bash run_queue.sh
```

## 🏗 Architecture

### Directory Structure

```
app/
├── Console/          # Artisan commands
├── Enums/           # Enumeration classes
├── Events/          # Event classes for broadcasting
├── Exceptions/      # Custom exception handlers
├── Exports/         # Excel export classes
├── Helpers/         # Utility helper functions
├── Http/
│   ├── Controllers/ # API controllers
│   ├── Middleware/  # Route and HTTP middleware
│   └── Requests/    # Form request validation
├── Mail/            # Mailable classes
├── Models/          # Eloquent models
├── Notifications/   # Notification classes
├── Policies/        # Authorization policies
├── Providers/       # Service providers
├── Repositories/    # Data access layer
├── Rules/           # Custom validation rules
├── Services/        # Business logic services
└── Traits/          # Reusable model traits

config/            # Application configuration files
database/          # Migrations and seeders
routes/            # API route definitions
storage/           # Logs, cache, and uploads
tests/             # Feature and unit tests
```

### Key Models

- **User** - System users with global roles
- **Company** - Organization accounts
- **Employee** - Team members assigned to companies
- **Team** - Custom organizational units within companies
- **Lead** - Business leads/prospects
- **Project** - Work projects
- **Package** - Subscription packages
- **Subscription** - Active subscriptions for companies

### Architecture Pattern

The API follows a layered architecture pattern:

```
HTTP Request
    ↓
Validation Request (Form Requests)
    ↓
Data Transfer Object (DTO)
    ↓
Business Logic (Services)
    ↓
Data Access Layer (Repositories)
    ↓
Database (Models & Eloquent)
    ↓
Resource (API Response)
    ↓
JSON Response
```

## 🔌 API Endpoints

The API follows RESTful conventions. Base URL: `/api/v1/`

### Authentication
- `POST /auth/register` - Register new company
- `POST /auth/login` - User login
- `POST /auth/logout` - User logout
- `GET /auth/me` - Get current user profile

### Companies
- `GET /companies` - List companies (Admin only)
- `POST /companies` - Create company (Admin only)
- `GET /companies/{id}` - Get company details
- `PUT /companies/{id}` - Update company
- `DELETE /companies/{id}` - Delete company (Admin only)

### Teams
- `GET /teams` - List teams
- `POST /teams` - Create team
- `GET /teams/{id}` - Get team details
- `PUT /teams/{id}` - Update team
- `DELETE /teams/{id}` - Delete team

### Employees
- `GET /employees` - List employees
- `POST /employees` - Invite employee
- `GET /employees/{id}` - Get employee details
- `PUT /employees/{id}` - Update employee
- `DELETE /employees/{id}` - Remove employee

### Leads
- `GET /leads` - List leads
- `POST /leads` - Create lead
- `GET /leads/{id}` - Get lead details
- `PUT /leads/{id}` - Update lead
- `DELETE /leads/{id}` - Delete lead

### Projects
- `GET /projects` - List projects
- `POST /projects` - Create project
- `GET /projects/{id}` - Get project details
- `PUT /projects/{id}` - Update project
- `DELETE /projects/{id}` - Delete project

### Subscriptions
- `GET /subscriptions` - List subscriptions
- `POST /subscriptions` - Create subscription
- `GET /subscriptions/{id}` - Get subscription details
- `POST /subscriptions/{id}/cancel` - Cancel subscription

### Packages
- `GET /packages` - List packages
- `POST /packages` - Create package (Admin only)
- `GET /packages/{id}` - Get package details
- `PUT /packages/{id}` - Update package (Admin only)
- `DELETE /packages/{id}` - Delete package (Admin only)

For complete API documentation, visit `/api/documentation` after deployment.

## 📊 Database

### Schema Overview

The database follows a normalized structure with support for multi-tenancy:

- **Users** - System authentication with global roles
- **Companies** - Organization accounts
- **Teams** - Custom team structures within companies
- **Employees** - Team member assignments
- **Customers** - Customer relationships with companies
- **Leads** - Business opportunity tracking
- **Projects** - Work management
- **Packages** - Subscription plan definitions
- **Subscriptions** - Active billing subscriptions
- **Features** - Feature definitions and package associations
- **TeamFeatures** - Team-level feature access control

Run `php artisan migrate` to create all tables and relationships.

## 🚀 Development

### Running the Development Server

```bash
# Start Vite development server (for frontend assets)
npm run dev

# In another terminal, start Laravel development server
php artisan serve
```

The API will be available at `http://localhost:8000/api`

### Running Tests

```bash
# Run all tests
php artisan test

# Run specific test file
php artisan test tests/Feature/AuthTest.php

# Run with coverage report
php artisan test --coverage
```

### Code Quality

```bash
# Generate IDE helper file
php artisan ide-helper:generate

# Generate IDE helper for models
php artisan ide-helper:models
```

### Database Management

```bash
# Create new migration
php artisan make:migration create_table_name

# Rollback all migrations
php artisan migrate:reset

# Refresh database with seeding
php artisan migrate:fresh --seed

# Rollback last batch
php artisan migrate:rollback
```

### Queue Management

```bash
# Process queue jobs
php artisan queue:work

# Retry failed jobs
php artisan queue:retry all

# Clear failed jobs
php artisan queue:flush
```

### Cache Management

```bash
# Clear all cache
php artisan cache:clear

# Clear config cache
php artisan config:clear

# Clear route cache
php artisan route:clear
```

## 📚 Documentation

- [Laravel Documentation](https://laravel.com/docs)
- [API Documentation](http://localhost:8000/api/documentation) - Available after deployment
- [Stripe Documentation](https://stripe.com/docs)
- [Cloudinary Documentation](https://cloudinary.com/documentation)

## 📄 License

This project is licensed under the MIT License - see the LICENSE file for details.

## 🤝 Contributing

Contributions are welcome! Please ensure code follows Laravel best practices and includes appropriate tests.

## 📞 Support

For issues and questions, please open an issue in the repository or contact the development team.