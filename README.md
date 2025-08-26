# Company Budget Tracker - Docker Deployment

A comprehensive budget tracking system for companies, now containerized with Docker for easy deployment.

## Features

- **Project Monitoring**: Track project expenses and progress
- **Daily Expenses**: Record and manage daily operational costs
- **Payroll Management**: Handle employee payroll data
- **Supplier Management**: Maintain supplier information and transactions
- **Expense Details**: Detailed expense categorization and reporting
- **User Management**: Admin and guest user roles
- **Reports**: Generate comprehensive financial reports

## Prerequisites

- Docker
- Docker Compose
- At least 2GB of available RAM
- 5GB of free disk space

## Quick Start

1. **Clone or download the project**
   ```bash
   git clone <repository-url>
   cd CompanyBudgetTrackerDeployVersion
   ```

2. **Configure environment variables**
   ```bash
   cp .env.example .env
   # Edit .env file with your preferred settings
   ```

3. **Start the application**
   ```bash
   docker-compose up -d
   ```

4. **Access the application**
   - Main Application: http://localhost:8080
   - phpMyAdmin: http://localhost:8081

## Services

### Application (app)
- **Port**: 8080
- **Technology**: PHP 8.1 with Apache
- **Features**: Custom PHP configuration, all required extensions

### Database (db)
- **Port**: 3306
- **Technology**: MySQL 8.0
- **Databases**: Automatically creates and imports all required databases

### phpMyAdmin
- **Port**: 8081
- **Purpose**: Database administration interface

## Database Structure

The application uses multiple databases:
- `filborn_account` - User account management
- `filborn_daily_expenses` - Daily expense tracking
- `filborn_expensedetails` - Detailed expense information
- `filborn_payroll` - Payroll management
- `filborn_project_expenses` - Project-specific expenses
- `filborn_project_monitoring` - Project monitoring data
- `filborn_supplier` - Supplier information

## Configuration

### Environment Variables

Key environment variables in `.env`:

```env
# Database
DB_HOST=db
DB_USERNAME=filborn_user
DB_PASSWORD=filborn_password
DB_ROOT_PASSWORD=rootpassword

# Application
APP_NAME="Company Budget Tracker"
APP_ENV=production
APP_URL=http://localhost:8080
```

### Custom PHP Configuration

The application includes optimized PHP settings:
- Memory limit: 256M
- Upload max filesize: 20M
- Post max size: 50M
- Session security: Enhanced
- Error logging: Enabled

## File Structure

```
├── admin/                 # Admin interface
├── guest/                 # Guest interface
├── config/                # Configuration files
│   └── database.php       # Centralized database config
├── database/              # Database initialization
│   ├── *.sql.gz          # Database dumps
│   ├── 01-create-databases.sql
│   └── 02-import-data.sh
├── docker/                # Docker configuration
│   └── php.ini           # Custom PHP settings
├── assets/                # Static assets
├── login/                 # Authentication
├── docker-compose.yml     # Docker services definition
├── Dockerfile            # Custom PHP image
└── .env                  # Environment configuration
```

## Development

### Building the Application

```bash
# Build and start
docker-compose up --build

# View logs
docker-compose logs -f app

# Access container shell
docker-compose exec app bash
```

### Database Management

```bash
# Access MySQL directly
docker-compose exec db mysql -u root -p

# Backup databases
docker-compose exec db mysqldump -u root -p --all-databases > backup.sql

# Import custom database
docker-compose exec -T db mysql -u root -p database_name < your_file.sql
```

## Troubleshooting

### Common Issues

1. **Port conflicts**
   - Change ports in `docker-compose.yml` if 8080, 8081, or 3306 are in use

2. **Database connection errors**
   - Ensure database container is fully started before app container
   - Check credentials in `.env` file

3. **Permission issues**
   - Ensure Docker has access to the project directory
   - Check file permissions for uploads and logs directories

### Logs

```bash
# View all logs
docker-compose logs

# View specific service logs
docker-compose logs app
docker-compose logs db

# Follow logs in real-time
docker-compose logs -f
```

## Security Considerations

- Change default passwords in production
- Use HTTPS in production environments
- Regularly update Docker images
- Backup databases regularly
- Restrict database access to application only

## Production Deployment

For production deployment:

1. **Update environment variables**
   - Set strong passwords
   - Configure proper domain/URL
   - Enable HTTPS

2. **Security hardening**
   - Remove phpMyAdmin service
   - Use Docker secrets for sensitive data
   - Configure firewall rules

3. **Monitoring**
   - Set up log aggregation
   - Configure health checks
   - Monitor resource usage

## Support

For issues and questions:
1. Check the troubleshooting section
2. Review Docker and application logs
3. Ensure all prerequisites are met
4. Verify configuration files

## License

This project is licensed under the MIT License.