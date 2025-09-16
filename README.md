# 📦 Laravel Sanctum API – Categories & Items

This is a Laravel-based REST API that uses Sanctum for authentication. It provides endpoints to register, log in, and access categories and items with filters, sorting, and pagination.

## ✅ Features

- User registration and login with API tokens using Laravel Sanctum.
- Secure API authentication with `auth:sanctum`.
- Categories and items management.
- Filter items by name, price range, and search queries.
- Sorting options by price and name.
- Pagination with metadata.
- Proper validation and error handling for API requests.
- JSON responses for authentication and 404 errors.

## 🚀 Setup Instructions

### Requirements

- PHP >= 8.x  
- Composer  
- MySQL / PostgreSQL / SQLite  
- Laravel 10+  
- Laravel Sanctum installed  

### Installation Steps

1. **Clone the repository:**
    ```bash
    git clone https://github.com/pankaj701/laravel_practical.git
    cd your-repo
    ```

2. **Install dependencies:**
    ```bash
    composer install
    ```

3. **Configure environment file:**
    ```bash
    cp .env.example .env
    php artisan key:generate
    ```
    Update the `.env` file with your database credentials and other settings.

4. **Run migrations and seeders:**
    ```bash
    php artisan migrate --seed
    ```

5. **Start the development server:**
    ```bash
    php artisan serve
    ```

Your API is now ready to use at `http://localhost:8000`.

## 🔑 Authentication Endpoints

All requests should include the header:
```
Accept: application/json
```

### ✅ 1. Register

- **POST** `/api/auth/register`

#### Request:
```json
{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123",
  "password_confirmation": "password123"
}
```

#### Response:
```json
{
  "message": "Registration successful",
  "token": "5|GVn8JcEayRn46v7dGs7tcAaRGWenjB8gnG4biH8p",
  "user": {
    "id": 2,
    "name": "John Doe",
    "email": "john@example.com",
    "created_at": "2025-09-16T18:59:14.000000Z",
    "updated_at": "2025-09-16T18:59:14.000000Z"
  }
}
```

### ✅ 2. Login

- **POST** `/api/auth/login`

#### Request:
```json
{
  "email": "john@example.com",
  "password": "password123"
}
```

#### Response:
```json
{
  "message": "Login successful",
  "token": "4|3soK748RebcYE9uMolBIgxD8El3oq1QQ2d0lK7Th"
}
```

## 📂 API Endpoints (Authenticated)

For all API requests below, you must include the header:

```
Authorization: Bearer {token}
```

### ✅ 3. Get All Categories

- **GET** `/api/categories`

#### Response:
```json
{
  "data": [
    {
      "id": 1,
      "name": "Electronics",
      "slug": "electronics",
      "status": 1,
      "created_at": "2025-09-16T07:07:02.000000Z",
      "updated_at": "2025-09-16T07:07:02.000000Z"
    }
  ]
}
```

### ✅ 4. Get Items for a Category

- **GET** `/api/categories/{category:slug}/items`

#### Query Parameters:

| Parameter | Type    | Description |
|----------|--------|-------------|
| `page`   | integer | Optional, default = 1 |
| `per_page` | integer | Optional, default = 10, max = 50 |
| `q`     | string  | Optional, search in item name |
| `min_price` | numeric | Optional |
| `max_price` | numeric | Optional |
| `sort`  | string  | Optional, values = `price_asc`, `price_desc`, `name_asc`, `name_desc` |

#### Example Request:
```
GET /api/categories/electronics/items?per_page=5&q=phone&min_price=100&sort=price_desc
```

#### Example Response:
```json
{
  "data": [
    {
      "id": 1,
      "category_id": 1,
      "name": "Smartphone",
      "price": "701.00",
      "description": "Detailed description for Smartphone",
      "status": 1,
      "created_at": "2025-09-16T07:07:02.000000Z",
      "updated_at": "2025-09-16T07:07:02.000000Z"
    }
  ],
  "meta": {
    "current_page": 1,
    "per_page": 10,
    "total": 10,
    "last_page": 1
  }
}
```

## ⚙ Error Handling

| Status Code | Condition                          | Response Example |
|-------------|------------------------------------|-----------------|
| 401         | Unauthorized / missing or invalid token | `{ "message": "Unauthorized" }` |
| 404         | Category not found                 | `{ "message": "Category not found" }` |
| 422         | Validation errors                  | `{ "errors": { "email": ["The email field is required."] } }` |
| 400         | Invalid query combination         | `{ "message": "min_price cannot be greater than max_price" }` |

## ✅ Authentication Flow

1. Register → get token  
2. Login → get token  
3. Use token in `Authorization: Bearer {token}` header  
4. Access protected endpoints  
5. Without token → JSON 401 Unauthorized response  

## 📂 Project Structure Highlights

- `app/Http/Controllers/AuthController.php` → Handles registration and login  
- `app/Http/Controllers/CategoryController.php` → List categories  
- `app/Http/Controllers/ItemController.php` → List items with filters  
- `app/Exceptions/Handler.php` → Handles unauthenticated and 404 errors with JSON responses  
- `config/auth.php` → Sanctum-based authentication configuration  
