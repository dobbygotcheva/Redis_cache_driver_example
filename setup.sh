#!/bin/bash

# Product Catalog Setup Script
# Helps configure MySQL database and environment

set -e

echo "Product Catalog Setup"
echo "====================="
echo ""

# Check if .env exists
if [ ! -f .env ]; then
    echo "Creating .env file from .env.example..."
    if [ -f .env.example ]; then
        cp .env.example .env
        echo "Generated application key..."
        php artisan key:generate --quiet
    else
        echo "Error: .env.example not found"
        exit 1
    fi
fi

# Check MySQL connection
echo "Checking MySQL configuration..."
DB_USER=$(grep "^DB_USERNAME=" .env | cut -d'=' -f2)
DB_PASS=$(grep "^DB_PASSWORD=" .env | cut -d'=' -f2)
DB_NAME=$(grep "^DB_DATABASE=" .env | cut -d'=' -f2)

if [ -z "$DB_PASS" ]; then
    echo ""
    echo "Warning: DB_PASSWORD is empty in .env"
    echo "MySQL requires a password. Please set it:"
    echo ""
    echo "  Option 1: If you know your MySQL root password:"
    echo "    sed -i 's/^DB_PASSWORD=$/DB_PASSWORD=your_password/' .env"
    echo ""
    echo "  Option 2: Reset MySQL root password:"
    echo "    sudo systemctl stop mysql"
    echo "    sudo mysqld_safe --skip-grant-tables --skip-networking &"
    echo "    mysql -u root"
    echo "    # Then run: FLUSH PRIVILEGES; ALTER USER 'root'@'localhost' IDENTIFIED BY 'newpass'; FLUSH PRIVILEGES;"
    echo "    sudo pkill mysqld && sudo systemctl start mysql"
    echo ""
    read -p "Press Enter to continue after setting password, or Ctrl+C to exit..."
fi

# Test database connection
echo ""
echo "Testing database connection..."
if php artisan db:show > /dev/null 2>&1; then
    echo "Database connection: OK"
else
    echo "Database connection: FAILED"
    echo "Please check your database credentials in .env"
    exit 1
fi

# Create database if it doesn't exist
echo ""
echo "Checking database..."
if mysql -u "$DB_USER" -p"$DB_PASS" -e "USE $DB_NAME;" > /dev/null 2>&1; then
    echo "Database exists: OK"
else
    echo "Creating database..."
    mysql -u "$DB_USER" -p"$DB_PASS" -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;" || {
        echo "Failed to create database. Please create it manually:"
        echo "  mysql -u root -p -e \"CREATE DATABASE $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;\""
        exit 1
    }
    echo "Database created: OK"
fi

# Run migrations
echo ""
echo "Running migrations..."
php artisan migrate --force

# Ask about seeding
echo ""
read -p "Seed sample data? (y/n) " -n 1 -r
echo
if [[ $REPLY =~ ^[Yy]$ ]]; then
    php artisan db:seed --force
    echo "Sample data seeded"
fi

echo ""
echo "Setup complete!"
echo ""
echo "Start the server with: php artisan serve"
echo "API will be available at: http://localhost:8000/api/products"

