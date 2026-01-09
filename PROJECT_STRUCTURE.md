# Project Structure

## Directory Layout

```
.
├── app/                          # Application code
│   ├── Console/                  # Artisan commands
│   ├── Exceptions/               # Exception handlers
│   ├── Http/                     # HTTP layer
│   │   ├── Controllers/          # API controllers
│   │   ├── Middleware/           # HTTP middleware
│   │   └── Kernel.php            # HTTP kernel
│   ├── Models/                   # Eloquent models
│   ├── Providers/                # Service providers
│   └── Services/                 # Business logic services
├── bootstrap/                    # Bootstrap files
│   ├── app.php                   # Application bootstrap
│   └── cache/                    # Bootstrap cache
├── config/                       # Configuration files
│   ├── app.php                   # Application config
│   ├── cache.php                 # Cache config
│   ├── database.php              # Database config
│   └── logging.php               # Logging config
├── database/                     # Database files
│   ├── migrations/               # Database migrations
│   └── seeders/                  # Database seeders
├── public/                       # Public web root
│   └── index.php                 # Entry point
├── routes/                       # Route definitions
│   ├── api.php                   # API routes
│   ├── console.php               # Console routes
│   └── web.php                   # Web routes
├── storage/                      # Storage directory
│   ├── app/                      # Application storage
│   ├── framework/                # Framework files
│   │   ├── cache/                # Cache files
│   │   ├── sessions/             # Session files
│   │   └── views/                # Compiled views
│   └── logs/                     # Log files
├── vendor/                       # Composer dependencies
├── .env                          # Environment configuration (not in git)
├── .env.example                  # Environment template
├── .gitignore                    # Git ignore rules
├── artisan                       # Artisan CLI
├── composer.json                 # Composer dependencies
├── composer.lock                 # Composer lock file
├── README.md                     # Project documentation
├── setup.sh                      # Setup script
└── PROJECT_STRUCTURE.md          # This file
```

## Key Files

### Application Core

- `app/Models/Product.php` - Product model with Eloquent ORM
- `app/Services/ProductService.php` - Business logic with Redis caching
- `app/Http/Controllers/ProductController.php` - RESTful API endpoints

### Configuration

- `config/database.php` - Database connections (MySQL/PostgreSQL)
- `config/cache.php` - Cache configuration (Redis)
- `.env` - Environment variables (database, Redis, app settings)

### Database

- `database/migrations/2024_01_01_000001_create_products_table.php` - Products table schema
- `database/seeders/ProductSeeder.php` - Sample data seeder

### Routes

- `routes/api.php` - API endpoint definitions

## Architecture Layers

1. **Controller Layer** (`app/Http/Controllers/`)
   - Handles HTTP requests
   - Validates input
   - Returns JSON responses

2. **Service Layer** (`app/Services/`)
   - Business logic
   - Cache management
   - Database operations

3. **Model Layer** (`app/Models/`)
   - Data models
   - Database relationships
   - Model methods

4. **Database Layer**
   - MySQL/PostgreSQL (source of truth)
   - Redis (cache layer)

## Data Flow

1. Request → Controller
2. Controller → Service
3. Service checks Redis cache
4. Cache miss → Query MySQL
5. Store result in Redis
6. Return response

