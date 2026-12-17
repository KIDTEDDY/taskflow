FROM php:8.2-apache

# Install CA certificates for secure database connections
RUN apt-get update && apt-get install -y ca-certificates && rm -rf /var/lib/apt/lists/*

# Install PHP database extensions
RUN docker-php-ext-install pdo_mysql mysqli

# Enable Apache URL rewriting
RUN a2enmod rewrite

# Allow .htaccess configuration
RUN sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf

# Application directory
WORKDIR /var/www/html

# Copy application files
COPY . .

# Set application permissions
RUN chown -R www-data:www-data /var/www/html

# Render web service port
EXPOSE 10000

# Configure Apache to use Render's PORT
CMD ["bash", "-lc", "PORT=${PORT:-10000}; sed -i \"s/Listen 80/Listen ${PORT}/\" /etc/apache2/ports.conf; sed -i \"s/<VirtualHost \\*:80>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
