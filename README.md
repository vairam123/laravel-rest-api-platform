# Laravel REST API Platform

A secure and extensible REST API application built with **Laravel 12**, **PHP 8.2+**, and **Laravel Sanctum**.

This project demonstrates REST API development practices, token-based authentication, password management, request validation, and automated testing.

## Features

### Authentication
- User registration
- User login
- Token-based authentication using Laravel Sanctum
- Logout (revoke current API token)
- Logout from all devices (revoke all API tokens)
- Authenticated user details

### Password Management
- Change password with current password verification
- Password confirmation and strength validation
- Revoke existing API tokens after password change
- Forgot password functionality
- Password reset notification

### User Profile
- Retrieve authenticated user profile
- Update user profile

### Security
- Laravel Sanctum authentication middleware
- Request validation
- Protected API routes
- Password hashing
- API token revocation

### Automated Testing
- PHPUnit feature tests
- Authentication testing
- Password management testing
- Validation testing
- API token revocation testing

## Technology Stack

| Technology | Version |
|---|---|
| PHP | 8.2+ |
| Laravel | 12.x |
| Laravel Sanctum | 4.x |
| MySQL | 8.x recommended |
| PHPUnit | 11.x |
| Composer | Dependency management |

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/vairam123/laravel-rest-api-platform.git
```

```bash
cd laravel-rest-api-platform
```

### 2. Install dependencies

```bash
composer install
```

### 3. Configure environment

```bash
copy .env.example .env
```

Generate application key:

```bash
php artisan key:generate
```

### 4. Configure database

Update the following settings in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_api_platform
DB_USERNAME=root
DB_PASSWORD=
```

Create the database before running migrations.

### 5. Run migrations

```bash
php artisan migrate
```

### 6. Start the development server

```bash
php artisan serve
```

API base URL:

```text
http://127.0.0.1:8000/api
```

## API Endpoints

All endpoints use the `/api` prefix.

### Authentication

| Method | Endpoint | Authentication |
|---|---|---|
| POST | `/api/register` | Public |
| POST | `/api/login` | Public |
| POST | `/api/logout` | Required |
| POST | `/api/logout-all` | Required |
| GET | `/api/user` | Required |

### Password Management

| Method | Endpoint | Authentication |
|---|---|---|
| POST | `/api/change-password` | Required |
| POST | `/api/forgot-password` | Public |

### User Profile

| Method | Endpoint | Authentication |
|---|---|---|
| GET | `/api/profile` | Required |
| PUT | `/api/profile` | Required |

## Authentication

The application uses Laravel Sanctum personal access tokens.

After successful login, the API returns an authentication token.

Include the token in subsequent protected API requests:

```http
Authorization: Bearer YOUR_API_TOKEN
Accept: application/json
```

## Change Password Example

**Endpoint**

```http
POST /api/change-password
```

**Request body**

```json
{
    "current_password": "OldPassword123",
    "password": "NewPassword123",
    "password_confirmation": "NewPassword123"
}
```

**Successful response**

```json
{
    "message": "Password changed successfully. Please log in again."
}
```

Existing API tokens are revoked after a successful password change.

## Running Automated Tests

Run the complete test suite:

```bash
php artisan test
```

Run password-related tests:

```bash
php artisan test --filter=PasswordTest
```

### Current Test Results

- **27 tests passed**
- **79 assertions passed**

The test suite covers authentication, password management, validation, notifications, and token revocation.

## Project Structure

```text
app/
 ├── Http/
 │   └── Controllers/
 │       └── Api/
 └── Models/

database/
 ├── factories/
 ├── migrations/
 └── seeders/

routes/
 └── api.php

tests/
 ├── Feature/
 └── Unit/
```

## Future Enhancements

- Email verification
- Role-based access control
- API rate limiting improvements
- API documentation using Swagger/OpenAPI
- Additional integration and security tests
- CI/CD pipeline using GitHub Actions

## Author

**Vairam Prakash**

Laravel | PHP | REST API Development

## Repository

[GitHub - Laravel REST API Platform](https://github.com/vairam123/laravel-rest-api-platform)