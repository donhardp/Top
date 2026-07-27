# WordPress Development Environment

This is a local WordPress development setup using Docker.

## Services Included

- **WordPress** - Latest version running on port 8080
- **MySQL 8.0** - Database server
- **phpMyAdmin** - Database management UI on port 8081

## Quick Start

### 1. Start the environment
```bash
docker-compose up -d
```

### 2. Access WordPress
Open your browser and go to: http://localhost:8080

Complete the WordPress installation wizard with these settings:
- Site Title: Your choice
- Username: admin
- Password: Choose a strong password
- Email: Your email
- Search Engine Privacy: Uncheck if you want search engines to index (for local dev, keep unchecked)

### 3. Access phpMyAdmin
Open your browser and go to: http://localhost:8081

Database credentials:
- Host: db
- Username: wordpress
- Password: wordpress
- Database: wordpress

## Directory Structure

```
wordpress-dev/
├── docker-compose.yml    # Docker configuration
├── themes/               # Custom themes go here (mounted to WP)
├── plugins/              # Custom plugins go here (mounted to WP)
└── README.md             # This file
```

## Common Commands

```bash
# Start all services
docker-compose up -d

# Stop all services
docker-compose down

# View logs
docker-compose logs -f

# Restart WordPress
docker-compose restart wordpress

# Remove everything (including database)
docker-compose down -v
```

## Developing Themes

Place your custom theme folders in the `themes/` directory. They will automatically appear in WordPress under Appearance > Themes.

Example theme structure:
```
themes/my-theme/
├── style.css
├── index.php
├── functions.php
└── ...
```

## Developing Plugins

Place your custom plugin folders in the `plugins/` directory. They will automatically appear in WordPress under Plugins.

Example plugin structure:
```
plugins/my-plugin/
├── my-plugin.php
└── ...
```

## Database Credentials (for wp-config.php reference)

- DB Name: wordpress
- DB User: wordpress
- DB Password: wordpress
- DB Host: db:3306
