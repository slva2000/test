FROM php:8.2-apache
COPY apache.conf /etc/apache2/sites-available/000-default.conf
# Установка расширений для работы с базой данных
RUN docker-php-ext-install pdo pdo_mysql
RUN a2enmod rewrite