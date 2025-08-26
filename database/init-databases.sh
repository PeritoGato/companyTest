#!/bin/bash

# Database initialization script for Docker MySQL container
# This script extracts and imports all database SQL files

set -e

echo "Starting database initialization..."

# Wait for MySQL to be ready
until mysql -h"$MYSQL_HOST" -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" -e "SELECT 1" >/dev/null 2>&1; do
  echo "Waiting for MySQL to be ready..."
  sleep 2
done

echo "MySQL is ready. Proceeding with database initialization."

# Directory containing the database files
DB_DIR="/docker-entrypoint-initdb.d"

# List of databases to create and import
databases=(
    "filborn_account"
    "filborn_daily_expenses"
    "filborn_expensedetails"
    "filborn_payroll"
    "filborn_project_expenses"
    "filborn_project_monitoring"
    "filborn_supplier"
)

# Create and import each database
for db in "${databases[@]}"; do
    echo "Processing database: $db"
    
    # Create database if it doesn't exist
    mysql -h"$MYSQL_HOST" -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" -e "CREATE DATABASE IF NOT EXISTS \`$db\`;"
    
    # Check if compressed SQL file exists
    if [ -f "$DB_DIR/${db}.sql.gz" ]; then
        echo "Importing $db from ${db}.sql.gz"
        gunzip -c "$DB_DIR/${db}.sql.gz" | mysql -h"$MYSQL_HOST" -u"$MYSQL_USER" -p"$MYSQL_PASSWORD" "$db"
        echo "Successfully imported $db"
    else
        echo "Warning: ${db}.sql.gz not found, skipping..."
    fi
done

echo "Database initialization completed successfully!"