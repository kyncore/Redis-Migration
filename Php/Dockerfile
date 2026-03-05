# Use the official PHP image with PHP 8.0
FROM php:8.0-cli

# Set the working directory in the container
WORKDIR /var/www

# Install system dependencies and PHP extensions
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libssl-dev \
    && docker-php-ext-install pdo pdo_mysql zip \
    && pecl install redis \
    && docker-php-ext-enable redis

# Copy the PHP migration script and composer files
COPY migration.php /var/www/
COPY fetch.php /var/www/
COPY composer.json /var/www/
COPY /app/.env /var/www/

# Install Composer and dependencies
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer
RUN composer install

# Expose port 8080 (optional)
EXPOSE 8080

# Run the PHP script
# CMD ["php", "migration.php"]
CMD ["tail", "-f", "/dev/null"]