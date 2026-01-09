# Product Catalog API

Laravel-based product catalog with MySQL as source of truth and Redis for caching.

## Architecture

- First request: Queries MySQL database
- Result cached: Stored in Redis (1 hour TTL)
- Subsequent requests: Served from Redis cache
- On product changes: Cache automatically invalidated

## Requirements

- PHP 8.1+
- Composer
- MySQL 5.7+ or PostgreSQL 10+
- Redis 5.0+

## Installation

### 1. Install Dependencies

```bash
composer install
```

### 2. Configure Environment

Copy `.env.example` to `.env`:

```bash
cp .env.example .env
php artisan key:generate
```

Update database and Redis settings in `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=product_catalog
DB_USERNAME=root
DB_PASSWORD=your_password

REDIS_HOST=127.0.0.1
REDIS_PORT=6379
REDIS_PASSWORD=null

CACHE_DRIVER=redis
```

### 3. Create Database

```bash
mysql -u root -p -e "CREATE DATABASE product_catalog CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

### 4. Run Migrations

```bash
php artisan migrate
```

### 5. Seed Sample Data (Optional)

```bash
php artisan db:seed
```

## Running the Application

```bash
php artisan serve
```

API will be available at: `http://localhost:8000/api/products`

## API Endpoints

### Get All Products

```http
GET /api/products
```

Response:
```json
{
  "success": true,
  "data": [...],
  "message": "Products retrieved successfully"
}
```

### Get Single Product

```http
GET /api/products/{id}
```

### Create Product

```http
POST /api/products
Content-Type: application/json

{
  "name": "Product Name",
  "description": "Product description",
  "price": 99.99,
  "sku": "PROD-001",
  "stock": 100
}
```

### Update Product

```http
PUT /api/products/{id}
Content-Type: application/json

{
  "name": "Updated Name",
  "price": 89.99
}
```

### Delete Product

```http
DELETE /api/products/{id}
```

## Caching

### Cache Keys

- Single product: `product:{id}`
- Product list: `products:list`
- TTL: 3600 seconds (1 hour)

### Cache Invalidation

Cache is automatically cleared when:
- Product is created (clears product list cache)
- Product is updated (clears product cache + list cache)
- Product is deleted (clears product cache + list cache)

### Testing Cache Behavior

1. First request: Check `storage/logs/laravel.log` for "Cache miss for product X, fetching from database"
2. Second request: Served from Redis, no database query
3. Update product: Cache cleared, next request fetches from database again

### Monitor Cache

Check Redis:
```bash
redis-cli
KEYS product:*
GET product:1
```

View logs:
```bash
tail -f storage/logs/laravel.log
```

## Project Structure

```
app/
├── Http/
│   └── Controllers/
│       └── ProductController.php    # API endpoints
├── Models/
│   └── Product.php                   # Product model
└── Services/
    └── ProductService.php            # Business logic with caching

database/
├── migrations/
│   └── create_products_table.php    # Products table schema
└── seeders/
    └── ProductSeeder.php             # Sample data seeder

routes/
└── api.php                            # API routes
```

## Configuration

- Cache TTL: Configurable in `app/Services/ProductService.php` (CACHE_TTL constant)
- Database: All writes go to MySQL/PostgreSQL (source of truth)
- Cache: All reads served from Redis when available
- Logging: Cache operations logged to `storage/logs/laravel.log`

## Development

### Testing Database Connection

```bash
php artisan migrate:status
```

### Clear Cache

```bash
php artisan cache:clear
```

### View Logs

```bash
tail -f storage/logs/laravel.log
```
