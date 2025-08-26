#!/bin/bash

# Data import script for Docker MySQL container
# This script extracts and imports all database SQL files

set -e

echo "Starting data import process..."

# Directory containing the database files
DB_DIR="/docker-entrypoint-initdb.d"

# MySQL connection parameters
MYSQL_CMD="mysql -h localhost -u root -p$MYSQL_ROOT_PASSWORD"

# List of databases and their corresponding SQL files
declare -A databases=(
    ["filborn_account"]="filborn_account.sql.gz"
    ["filborn_daily_expenses"]="filborn_daily_expenses.sql.gz"
    ["filborn_expensedetails"]="filborn_expensedetails.sql.gz"
    ["filborn_payroll"]="filborn_payroll.sql.gz"
    ["filborn_project_expenses"]="filborn_project_expenses.sql.gz"
    ["filborn_project_monitoring"]="filborn_project_monitoring.sql.gz"
    ["filborn_supplier"]="filborn_supplier.sql.gz"
)

# Import each database
for db in "${!databases[@]}"; do
    sql_file="${databases[$db]}"
    echo "Importing data into database: $db from $sql_file"
    
    # Check if compressed SQL file exists
    if [ -f "$DB_DIR/$sql_file" ]; then
        echo "Extracting and importing $sql_file into $db..."
        gunzip -c "$DB_DIR/$sql_file" | $MYSQL_CMD "$db"
        echo "Successfully imported data into $db"
    else
        echo "Warning: $sql_file not found, skipping $db..."
    fi
done

echo "Data import process completed successfully!"