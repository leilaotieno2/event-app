# EventReg on PHP 8.3 + Apache. Uses SQLite by default (seeded with demo data on
# first start); set DB_DRIVER=mysql and the DB_* variables to use MySQL instead.
FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
    && a2enmod headers rewrite

WORKDIR /var/www/html
COPY . .
RUN rm -rf vendor tests phpunit.xml docs/*.docx \
    && chown -R www-data:www-data sql

ENV DB_DRIVER=sqlite \
    DB_SQLITE_PATH=sql/event_registration.sqlite

COPY docker-entrypoint.sh /usr/local/bin/eventreg-entrypoint
RUN chmod +x /usr/local/bin/eventreg-entrypoint
ENTRYPOINT ["eventreg-entrypoint"]
CMD ["apache2-foreground"]
