# Laravel Auth API

Laravel Auth API is a standalone Laravel 10 API for member authentication. It was extracted from a portfolio monorepo and reorganized as an independent backend project that demonstrates Laravel API design, Sanctum token authentication, MySQL migrations, Docker/Sail setup, and feature tests.

The current scope is intentionally focused: email verification, member registration, login, authenticated user lookup, password change, password reset, and logout.

## Tech Stack

- PHP 8.1+
- Laravel 10
- Laravel Sanctum
- MySQL 8
- Laravel Sail / Docker Compose
- Mailpit
- PHPUnit

## Architecture

```text
Client
  |
  | HTTP JSON API
  v
Laravel Routes
  |
  +-- AuthController
  |     +-- verification code
  |     +-- registration
  |     +-- login/logout
  |     +-- authenticated user
  |
  +-- PasswordController
        +-- password change
        +-- password reset request
        +-- password reset

Laravel Sanctum
  |
  +-- personal_access_tokens

MySQL
  |
  +-- users
  +-- password_resets
  +-- personal_access_tokens

Mailpit
  |
  +-- verification code email
  +-- password reset token email
```

## Directory Overview

```text
app/Http/Controllers      API controllers
app/Http/Requests         Request validation
app/Mail                  Mail templates and mail classes
app/Models                Eloquent models
database/migrations       Database schema
resources/views/emails    Email views
routes/api.php            Public API routes
tests/Feature             API feature tests
```

## Main Features

- Send an email verification code
- Register a member after email verification
- Login and issue a Sanctum bearer token
- Fetch the authenticated user
- Change the authenticated user's password
- Request and complete a password reset
- Logout by revoking the current access token

## API Endpoints

All API routes are prefixed with `/api`.

| Method | Endpoint | Auth | Description |
| --- | --- | --- | --- |
| POST | `/auth/verification-code` | No | Send a verification code to an email address |
| POST | `/auth/register` | No | Register a member with the verification code |
| POST | `/auth/login` | No | Login and receive an access token |
| POST | `/auth/password/forgot` | No | Send a password reset token |
| POST | `/auth/password/reset` | No | Reset a password with a valid token |
| GET | `/auth/me` | Bearer token | Get the authenticated user |
| PUT | `/auth/password` | Bearer token | Change the authenticated user's password |
| POST | `/auth/logout` | Bearer token | Revoke the current access token |

## Response Format

Successful responses use this shape:

```json
{
  "success": true,
  "message": "Logged in.",
  "data": {}
}
```

Error responses use this shape where possible:

```json
{
  "success": false,
  "message": "Invalid credentials."
}
```

Validation errors include an `errors` object:

```json
{
  "success": false,
  "message": "Validation failed.",
  "errors": {
    "email": ["The email field is required."]
  }
}
```

## Authentication Flow

### Registration

```text
1. Client sends POST /api/auth/verification-code with an email address.
2. API creates or updates a pending user record with a verification code.
3. API sends the verification code by email.
4. Client sends POST /api/auth/register with profile fields, password, and verification_code.
5. API verifies the code, stores the profile, hashes the password, and clears verification_code.
6. API returns a Sanctum bearer token.
```

### Login

```text
1. Client sends POST /api/auth/login with email and password.
2. API validates credentials.
3. API returns a Sanctum bearer token.
4. Client sends protected requests with Authorization: Bearer <token>.
```

### Password Reset

```text
1. Client sends POST /api/auth/password/forgot with an email address.
2. API stores a hashed reset token and sends the raw token by email.
3. Client sends POST /api/auth/password/reset with email, token, and new_password.
4. API verifies the token, hashes the new password, and deletes the reset token.
```

## ER Diagram

```text
users
-----
id PK
kanji_last_name nullable
kanji_first_name nullable
hiragana_last_name nullable
hiragana_first_name nullable
roman_last_name nullable
roman_first_name nullable
email unique
password nullable
phone nullable
remember_token nullable
email_verified_at nullable
verification_code nullable
created_at
updated_at

password_resets
---------------
email PK
token
created_at nullable

personal_access_tokens
----------------------
id PK
tokenable_type
tokenable_id
name
token unique
abilities nullable
last_used_at nullable
expires_at nullable
created_at
updated_at

users 1 --- * personal_access_tokens
users 1 --- 0..1 password_resets by email
```

## Setup

Install PHP dependencies:

```bash
composer install
```

Create the environment file and application key:

```bash
cp .env.example .env
php artisan key:generate
```

## Environment Variables

The included `.env.example` is configured for Laravel Sail:

```env
APP_URL=http://localhost:8000
APP_PORT=8000
DB_HOST=mysql
DB_DATABASE=laravel_auth_api
DB_USERNAME=sail
DB_PASSWORD=password
MAIL_HOST=mailpit
MAIL_PORT=1025
```

Do not commit `.env` or real credentials.

## Run with Docker / Sail

Start the application, MySQL, phpMyAdmin, and Mailpit:

```bash
./vendor/bin/sail up -d
```

Run migrations:

```bash
./vendor/bin/sail artisan migrate
```

Useful local URLs:

- API: `http://localhost:8000`
- phpMyAdmin: `http://localhost:8080`
- Mailpit: `http://localhost:8025`

## Testing

Run the test suite with Sail:

```bash
./vendor/bin/sail test
```

If you are not using Sail, configure a local test database and run:

```bash
php artisan test
```

## Release Checklist

- `.env` is not committed
- `vendor/` and `node_modules/` are not committed
- `*:Zone.Identifier` files are not committed
- `composer install` runs successfully
- migrations run successfully
- feature tests pass

## Future Improvements

- Add token expiration and refresh-token policy
- Add rate limiting for login, verification code, and password reset endpoints
- Add expiry checks for verification codes and password reset tokens
- Add OpenAPI documentation
- Add CI for linting and tests
- Review localization strategy for API messages
- Add more negative-path tests for validation and unauthorized access

