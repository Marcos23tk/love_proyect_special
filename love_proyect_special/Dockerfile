# Amor Eterno - Docker Configuration
# Complete containerized setup for the romantic web application

# Use the official PHP image with Apache
FROM php:8.1-apache

# Set working directory
WORKDIR /var/www/html

# Install system dependencies
RUN apt-get update && apt-get install -y \
    git \
    curl \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    zip \
    unzip \
    mariadb-client \
    && docker-php-ext-install pdo_mysql mbstring exif pcntl bcmath gd zip

# Install Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Copy application files
COPY . /var/www/html/

# Set proper permissions
RUN chown -R www-data:www-data /var/www/html \
    && chmod -R 755 /var/www/html \
    && chmod -R 775 /var/www/html/uploads \
    && chmod -R 775 /var/www/html/backups

# Configure Apache
RUN a2enmod rewrite headers ssl

# Copy Apache configuration
COPY .htaccess /var/www/html/.htaccess

# Configure PHP
RUN echo "upload_max_filesize=10M" > /usr/local/etc/php/conf.d/uploads.ini \
    && echo "post_max_size=12M" >> /usr/local/etc/php/conf.d/uploads.ini \
    && echo "max_execution_time=300" >> /usr/local/etc/php/conf.d/uploads.ini \
    && echo "memory_limit=256M" >> /usr/local/etc/php/conf.d/uploads.ini \
    && echo "display_errors=Off" >> /usr/local/etc/php/conf.d/uploads.ini \
    && echo "log_errors=On" >> /usr/local/etc/php/conf.d/uploads.ini

# Create startup script
RUN echo '#!/bin/bash\n\
echo "Amor Eterno - Starting application..."\n\
\n\
# Wait for database to be ready\n\
echo "Waiting for database connection..."\n\
while ! mysqladmin ping -h"$DB_HOST" -P"$DB_PORT" -u"$DB_USER" -p"$DB_PASS" --silent; do\n\
    echo "Database not ready, waiting..."\n\
    sleep 2\n\
done\n\
\n\
echo "Database connection established!"\n\
\n\
# Run database migrations if needed\n\
if [ ! -f /var/www/html/php/db_config.php ]; then\n\
    echo "Running installation..."\n\
    # You might want to run the installation script here\n\
    echo "Please run the installation script manually or configure db_config.php"\n\
fi\n\
\n\
echo "Application started successfully! 💝"\n\
\n\
# Start Apache\n\
apache2-foreground' > /usr/local/bin/start-app.sh

RUN chmod +x /usr/local/bin/start-app.sh

# Expose port 80
EXPOSE 80

# Health check
HEALTHCHECK --interval=30s --timeout=3s --start-period=5s --retries=3 \
    CMD curl -f http://localhost/ || exit 1

# Start the application
CMD ["/usr/local/bin/start-app.sh"]