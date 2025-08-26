-- Database initialization script for Docker MySQL container
-- This script creates all required databases

-- Create databases if they don't exist
CREATE DATABASE IF NOT EXISTS `filborn_account`;
CREATE DATABASE IF NOT EXISTS `filborn_daily_expenses`;
CREATE DATABASE IF NOT EXISTS `filborn_expensedetails`;
CREATE DATABASE IF NOT EXISTS `filborn_payroll`;
CREATE DATABASE IF NOT EXISTS `filborn_project_expenses`;
CREATE DATABASE IF NOT EXISTS `filborn_project_monitoring`;
CREATE DATABASE IF NOT EXISTS `filborn_supplier`;

-- Grant privileges to the application user
GRANT ALL PRIVILEGES ON `filborn_account`.* TO 'filborn_user'@'%';
GRANT ALL PRIVILEGES ON `filborn_daily_expenses`.* TO 'filborn_user'@'%';
GRANT ALL PRIVILEGES ON `filborn_expensedetails`.* TO 'filborn_user'@'%';
GRANT ALL PRIVILEGES ON `filborn_payroll`.* TO 'filborn_user'@'%';
GRANT ALL PRIVILEGES ON `filborn_project_expenses`.* TO 'filborn_user'@'%';
GRANT ALL PRIVILEGES ON `filborn_project_monitoring`.* TO 'filborn_user'@'%';
GRANT ALL PRIVILEGES ON `filborn_supplier`.* TO 'filborn_user'@'%';

FLUSH PRIVILEGES;