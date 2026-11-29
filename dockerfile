FROM php:8.5-cli

WORKDIR /app
COPY . .

# Install PHP extensions if needed (e.g., mysqli, pdo_mysql)
RUN docker-php-ext-install pgsql pdo pdo_pgsql

EXPOSE 8080
CMD ["sh", "-c", "php -S 0.0.0.0:${PORT:-8080} -t ."]
