# E-Commerce Full-Stack Application (Angular + Laravel + PostgreSQL)

A full-stack e-commerce web application built with **Angular 14** on the frontend and **Laravel 12** (PHP 8.2 + Laravel Sanctum) on the backend, backed by **PostgreSQL** and deployed across **Vercel** (frontend), **Render** (Dockerized backend), and **Supabase** (managed PostgreSQL).

---

## Architecture

```
┌──────────────────────────────┐
│   Angular 14 SPA (Vercel)    │
│   Hash Routing + HttpClient  │
└──────────────┬───────────────┘
               │ HTTPS (Bearer Token Auth + JSON API)
               ▼
┌──────────────────────────────┐
│  Laravel 12 API (Render)     │
│  Docker (php:8.2-apache)     │
│  Sanctum + CORS + TrustProxy │
└──────────────┬───────────────┘
               │ PostgreSQL (pdo_pgsql)
               ▼
┌──────────────────────────────┐
│   PostgreSQL (Supabase)      │
│   Users, Products, Cart,     │
│   Orders, Access Tokens      │
└──────────────────────────────┘
```

- **Frontend Production URL / API Target**: `https://e-commerce-using-angular.onrender.com/api`
- **Local Frontend Dev URL**: `http://localhost:4200` (pointing to `http://127.0.0.1:8000/api`)

---

## Tech Stack

### Frontend (`frontend/`)
- **Framework**: Angular 14 (`@angular/core`, `@angular/router`, `@angular/forms`, `HttpClientModule`)
- **UI & Styling**: Bootstrap 5, Bootstrap Icons, FontAwesome, custom CSS theme variables (Light/Dark mode via `ThemeService`)
- **Hosting**: Vercel (`dist/webpro`)

### Backend (`ecommerce-backend/`)
- **Framework**: Laravel 12 (PHP 8.2)
- **Authentication**: Laravel Sanctum 4 (Bearer token authentication)
- **Database**: PostgreSQL (`pdo_pgsql`) via Supabase in production or local PostgreSQL/SQLite in development
- **Container Runtime**: Docker (`php:8.2-apache` with `mod_rewrite`, `AllowOverride All`, `variables_order = "EGPCS"`)
- **Hosting**: Render

---

## Repository Structure

```text
Ecommerce_Angular/
├── vercel.json                        # Root Vercel config (builds frontend/dist/webpro)
├── README.md                          # Project documentation
├── frontend/                          # Angular 14 frontend application
│   ├── vercel.json                    # Vercel config when Root Directory is set to frontend
│   ├── angular.json                   # Angular CLI build configuration (outputs to dist/webpro)
│   ├── package.json
│   └── src/
│       ├── environments/
│       │   ├── environment.ts         # Local dev config (http://127.0.0.1:8000/api)
│       │   └── environment.prod.ts    # Production config (Render API URL)
│       └── app/
│           ├── app-routing.module.ts  # Client-side routes (useHash: true)
│           ├── api.service.ts         # Central HTTP client + Bearer token management
│           ├── cart.service.ts        # Cart state & backend synchronization
│           ├── theme.service.ts       # Light/Dark theme switcher
│           ├── header/                # Top navigation bar & cart badge
│           ├── sidebar/               # Side navigation (Products, Services, Gallery, Theme)
│           ├── home/                  # Landing page
│           ├── login/                 # Login & Registration view
│           ├── dashboard/             # User dashboard & order history
│           ├── contact/               # Product categories overview
│           ├── child1/                # Laptops listing
│           ├── child2/                # Mobiles listing
│           ├── television/            # Televisions listing
│           ├── product-detail/        # Individual product details page
│           ├── checkout/              # Cart review & order placement
│           ├── branch/                # Image gallery
│           ├── service/               # Services page
│           ├── about/                 # About page
│           ├── course/                # Careers page
│           └── contactus/             # Contact Us page
└── ecommerce-backend/                 # Laravel 12 API backend
    ├── Dockerfile                     # Production Apache + PHP 8.2 container for Render
    ├── .dockerignore                  # Excludes .env, caches, tests, and local artifacts
    ├── .env.example                   # Environment template
    ├── composer.json
    ├── bootstrap/
    │   └── app.php                    # Routing, TrustProxies (*), middleware config
    ├── config/
    │   ├── cors.php                   # CORS settings for Vercel / cross-origin API access
    │   └── database.php               # pgsql/mysql/sqlite config (supports DB_URL & DATABASE_URL)
    ├── database/
    │   ├── migrations/                # Users, Products, Orders, CartItems, Tokens, Notifications
    │   └── seeders/
    │       └── ProductSeeder.php      # Idempotent seeder (24 products: 8 laptops, 8 mobiles, 8 TVs)
    ├── routes/
    │   ├── api.php                    # REST API routes
    │   └── web.php                    # Root welcome route & /up health check
    └── app/
        ├── Http/Controllers/
        │   ├── AuthController.php
        │   ├── ProductController.php
        │   ├── CartController.php
        │   └── OrderController.php
        └── Models/
            ├── User.php
            ├── Product.php
            ├── Orders.php
            ├── CartItem.php
            └── Notification.php
```

---

## Features

- **User Authentication**: Register, login, and logout using Laravel Sanctum Bearer tokens (`auth_token` stored in `localStorage`).
- **Product Catalog**: Browse products by category (**Laptops**, **Mobiles**, **Televisions**) or inspect individual product details (`/product/:id`).
- **Persistent Shopping Cart**: Add items, adjust quantities, remove items, clear cart, and sync cart items with the backend per authenticated user.
- **Order Placement & History**: Place orders from checkout and view past orders in the user dashboard.
- **Responsive UI & Theme Toggle**: Light/Dark theme switching across header and sidebar navigation.

---

## API Endpoints

Base path: `/api` (health endpoint at `/up`)

### Public Routes
| Method | Endpoint | Controller | Description |
| :--- | :--- | :--- | :--- |
| `GET` | `/up` | Framework | Health check endpoint |
| `POST` | `/api/register` | `AuthController@register` | Register user & return Bearer token |
| `POST` | `/api/login` | `AuthController@login` | Authenticate user & return Bearer token |
| `GET` | `/api/products` | `ProductController@index` | List all products |
| `GET` | `/api/products/{id}` | `ProductController@show` | Get single product details |
| `GET` | `/api/laptops` | `ProductController@laptops` | List laptop products |
| `GET` | `/api/mobiles` | `ProductController@mobiles` | List mobile products |
| `GET` | `/api/televisions` | `ProductController@televisions` | List television products |

### Protected Routes (`auth:sanctum` — requires `Authorization: Bearer <token>`)
| Method | Endpoint | Controller | Description |
| :--- | :--- | :--- | :--- |
| `GET` | `/api/user` | Closure | Get authenticated user profile |
| `POST` | `/api/logout` | `AuthController@logout` | Revoke current access token |
| `GET` | `/api/user/orders` | `OrderController@index` | List authenticated user's orders |
| `POST` | `/api/orders` | `OrderController@store` | Create a new order |
| `GET` | `/api/user/cart` | `CartController@index` | Get authenticated user's cart items |
| `POST` | `/api/user/cart` | `CartController@store` | Add item to cart |
| `POST` | `/api/user/cart/sync` | `CartController@sync` | Sync local cart items to database |
| `PUT` | `/api/user/cart/{id}` | `CartController@updateQuantity` | Update cart item quantity (`diff`) |
| `DELETE` | `/api/user/cart/{id}` | `CartController@destroy` | Remove a cart item |
| `DELETE` | `/api/user/cart/clear` | `CartController@clear` | Clear all items from cart |

---

## Database Schema

Migrations in `ecommerce-backend/database/migrations/`:
- `users`, `password_reset_tokens`, `sessions`
- `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`
- `personal_access_tokens` (Laravel Sanctum)
- `products` (`name`, `brand`, `short_des`, `price`, `actual_price`, `discount`, `image`, `category` enum: `laptop` | `mobile` | `television`)
- `orders` (`customer_name`, `customer_email`, `product_id`, `user_id`, `quantity`, `total_price`, `status`)
- `cart_items` (`user_id`, `product_id`, `name`, `price`, `quantity`, `image`)
- `notifications` (`title`, `message`, `type`, `is_active`)

`ProductSeeder` populates **24 sample products** (8 laptops, 8 mobiles, 8 televisions) and automatically skips seeding if the `products` table already has records.

---

## Local Development Setup

### Prerequisites
- **PHP** >= 8.2 (with `pdo_pgsql` or `pdo_sqlite` / `pdo_mysql`)
- **Composer**
- **Node.js** >= 18 & **npm**
- **PostgreSQL** (or SQLite/MySQL)

### 1. Backend Setup (`ecommerce-backend/`)

```bash
cd ecommerce-backend
composer install
cp .env.example .env
php artisan key:generate
```

Configure database credentials in `ecommerce-backend/.env` (example for local PostgreSQL):

```env
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=Ecommerce_Angular
DB_USERNAME=postgres
DB_PASSWORD=your_password
```

Run migrations, seed products, and start the API server:

```bash
php artisan migrate
php artisan db:seed --class=ProductSeeder
php artisan serve --host=127.0.0.1 --port=8000
```

### 2. Frontend Setup (`frontend/`)

```bash
cd frontend
npm install
npm start
```

Open `http://localhost:4200/` in your browser. `environment.ts` points API calls to `http://127.0.0.1:8000/api`.

To test the production bundle locally with `http-server`:

```bash
cd frontend
npm run build
npx http-server dist/webpro -p 8081 -c-1
```

> Hash-based routing (`useHash: true` in `app-routing.module.ts`) ensures routes like `/#/branch` work seamlessly on static file servers as well as on page refresh.

---

## Production Deployment

### 1. Database (Supabase PostgreSQL)
1. Create a Supabase project and obtain the connection pooler details.
2. Note on PgBouncer port:
   - Session Pooler uses port `5432`.
   - Transaction Pooler uses port `6543` (if you encounter prepared-statement errors in transaction mode, use port `5432` or enable `PDO::ATTR_EMULATE_PREPARES => true` in `config/database.php`).

### 2. Backend (Render Docker Web Service)
- **Root Directory**: `ecommerce-backend`
- **Runtime**: Docker (`ecommerce-backend/Dockerfile`)
- **Environment Variables** in Render Dashboard:
  ```env
  APP_ENV=production
  APP_DEBUG=false
  APP_KEY=base64:YOUR_GENERATED_KEY
  APP_URL=https://e-commerce-using-angular.onrender.com
  LOG_CHANNEL=stderr

  DB_CONNECTION=pgsql
  DB_HOST=<your-supabase-pooler-host>
  DB_PORT=6543
  DB_DATABASE=postgres
  DB_USERNAME=<your-supabase-user>
  DB_PASSWORD=<your-supabase-password>
  DB_SSLMODE=require
  ```
- **Important**:
  - Do **not** upload a local `.env` as a Render Secret File—`ecommerce-backend/Dockerfile` uses `php:8.2-apache` with `variables_order = "EGPCS"` and `.dockerignore` specifically so Render's runtime environment variables are always respected (avoiding `php artisan serve`'s env-filtering behavior).
  - On container startup, `Dockerfile` clears caches, runs `php artisan migrate --force`, runs `php artisan db:seed --class=ProductSeeder --force`, binds Apache to `$PORT`, and starts `apache2-foreground`.

### 3. Frontend (Vercel)
- Import the repository in Vercel.
- Both `vercel.json` (at repo root) and `frontend/vercel.json` are configured to build `frontend` and serve `dist/webpro` with SPA rewrites.
- `frontend/src/environments/environment.prod.ts` automatically replaces `environment.ts` during `ng build` and sets `apiUrl` to `https://e-commerce-using-angular.onrender.com/api`.

---

## Security & Pre-Production Checklist

- Remove the temporary `/api/env-test` diagnostic route from `ecommerce-backend/routes/api.php` once deployment verification is complete.
- Never commit `.env` files or database passwords to version control (`.gitignore` and `.dockerignore` exclude `.env`).
- Restrict `allowed_origins` in `ecommerce-backend/config/cors.php` to your exact Vercel domain(s) once your production frontend URL is finalized.
