# Étape 1 : installer les dépendances avec Composer
FROM composer:2 AS dependances

WORKDIR /app

COPY composer.json composer.lock ./
RUN composer install --no-dev --no-scripts --no-autoloader --prefer-dist

COPY app/ app/
RUN composer dump-autoload --optimize

# Étape 2 : image finale, sans Composer ni Git
FROM php:8.3-apache

ENV APACHE_DOCUMENT_ROOT=/var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
COPY docker/apache.conf /etc/apache2/conf-available/application.conf
RUN a2enconf application

WORKDIR /var/www/html

COPY . .
COPY --from=dependances /app/vendor ./vendor
RUN mkdir -p data \
    && chown -R www-data:www-data data

COPY docker/entrypoint.sh /usr/local/bin/entrypoint.sh
RUN chmod +x /usr/local/bin/entrypoint.sh

EXPOSE 80
ENTRYPOINT ["entrypoint.sh"]
CMD ["apache2-foreground"]
