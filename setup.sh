#!/bin/bash

# Yekolaa Learning Platform Setup Script
# This script automates the installation and configuration process

echo "🚀 Yekolaa Learning Platform Setup"
echo "=================================="

# Check if running as root
if [ "$EUID" -eq 0 ]; then
    echo "❌ Please don't run this script as root"
    exit 1
fi

# Check PHP version
PHP_VERSION=$(php -r "echo PHP_VERSION;")
REQUIRED_VERSION="7.4.0"

if [ "$(printf '%s\n' "$REQUIRED_VERSION" "$PHP_VERSION" | sort -V | head -n1)" != "$REQUIRED_VERSION" ]; then
    echo "❌ PHP version $PHP_VERSION is not supported. Required: $REQUIRED_VERSION or higher"
    exit 1
fi

echo "✅ PHP version $PHP_VERSION is supported"

# Check if Composer is installed
if ! command -v composer &> /dev/null; then
    echo "❌ Composer is not installed. Please install Composer first."
    echo "Visit: https://getcomposer.org/download/"
    exit 1
fi

echo "✅ Composer is installed"

# Check if MySQL is running
if ! command -v mysql &> /dev/null; then
    echo "❌ MySQL is not installed or not in PATH"
    exit 1
fi

echo "✅ MySQL is available"

# Install dependencies
echo "📦 Installing PHP dependencies..."
composer install --no-dev --optimize-autoloader

if [ $? -ne 0 ]; then
    echo "❌ Failed to install dependencies"
    exit 1
fi

echo "✅ Dependencies installed successfully"

# Set permissions
echo "🔐 Setting file permissions..."
chmod -R 755 writable/
chmod -R 755 public/

# Create .env file if it doesn't exist
if [ ! -f .env ]; then
    echo "📝 Creating .env file..."
    cp env .env
    echo "✅ .env file created"
else
    echo "✅ .env file already exists"
fi

# Database setup
echo "🗄️  Database setup..."
read -p "Enter MySQL username: " DB_USER
read -s -p "Enter MySQL password: " DB_PASS
echo
read -p "Enter database name (default: yekolaa): " DB_NAME
DB_NAME=${DB_NAME:-yekolaa}

# Test database connection
echo "🔍 Testing database connection..."
mysql -u"$DB_USER" -p"$DB_PASS" -e "SELECT 1;" > /dev/null 2>&1

if [ $? -ne 0 ]; then
    echo "❌ Database connection failed. Please check your credentials."
    exit 1
fi

echo "✅ Database connection successful"

# Create database
echo "🗄️  Creating database..."
mysql -u"$DB_USER" -p"$DB_PASS" -e "CREATE DATABASE IF NOT EXISTS $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

if [ $? -ne 0 ]; then
    echo "❌ Failed to create database"
    exit 1
fi

echo "✅ Database created successfully"

# Update .env with database credentials
echo "📝 Updating database configuration..."
sed -i "s/database.default.hostname = localhost/database.default.hostname = localhost/" .env
sed -i "s/database.default.database = ci4/database.default.database = $DB_NAME/" .env
sed -i "s/database.default.username = root/database.default.username = $DB_USER/" .env
sed -i "s/database.default.password = /database.default.password = $DB_PASS/" .env

# Run migrations
echo "🔄 Running database migrations..."
php spark migrate

if [ $? -ne 0 ]; then
    echo "❌ Database migration failed"
    exit 1
fi

echo "✅ Database migrations completed"

# Seed initial data
echo "🌱 Seeding initial data..."
php spark db:seed InitialData

if [ $? -ne 0 ]; then
    echo "❌ Database seeding failed"
    exit 1
fi

echo "✅ Initial data seeded successfully"

# Storage configuration
echo "💾 Storage configuration..."
read -p "Do you want to configure MinIO? (y/n): " CONFIGURE_MINIO

if [ "$CONFIGURE_MINIO" = "y" ] || [ "$CONFIGURE_MINIO" = "Y" ]; then
    read -p "Enter MinIO endpoint (default: http://localhost:9000): " MINIO_ENDPOINT
    MINIO_ENDPOINT=${MINIO_ENDPOINT:-http://localhost:9000}
    
    read -p "Enter MinIO access key (default: minioadmin): " MINIO_ACCESS_KEY
    MINIO_ACCESS_KEY=${MINIO_ACCESS_KEY:-minioadmin}
    
    read -s -p "Enter MinIO secret key (default: minioadmin): " MINIO_SECRET_KEY
    MINIO_SECRET_KEY=${MINIO_SECRET_KEY:-minioadmin}
    echo
    
    read -p "Enter MinIO bucket name (default: yekolaa-storage): " MINIO_BUCKET
    MINIO_BUCKET=${MINIO_BUCKET:-yekolaa-storage}
    
    # Update storage configuration
    sed -i "s|storage.minio.endpoint = http://localhost:9000|storage.minio.endpoint = $MINIO_ENDPOINT|" .env
    sed -i "s/storage.minio.accessKey = minioadmin/storage.minio.accessKey = $MINIO_ACCESS_KEY/" .env
    sed -i "s/storage.minio.secretKey = minioadmin/storage.minio.secretKey = $MINIO_SECRET_KEY/" .env
    sed -i "s/storage.minio.bucket = yekolaa-storage/storage.minio.bucket = $MINIO_BUCKET/" .env
    
    echo "✅ MinIO configuration updated"
fi

read -p "Do you want to configure meha.io? (y/n): " CONFIGURE_MEHA

if [ "$CONFIGURE_MEHA" = "y" ] || [ "$CONFIGURE_MEHA" = "Y" ]; then
    read -p "Enter meha.io API key: " MEHA_API_KEY
    read -p "Enter meha.io bucket name (default: yekolaa-backup): " MEHA_BUCKET
    MEHA_BUCKET=${MEHA_BUCKET:-yekolaa-backup}
    
    # Update storage configuration
    sed -i "s/storage.meha.apiKey = your-meha-api-key/storage.meha.apiKey = $MEHA_API_KEY/" .env
    sed -i "s/storage.meha.bucket = yekolaa-backup/storage.meha.bucket = $MEHA_BUCKET/" .env
    
    echo "✅ meha.io configuration updated"
fi

# Final setup
echo "🎉 Setup completed successfully!"
echo ""
echo "📋 Next steps:"
echo "1. Configure your web server (Apache/Nginx)"
echo "2. Set up MinIO server if not already done"
echo "3. Configure meha.io if using cloud storage"
echo "4. Access your application at: http://your-domain.com"
echo ""
echo "🔐 Default admin login:"
echo "   Email: admin@yekolaa.com"
echo "   Password: admin123"
echo ""
echo "📚 Documentation: README.md"
echo "🆘 Support: Create an issue in the repository"
echo ""
echo "Happy learning! 🚀" 