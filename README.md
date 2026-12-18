# Laravel REST API Platform

A secure, extensible REST API application built with **Laravel 12**, **PHP 8.2+**, **Laravel Sanctum**, and **MySQL**.

This project demonstrates professional REST API development practices, including token-based authentication, password management, role-based access control (RBAC), permission-based authorization, API security, request validation, and automated testing.

## Features

### Authentication
- User registration
- User login
- Token-based authentication using Laravel Sanctum
- Logout (revoke current API token)
- Logout from all devices (revoke all API tokens)
- Retrieve authenticated user details

### Password Management
- Change password with current password verification
- Password confirmation and strength validation
- Revoke existing API tokens after password change
- Forgot password functionality
- Password reset using reset tokens
- Password reset notifications

### User Profile
- Retrieve authenticated user profile
- Update user profile

### Role-Based Access Control (RBAC)
- Role-based access management
- Permission-based authorization
- Admin role
- Editor role
- Protected admin dashboard
- Protected editor dashboard
- Access control for user management operations
- Unauthorized access handling

### User Management
- Retrieve users
- Create users
- Update users
- Authorization-based access control

### Security
- Laravel Sanctum authentication middleware
- API request validation
- Protected API routes
- Password hashing
- API token revocation
- Rate limiting for authentication endpoints
- Rate limiting for password reset endpoints
- Role and permission checks

### API Documentation
- Swagger/OpenAPI documentation
- Interactive Swagger UI
- Documented API endpoints

### Postman Collection
- Postman collection exported in Collection v2.1 JSON format
- API request examples for testing
- Authentication and authorization testing
- RBAC endpoint testing

### Automated Testing
- PHPUnit feature tests
- Authentication testing
- Password management testing
- RBAC testing
- Authorization testing
- API validation testing
- Rate limiting testing
- Token revocation testing

## Technology Stack

| Technology | Version |
|---|---|
| PHP | 8.2+ |
| Laravel | 12.x |
| Laravel Sanctum | 4.x |
| MySQL | 8.x recommended |
| PHPUnit | 11.x |
| Composer | Dependency management |
| Swagger / OpenAPI | API documentation |
| Postman | API testing |
| Git | Version control |

## Installation

### 1. Clone the repository

```bash
git clone https://github.com/vairam123/laravel-rest-api-platform.git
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

Generate the application key:

```bash
php artisan key:generate
```

### 4. Configure database

Update the database configuration in your `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_api_platform
DB_USERNAME=root
DB_PASSWORD=
```

Create the database before running migrations.

### 5. Run migrations and seeders

```bash
php artisan migrate --seed
```

The database seeder creates the initial application data, including configured roles and permissions.

### 6. Start the development server

```bash
php artisan serve
```

API base URL:

```text
http://127.0.0.1:8000/api
```

## API Endpoints

All API endpoints use the `/api` prefix.

### Authentication

| Method | Endpoint | Access |
|---|---|---|
| POST | `/api/register` | Public |
| POST | `/api/login` | Public |
| GET | `/api/user` | Authenticated |
| POST | `/api/logout` | Authenticated |
| POST | `/api/logout-all` | Authenticated |

### Password Management

| Method | Endpoint | Access |
|---|---|---|
| POST | `/api/change-password` | Authenticated |
| POST | `/api/forgot-password` | Public |
| POST | `/api/reset-password` | Public |

### User Profile

| Method | Endpoint | Access |
|---|---|---|
| GET | `/api/profile` | Authenticated |
| PUT | `/api/profile` | Authenticated |

### Role-Based Access Control

| Method | Endpoint | Access |
|---|---|---|
| GET | `/api/admin/dashboard` | Admin |
| GET | `/api/editor/dashboard` | Editor |

### User Management

| Method | Endpoint | Access |
|---|---|---|
| GET | `/api/users` | Authenticated / authorized |
| POST | `/api/users` | Authenticated / authorized |
| PUT | `/api/users/{id}` | Authenticated / authorized |

Actual access is determined by the application's role and permission middleware.

## Authentication

The application uses Laravel Sanctum personal access tokens.

After successful login, the API returns an authentication token.

Include the token in subsequent protected API requests:

```http
Authorization: Bearer YOUR_API_TOKEN
Accept: application/json
```

## Role-Based Access Control

The application implements role-based and permission-based authorization.

Users are assigned roles, and access to protected resources is controlled through authorization checks.

The implemented roles include:

- **Admin:** Access to administrator functionality.
- **Editor:** Access to editor functionality.

Protected dashboard endpoints demonstrate role-based access control.

Unauthorized requests receive an appropriate HTTP authorization response.

## API Documentation

Swagger/OpenAPI documentation is available through the interactive Swagger UI.

Local URL:

```text
http://127.0.0.1:8000/api/documentation
```

Generate or refresh API documentation:

```bash
php artisan l5-swagger:generate
```

## Postman Collection

The project includes an exported Postman collection in **Collection v2.1 JSON format**.

The collection can be imported into Postman to test:

- User registration and login
- Sanctum token authentication
- Password management
- User profile operations
- Admin and Editor dashboard access
- User management
- Role-based authorization

Import the exported `.postman_collection.json` file from the project repository into Postman.

[Download Postman Collection](./Laravel%20REST%20API%20Platform.postman_collection.json)

## Rate Limiting

The application uses Laravel's request throttling middleware to protect sensitive API endpoints.

Rate limiting is configured for authentication and password-related operations to reduce abuse and unauthorized access attempts.

## Running Automated Tests

Run the complete test suite:

```bash
php artisan test
```

Run individual test classes when required:

```bash
php artisan test --filter=AuthenticationTest
php artisan test --filter=PasswordTest
php artisan test --filter=RoleBasedAccessTest
```

The automated test suite covers authentication, password management, authorization, RBAC, validation, and rate limiting.

## Project Structure

```text
app/
├── Http/
│   └── Controllers/
│       └── Api/
├── Models/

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
- CI/CD integration using GitHub Actions
- Additional integration and security tests

## Author

**Vairam Prakash**

Laravel | PHP | REST API Development | API Security | RBAC

## Repository

[GitHub - Laravel REST API Platform](https://github.com/vairam123/laravel-rest-api-platform)
