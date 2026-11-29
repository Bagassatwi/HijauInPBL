FROM php:8.5-apache

# Install PostgreSQL extensions
RUN apt-get update && apt-get install -y --no-install-recommends \
    libpq-dev \
    && docker-php-ext-install pgsql pdo pdo_pgsql \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache mod_rewrite (in case you use .htaccess)
RUN a2enmod rewrite

# Copy your project into Apache's default document root
WORKDIR /var/www/html
COPY . .

# Make Apache listen on Vercel's dynamic $PORT at runtime
EXPOSE 8080
CMD ["sh", "-c", "sed -i \"s/80/${PORT:-8080}/g\" /etc/apache2/sites-available/000-default.conf /etc/apache2/ports.conf && apache2-foreground"]
