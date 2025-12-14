FROM php:8.2-fpm

# Install PDO and PDO MySQL driver
RUN docker-php-ext-install pdo pdo_mysql