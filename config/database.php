<?php
/**
 * Centralized Database Configuration for Docker Deployment
 * This file contains all database connection settings for the Budget Tracker application
 */

// Database connection settings for Docker environment
class DatabaseConfig {
    // Docker MySQL container settings
    private static $host = 'db'; // Docker service name
    private static $username = 'filborn_user';
    private static $password = 'filborn_password';
    private static $root_password = 'rootpassword';
    
    // Database names
    public static $databases = [
        'project_monitoring' => 'filborn_project_monitoring',
        'expense_details' => 'filborn_expensedetails',
        'supplier' => 'filborn_supplier',
        'payroll' => 'filborn_payroll',
        'project_expenses' => 'filborn_project_expenses',
        'daily_expenses' => 'filborn_daily_expenses',
        'account' => 'filborn_account'
    ];
    
    /**
     * Get PDO connection for a specific database
     */
    public static function getPDOConnection($database_key) {
        if (!isset(self::$databases[$database_key])) {
            throw new Exception("Database key '{$database_key}' not found");
        }
        
        $dbname = self::$databases[$database_key];
        
        try {
            $pdo = new PDO(
                "mysql:host=" . self::$host . ";dbname=" . $dbname,
                self::$username,
                self::$password
            );
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
            $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
            return $pdo;
        } catch (PDOException $e) {
            throw new Exception("Database connection failed: " . $e->getMessage());
        }
    }
    
    /**
     * Get MySQLi connection for a specific database
     */
    public static function getMySQLiConnection($database_key) {
        if (!isset(self::$databases[$database_key])) {
            throw new Exception("Database key '{$database_key}' not found");
        }
        
        $dbname = self::$databases[$database_key];
        
        $conn = new mysqli(self::$host, self::$username, self::$password, $dbname);
        
        if ($conn->connect_error) {
            throw new Exception("Database connection failed: " . $conn->connect_error);
        }
        
        $conn->set_charset("utf8");
        return $conn;
    }
    
    /**
     * Get multiple PDO connections
     */
    public static function getMultiplePDOConnections($database_keys) {
        $connections = [];
        foreach ($database_keys as $key) {
            $connections[$key] = self::getPDOConnection($key);
        }
        return $connections;
    }
    
    /**
     * Get database connection parameters
     */
    public static function getConnectionParams() {
        return [
            'host' => self::$host,
            'username' => self::$username,
            'password' => self::$password,
            'databases' => self::$databases
        ];
    }
}

// Legacy support - individual connection functions for backward compatibility
function getProjectMonitoringConnection() {
    return DatabaseConfig::getPDOConnection('project_monitoring');
}

function getExpenseDetailsConnection() {
    return DatabaseConfig::getPDOConnection('expense_details');
}

function getSupplierConnection() {
    return DatabaseConfig::getMySQLiConnection('supplier');
}

function getPayrollConnection() {
    return DatabaseConfig::getMySQLiConnection('payroll');
}

function getProjectExpensesConnection() {
    return DatabaseConfig::getPDOConnection('project_expenses');
}

function getDailyExpensesConnection() {
    return DatabaseConfig::getMySQLiConnection('daily_expenses');
}

?>