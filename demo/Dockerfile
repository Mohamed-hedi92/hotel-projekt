# Live-Demo in einem einzigen Container: Apache, PHP und MariaDB.
# Für den normalen Betrieb gibt es docker-compose.yml.
FROM php:8.3-apache

RUN docker-php-ext-install pdo_mysql \
    && apt-get update \
    && apt-get install -y --no-install-recommends mariadb-server \
    && rm -rf /var/lib/apt/lists/* \
    && mv "$PHP_INI_DIR/php.ini-production" "$PHP_INI_DIR/php.ini" \
    && echo 'pdo_mysql.default_socket=/run/mysqld/mysqld.sock' > "$PHP_INI_DIR/conf.d/socket.ini" \
    && sed -ri 's!/var/www/html!/var/www/html/public!g' /etc/apache2/sites-available/000-default.conf

COPY demo/mariadb.cnf /etc/mysql/mariadb.conf.d/99-demo.cnf
COPY demo/apache.conf /etc/apache2/conf-enabled/demo.conf
COPY . /var/www/html

# Die leere Datenbank entsteht schon beim Bauen. Das spart Zeit beim Start.
RUN bash demo/build-database.sh

ENV DB_HOST=localhost DB_NAME=royal_hotel DB_USER=www-data
CMD ["bash", "demo/start.sh"]
