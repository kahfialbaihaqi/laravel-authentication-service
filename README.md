# Laravel Authentication Service

A production-style authentication service built with Laravel, designed to demonstrate secure identity flows using signed URLs, token-based authentication, and custom verification logic.

The system uses stateless authentication via Laravel Sanctum and does not rely on server-side sessions.

This project implements authentication from scratch without relying on Laravel's default auth scaffolding.

This is a backend-only API service, intended to be consumed by web or mobile clients.

---

## Key Features 🔐

- User registration & login
- Secure logout using Sanctum
- Custom email verification with signed URLs
- Email change flow with re-verification
- Password reset via signed links
- Change password with old password validation
- Account deletion
- Google OAuth authentication
- API-first architecture

---

## Tech Stack

- Laravel
- Laravel Sanctum
- REST API
- OAuth 2.0 (Google)
- Laravel Signed URLs
- Throttling & Rate Limiting

---

## Authentication & Security Flow 🛡️

### Public Routes
Accessible without authentication:
- Register
- Login
- Request password reset

### Signed Routes (Public but Secure)
Accessible only via signed URLs:
- Email verification
- Password reset confirmation
- Email change confirmation

### Authenticated Routes
Requires valid access token:
- Logout
- Request email verification
- Request email change

### Authenticated & Verified Routes
Requires login and verified email:
- View profile
- Update profile
- Change password
- Delete account

---

## API Endpoints

### Public

```http
POST /api/register
POST /api/login
POST /api/password/reset
```

### Signed (Public but Secure)

```http
GET /api/password/reset
GET /api/email/verification
GET /api/email/change
```

### Authenticated

```http
POST /api/logout
POST /api/email/verification
POST /api/email/change
```

### Authenticated & Verified

```http
GET /api/profile
PATCH /api/profile
POST /api/password
DELETE /api/account
```

### OAuth

```http
GET /api/oauth/google/redirect
GET /api/oauth/google/callback
```

---

## Example Flow: Email Verification 📧

1. User registers
2. System sends signed verification link to user's email
3. User opens signed URL
4. System validates signature and user identity
5. `email_verified_at` is set manually via custom logic

---

## Example Flow: Email Change 🔄

1. User requests email change and inputs new email (authenticated)
2. System sends signed confirmation link to current (old) email
3. User opens signed URL from old email
4. System verifies signature and updates email
5. `email_verified_at` is reset and set again after confirmation

---

## Example Flow: Password Reset 🔑

1. User requests password reset
2. Signed link is sent via email
3. User opens link
4. System verifies signature and allows password update

---

## Setup

```bash
git clone https://github.com/kahfialbaihaqi/laravel-authentication-service.git
cd laravel-authentication-service
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate
php artisan storage:link
php artisan serve
