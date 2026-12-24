# A copy of the live server for the browser tests: Apache with .htaccess, the same
# PHP version, the cPanel account's folders, and the real deploy script.
FROM php:8.2-apache
RUN apt-get update && apt-get install -y --no-install-recommends rsync ssl-cert libjpeg-dev libpng-dev libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" gd pdo_mysql \
    && a2enmod rewrite headers ssl && a2ensite default-ssl \
    && sed -i 's#/var/www/html#/home/badadmin/public_html#' /etc/apache2/sites-available/*.conf \
    && printf '<Directory /home/badadmin/public_html>\n    AllowOverride All\n    Require all granted\n</Directory>\n' > /etc/apache2/conf-enabled/site.conf \
    && mkdir -p /home/badadmin/public_html /home/badadmin/config /home/badadmin/.htpasswds/public_html/admin \
    && htpasswd -bc /home/badadmin/.htpasswds/public_html/admin/passwd tester tester \
    && echo '<?php $dbPassword = "test"; $dbServer = "db";' > /home/badadmin/config/db.local.php
COPY deploy.sh /usr/local/bin/deploy
WORKDIR /home/badadmin/repositories/cPanel_NYCU_badminton
CMD ["sh", "-c", "deploy && mkdir -p ../../public_html/uploads && chown -R www-data ../../public_html/uploads && exec apache2-foreground"]
