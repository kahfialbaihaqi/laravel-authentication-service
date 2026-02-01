# Laravel Authentication Service

Production-style authentication service built with Laravel, focusing on secure user identity and API-first architecture.

## Features

- User registration & login
- Custom email verification using signed URLs
- Email change with re-verification flow
- Password reset via signed links
- Change password with old password validation
- Google OAuth login
- Token-based authentication (Sanctum)

## Tech Stack

- Laravel
- Laravel Sanctum
- REST API
- OAuth 2.0 (Google)

## Authentication Flow

### Register & Verify
1. User registers
2. System sends signed verification link
3. User clicks link
4. `verified_at` is set manually via custom logic

### Email Change
1. User requests email change
2. Signed verification link sent to new email
3. New email verified → old email replaced

### Reset Password
1. User requests reset
2. Signed link sent via email
3. User sets new password

## API Endpoints (Main)

Auth:
- POST `/api/register`
- POST `/api/login`
- POST `/api/google`

Email:
- GET `/api/email/verify/{id}/{hash}`
- POST `/api/email/change`

Password:
- POST `/api/password/forgot`
- POST `/api/password/reset`
- PUT `/api/password/change`

User:
- GET `/api/profile`
- PUT `/api/profile`

## Setup

```bash
git clone https://github.com/USERNAME/laravel-authentication-service.git
cd laravel-authentication-service
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan serve
