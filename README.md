# Laravel SSO API

A Laravel REST API with Single Sign-On (SSO) authentication using Google and Facebook OAuth, plus traditional email/password registration and login. Built with JWT authentication for secure, stateless API access.

## Table of Contents

- [Features](#features)
- [Tech Stack](#tech-stack)
- [Requirements](#requirements)
- [Installation](#installation)
  - [Using Docker (Recommended)](#using-docker-recommended)
  - [Manual Installation](#manual-installation)
- [Configuration](#configuration)
  - [Environment Variables](#environment-variables)
  - [Google OAuth Setup](#google-oauth-setup)
  - [Facebook OAuth Setup](#facebook-oauth-setup)
- [API Endpoints](#api-endpoints)
- [Testing the API](#testing-the-api)
- [Demo Frontend](#demo-frontend)
- [Troubleshooting](#troubleshooting)

---

## Features

- JWT-based authentication (stateless)
- Google OAuth 2.0 login
- Facebook OAuth login
- Manual registration and login (email/username + password)
- Token refresh mechanism
- User profile management
- Admin user management
- Swagger/OpenAPI documentation
- Demo frontend for testing

---

## Tech Stack

| Component | Technology |
|-----------|------------|
| Framework | Laravel 10.x |
| Authentication | JWT (php-open-source-saver/jwt-auth) |
| OAuth | Laravel Socialite |
| Database | PostgreSQL 15 |
| Documentation | L5-Swagger (OpenAPI 3.0) |
| Containerization | Docker & Docker Compose |

---

## Requirements

- PHP 8.1+ (8.2 recommended)
- Composer
- PostgreSQL 15+ (or MySQL 8+)
- Docker & Docker Compose (optional but recommended)

---

## Installation

### Using Docker (Recommended)

#### Step 1: Clone the repository

```bash
git clone <repository-url>
cd laravel-sso-api
```

#### Step 2: Copy environment file

```bash
cp .env.example .env
```

#### Step 3: Configure OAuth credentials

Edit `.env` and add your Google/Facebook OAuth credentials (see [Configuration](#configuration) section).

#### Step 4: Start Docker containers

```bash
docker-compose up -d --build
```

#### Step 5: Install dependencies

```bash
docker-compose exec app composer install
```

#### Step 6: Generate application keys

```bash
# Generate Laravel app key
docker-compose exec app php artisan key:generate

# Generate JWT secret
docker-compose exec app php artisan jwt:secret
```

#### Step 7: Run database migrations and seeders

```bash
# Run migrations
docker-compose exec app php artisan migrate

# Seed test data (creates admin and test users)
docker-compose exec app php artisan db:seed
```

#### Step 8: Generate API documentation

```bash
docker-compose exec app php artisan l5-swagger:generate
```

#### Step 9: Access the application

| Service | URL |
|---------|-----|
| API Base | http://localhost:8000 |
| API Documentation | http://localhost:8000/api/documentation |
| Demo Frontend | http://localhost:8000/demo/login |
| Database (PostgreSQL) | localhost:5433 |
| Email Testing (Mailpit) | http://localhost:8025 |

---

### Manual Installation

#### Step 1: Clone and install dependencies

```bash
git clone <repository-url>
cd laravel-sso-api
composer install
```

#### Step 2: Configure environment

```bash
cp .env.example .env
```

Edit `.env` and configure:
- Database connection (DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD)
- OAuth credentials (see Configuration section)

## Explanation 
The DB_HOST=db is set because using Docker. In Docker Compose, each service can communicate with other services using their service name as the hostname. Looking at your docker-compose.yml:
services:
  app:           # Laravel PHP application
    ...
  
  nginx:         # Web server
    ...
  
  db:            # <-- This is the service name
    image: postgres:15-alpine
    container_name: laravel-sso-db
    ...
How it works:
Scenario	DB_HOST Value	Why
Docker	db	The Laravel app container connects to the db container using Docker's internal network. Service names act as hostnames.
Local (no Docker)	127.0.0.1 or localhost	Direct connection to PostgreSQL running on your machine
Visual:
┌─────────────────────────────────────────┐
│           Docker Network                │
│                                         │
│  ┌─────────┐         ┌─────────┐       │
│  │   app   │──────▶  │   db    │       │
│  │ Laravel │  DB_HOST=db       │       │
│  └─────────┘         │PostgreSQL│       │
│                      └─────────┘       │
└─────────────────────────────────────────┘
If you want to connect to the database from outside Docker (e.g., using a database GUI tool like TablePlus or DBeaver), you'd use:
Host: localhost or 127.0.0.1
Port: 5433 (the external port mapped in docker-compose.yml)

#### Step 3: Generate keys

```bash
php artisan key:generate
php artisan jwt:secret
```

#### Step 4: Setup database

```bash
php artisan migrate
php artisan db:seed
```

#### Step 5: Generate documentation

```bash
php artisan l5-swagger:generate
```

#### Step 6: Start development server

```bash
php artisan serve
```

The API will be available at `http://localhost:8000`

---

## Configuration

### Environment Variables

Key environment variables in `.env`:

```env
# Application
APP_NAME="Laravel SSO API"
APP_URL=http://localhost:8000

# Database (PostgreSQL)
DB_CONNECTION=pgsql
DB_HOST=db                    # Use 'db' for Docker, '127.0.0.1' for local
DB_PORT=5432
DB_DATABASE=laravel_sso
DB_USERNAME=laravel
DB_PASSWORD=secret

# JWT Configuration
JWT_SECRET=                   # Auto-generated by: php artisan jwt:secret
JWT_TTL=60                    # Token lifetime in minutes (default: 60)
JWT_REFRESH_TTL=20160         # Refresh token lifetime in minutes (~14 days)

# Google OAuth
GOOGLE_CLIENT_ID=your-client-id.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=your-client-secret
GOOGLE_REDIRECT_URL="${APP_URL}/api/v1/auth/google/callback"

# Facebook OAuth
FACEBOOK_CLIENT_ID=your-app-id
FACEBOOK_CLIENT_SECRET=your-app-secret
FACEBOOK_REDIRECT_URL="${APP_URL}/api/v1/auth/facebook/callback"
```

---

### Google OAuth Setup

This is a step-by-step guide based on my experience setting up Google OAuth.

#### Step 1: Create Project in Google Cloud Console

1. Go to https://console.cloud.google.com/
2. Click on the project dropdown at the top
3. Click **New Project**
4. Enter project name (e.g., "Laravel SSO API")
5. Click **Create**
6. Wait for the project to be created, then select it

#### Step 2: Configure OAuth Consent Screen

This step is **required** before creating credentials.

1. In the left sidebar, go to **APIs & Services** → **OAuth consent screen**
2. Select **External** (unless you have Google Workspace)
3. Click **Create**
4. Fill in the form:
   - **App name**: Laravel SSO API (or your app name)
   - **User support email**: Select your email
   - **App logo**: Optional
   - **App domain**: Leave empty for localhost testing
   - **Developer contact email**: Your email
5. Click **Save and Continue**

6. On the **Scopes** page:
   - Click **Add or Remove Scopes**
   - Select these scopes:
     - `.../auth/userinfo.email` (See your primary email address)
     - `.../auth/userinfo.profile` (See your personal info)
     - `openid` (Associate you with your personal info)
   - Click **Update**
   - Click **Save and Continue**

7. On the **Test users** page:
   - Click **Add Users**
   - Add your Google email (required for testing in development)
   - Click **Save and Continue**

8. Review the summary and click **Back to Dashboard**

#### Step 3: Create OAuth 2.0 Credentials

1. In the left sidebar, go to **APIs & Services** → **Credentials**
2. Click **Create Credentials** → **OAuth client ID**
3. For **Application type**, select **Web application**
4. Enter a name: "Laravel SSO Web Client"

5. Under **Authorized JavaScript origins**, add:
   ```
   http://localhost:8000
   ```

6. Under **Authorized redirect URIs**, add:
   ```
   http://localhost:8000/api/v1/auth/google/callback
   ```

   **Important:** This MUST match exactly with `GOOGLE_REDIRECT_URL` in your `.env` file!

7. Click **Create**

8. A popup will show your credentials:
   - Copy the **Client ID** (looks like: `123456789-abcdef.apps.googleusercontent.com`)
   - Copy the **Client Secret** (looks like: `GOCSPX-xxxxx`)

#### Step 4: Update Your .env File

```env
GOOGLE_CLIENT_ID=123456789-abcdefghij.apps.googleusercontent.com
GOOGLE_CLIENT_SECRET=GOCSPX-your-secret-here
GOOGLE_REDIRECT_URL=http://localhost:8000/api/v1/auth/google/callback
```

After updating `.env`, clear the config cache:

```bash
# Docker
docker-compose exec app php artisan config:clear

# Local
php artisan config:clear
```

---

### Testing Google OAuth with OAuth Playground

The OAuth Playground is extremely useful for debugging and testing. Here's how I used it:

#### Step 1: Open OAuth Playground

Go to: https://developers.google.com/oauthplayground/

#### Step 2: Configure to Use Your Own Credentials

1. Click the **gear icon** (⚙️) in the top right corner
2. Check **"Use your own OAuth credentials"**
3. Enter:
   - **OAuth Client ID**: Your Client ID from Google Console
   - **OAuth Client Secret**: Your Client Secret
4. Click **Close**

#### Step 3: Select APIs and Authorize

1. In **Step 1** (Select & authorize APIs), find **Google OAuth2 API v2**
2. Expand it and select:
   - `https://www.googleapis.com/auth/userinfo.email`
   - `https://www.googleapis.com/auth/userinfo.profile`
3. Click **Authorize APIs**
4. Sign in with your Google account (must be a test user)
5. Click **Allow** to grant permissions

#### Step 4: Exchange Code for Tokens

1. In **Step 2**, click **Exchange authorization code for tokens**
2. You'll receive:
   - **Access token** (this is what you need!)
   - Refresh token
   - Token expiration info

#### Step 5: Test with Your Laravel API

Use the access token to test your API:

```bash
curl -X POST http://localhost:8000/api/v1/auth/google \
  -H "Content-Type: application/json" \
  -d '{
    "access_token": "ya29.a0AfH6SMBxxxxxxx..."
  }'
```

Expected response:

```json
{
  "access_token": "eyJ0eXAiOiJKV1QiLCJhbGc...",
  "token_type": "bearer",
  "expires_in": 3600,
  "user": {
    "id": 1,
    "name": "John Doe",
    "email": "john@gmail.com",
    "username": "john_doe_123",
    "avatar": "https://lh3.googleusercontent.com/...",
    "provider": "google",
    "is_admin": false
  }
}
```

#### Common Issues & Solutions (Trial & Error Experience)

| Issue | Error Message | Solution |
|-------|---------------|----------|
| Redirect URI mismatch | `Error 400: redirect_uri_mismatch` | Ensure the redirect URI in Google Console **exactly** matches your `.env` (no trailing slash, same protocol) |
| App not verified | `This app isn't verified` | Click "Advanced" → "Go to [App Name] (unsafe)" during testing, or add yourself as test user |
| Access blocked | `Access blocked: This app's request is invalid` | Check that redirect URI is correctly added in Google Console |
| Invalid token | `Invalid Google token` | Token may be expired (lasts ~1 hour). Generate a new one from OAuth Playground |
| Wrong credentials | Token works in Playground but not in app | Verify you're using the same Client ID/Secret in both places |
| Scope error | `Insufficient Permission` | Make sure you selected the correct scopes (userinfo.email and userinfo.profile) |

**Pro Tips:**

1. Access tokens from OAuth Playground expire in **~1 hour**
2. Always test with the same Google account you added as a test user
3. If something isn't working, try clearing Laravel's config cache: `php artisan config:clear`
4. Use `http://` (not `https://`) for localhost development

---

### Facebook OAuth Setup

#### Step 1: Create Facebook App

1. Go to https://developers.facebook.com/
2. Click **My Apps** → **Create App**
3. Select app type: **Consumer** or **None**
4. Enter:
   - **App name**: Laravel SSO API
   - **App contact email**: Your email
5. Click **Create App**

#### Step 2: Add Facebook Login Product

1. In your app dashboard, scroll down to **Add Products**
2. Find **Facebook Login** and click **Set Up**
3. Select **Web**
4. For **Site URL**, enter: `http://localhost:8000`
5. Click **Save** → **Continue** (skip the remaining quickstart steps)

#### Step 3: Configure OAuth Settings

1. In the left sidebar, click **Facebook Login** → **Settings**
2. Under **Valid OAuth Redirect URIs**, add:
   ```
   http://localhost:8000/api/v1/auth/facebook/callback
   ```
3. Click **Save Changes**

#### Step 4: Get App Credentials

1. In the left sidebar, click **Settings** → **Basic**
2. Copy the **App ID**
3. Click **Show** next to **App Secret** and copy it

#### Step 5: Update Your .env File

```env
FACEBOOK_CLIENT_ID=your-app-id
FACEBOOK_CLIENT_SECRET=your-app-secret
FACEBOOK_REDIRECT_URL=http://localhost:8000/api/v1/auth/facebook/callback
```

**Note:** Your Facebook app must be in **Development** mode to test. Only users with a role in the app (Admin, Developer, Tester) can log in during development.

---

## API Endpoints

Base URL: `/api/v1`

### Authentication Endpoints

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| POST | `/auth/register` | Register new user | No |
| POST | `/auth/login` | Login with email/username + password | No |
| POST | `/auth/google` | Login with Google access token | No |
| POST | `/auth/facebook` | Login with Facebook access token | No |
| GET | `/auth/google/redirect` | Redirect to Google OAuth (for web) | No |
| GET | `/auth/google/callback` | Google OAuth callback | No |
| GET | `/auth/facebook/redirect` | Redirect to Facebook OAuth (for web) | No |
| GET | `/auth/facebook/callback` | Facebook OAuth callback | No |
| POST | `/auth/token/refresh` | Refresh JWT token | Yes |
| POST | `/auth/logout` | Logout and invalidate token | Yes |

### User Endpoints

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/users/profile` | Get current user's profile | Yes |
| PUT | `/users/profile` | Update current user's profile | Yes |

### Admin Endpoints

| Method | Endpoint | Description | Auth |
|--------|----------|-------------|------|
| GET | `/admin/users` | Get all users (paginated, searchable) | Admin |
| GET | `/admin/users/{id}` | Get user by ID | Admin |
| PUT | `/admin/users/{id}` | Update user | Admin |
| DELETE | `/admin/users/{id}` | Delete user | Admin |

---

## Testing the API

### Default Test Credentials

After running `php artisan db:seed`:

| Role | Email | Username | Password |
|------|-------|----------|----------|
| Admin | admin@example.com | admin | password |
| User | test@example.com | testuser | password |

### cURL Examples

**Register a new user:**

```bash
curl -X POST http://localhost:8000/api/v1/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Doe",
    "email": "john@example.com",
    "username": "johndoe",
    "password": "password",
    "password_confirmation": "password"
  }'
```

**Login with email:**

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "login": "admin@example.com",
    "password": "password"
  }'
```

**Login with username:**

```bash
curl -X POST http://localhost:8000/api/v1/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "login": "admin",
    "password": "password"
  }'
```

**Get user profile (authenticated):**

```bash
curl -X GET http://localhost:8000/api/v1/users/profile \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

**Update profile:**

```bash
curl -X PUT http://localhost:8000/api/v1/users/profile \
  -H "Authorization: Bearer YOUR_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "John Updated",
    "username": "john_new"
  }'
```

**Refresh token:**

```bash
curl -X POST http://localhost:8000/api/v1/auth/token/refresh \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

**Logout:**

```bash
curl -X POST http://localhost:8000/api/v1/auth/logout \
  -H "Authorization: Bearer YOUR_JWT_TOKEN"
```

**Google OAuth login:**

```bash
curl -X POST http://localhost:8000/api/v1/auth/google \
  -H "Content-Type: application/json" \
  -d '{
    "access_token": "ya29.a0AfH6SMBxxxxx..."
  }'
```

**Admin: Get all users:**

```bash
curl -X GET "http://localhost:8000/api/v1/admin/users?page=1&per_page=10&search=john" \
  -H "Authorization: Bearer ADMIN_JWT_TOKEN"
```

**Admin: Get user by ID:**

```bash
curl -X GET http://localhost:8000/api/v1/admin/users/1 \
  -H "Authorization: Bearer ADMIN_JWT_TOKEN"
```

**Admin: Update user:**

```bash
curl -X PUT http://localhost:8000/api/v1/admin/users/2 \
  -H "Authorization: Bearer ADMIN_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Updated Name",
    "email": "updated@example.com",
    "username": "updated_user",
    "is_admin": false
  }'
```

**Admin: Update user password:**

```bash
curl -X PUT http://localhost:8000/api/v1/admin/users/2 \
  -H "Authorization: Bearer ADMIN_JWT_TOKEN" \
  -H "Content-Type: application/json" \
  -d '{
    "password": "newpassword"
  }'
```

**Admin: Delete user:**

```bash
curl -X DELETE http://localhost:8000/api/v1/admin/users/2 \
  -H "Authorization: Bearer ADMIN_JWT_TOKEN"
```

### Postman Collection

Import the included Postman files for easier testing:

- Collection: `postman/Laravel_SSO_API.postman_collection.json`
- Environment: `postman/Laravel_SSO_API.postman_environment.json`

---

## Demo Frontend

A demo frontend is included for testing all authentication flows visually.

| Page | URL | Description |
|------|-----|-------------|
| Login | http://localhost:8000/demo/login | Login form with Google/Facebook buttons |
| Register | http://localhost:8000/demo/register | User registration form |
| Dashboard | http://localhost:8000/demo/dashboard | User profile, token management |
| Admin Users | http://localhost:8000/demo/admin/users | Admin-only user management |

### Testing OAuth via Demo Frontend

1. Go to http://localhost:8000/demo/login
2. Click **Continue with Google** (or Facebook)
3. Complete the OAuth flow in the popup
4. You'll be redirected to the dashboard with your profile loaded

---

## Project Structure

```
laravel-sso-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/Api/V1/
│   │   │   ├── AuthController.php        # Register, login, logout, refresh
│   │   │   ├── SocialAuthController.php  # Google & Facebook OAuth
│   │   │   ├── UserController.php        # Profile management
│   │   │   └── AdminController.php       # Admin user list
│   │   ├── Middleware/
│   │   │   ├── AdminMiddleware.php       # Admin role check
│   │   │   └── Authenticate.php          # JWT authentication
│   │   └── Requests/Api/V1/
│   │       ├── RegisterRequest.php       # Registration validation
│   │       ├── LoginRequest.php          # Login validation
│   │       └── UpdateProfileRequest.php  # Profile update validation
│   └── Models/
│       └── User.php                      # User model with JWT support
├── config/
│   ├── auth.php                          # Auth guards (JWT)
│   ├── jwt.php                           # JWT settings
│   └── services.php                      # OAuth credentials
├── database/
│   ├── migrations/                       # Database schema
│   └── seeders/                          # Test data
├── docker/
│   ├── nginx/conf.d/app.conf            # Nginx config
│   └── php/local.ini                    # PHP config
├── postman/                             # Postman collection & environment
├── resources/views/demo/                # Demo frontend views
├── routes/
│   ├── api.php                          # API routes
│   └── web.php                          # Web routes (demo)
├── tests/Feature/                       # Feature tests
├── docker-compose.yml                   # Docker services
├── Dockerfile                           # PHP container
└── .env.example                         # Environment template
```

---

## Troubleshooting

### Docker Issues

**Containers won't start:**

```bash
# View logs
docker-compose logs app
docker-compose logs db

# Rebuild from scratch
docker-compose down -v
docker-compose up -d --build
```

**Database connection refused:**

```bash
# Wait for PostgreSQL to be ready (check health status)
docker-compose ps

# If db shows "healthy", run migrations
docker-compose exec app php artisan migrate
```

**Permission errors:**

```bash
docker-compose exec app chmod -R 775 storage bootstrap/cache
docker-compose exec app chown -R www-data:www-data storage bootstrap/cache
```

### OAuth Issues

**Google: "Error 400: redirect_uri_mismatch"**

- The redirect URI in Google Console must **exactly** match `GOOGLE_REDIRECT_URL` in `.env`
- Check for trailing slashes (should not have one)
- Make sure you're using `http://` not `https://` for localhost

**Google: "Access blocked: This app's request is invalid"**

- Verify the redirect URI is added to **Authorized redirect URIs** in Google Console
- Make sure you've completed the OAuth consent screen setup

**Google: "This app isn't verified"**

- During development, click **Advanced** → **Go to [App Name] (unsafe)**
- Or add yourself as a test user in OAuth consent screen settings

**Facebook: "URL Blocked"**

- Add your redirect URI to **Valid OAuth Redirect URIs** in Facebook Login settings
- Make sure your app is in **Development** mode (not Live)

**Token errors:**

- Access tokens from OAuth providers expire (Google: ~1 hour)
- Generate a new token using OAuth Playground or re-authenticate

### JWT Issues

**"Token not provided"**

- Ensure you're sending the Authorization header:
  ```
  Authorization: Bearer your-jwt-token-here
  ```

**"Token has expired"**

- Tokens expire after `JWT_TTL` minutes (default: 60)
- Use `/auth/token/refresh` to get a new token before expiration

**"Token is invalid"**

- Make sure `JWT_SECRET` in `.env` hasn't changed since the token was issued
- Try logging in again to get a fresh token

### Clear All Caches

When in doubt, clear everything:

```bash
# Docker
docker-compose exec app php artisan config:clear
docker-compose exec app php artisan cache:clear
docker-compose exec app php artisan route:clear
docker-compose exec app php artisan view:clear

# Local
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear
```

### Run Tests

```bash
# Docker
docker-compose exec app php artisan test

# Local
php artisan test
```

---

## License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
