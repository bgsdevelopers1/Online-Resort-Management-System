FROM php:8.2-apache

# Install GD image library (needed for avatar, room, activity, logo & cover uploads).
# curl is already bundled in php:8.2-apache, so we only verify it is loaded.
RUN apt-get update \
    && apt-get install -y --no-install-recommends libpng-dev libjpeg62-turbo-dev libwebp-dev \
    && docker-php-ext-configure gd --with-jpeg --with-webp \
    && docker-php-ext-install -j"$(nproc)" gd \
    && php -r "if (!extension_loaded('curl')) { fwrite(STDERR, 'curl extension missing\n'); exit(1); }" \
    && rm -rf /var/lib/apt/lists/*

# Enable Apache rewrite and headers modules and allow .htaccess overrides
RUN a2enmod rewrite headers \
    && sed -ri 's/AllowOverride None/AllowOverride All/g' /etc/apache2/apache2.conf \
    && printf "ServerName localhost\n" > /etc/apache2/conf-available/servername.conf \
    && a2enconf servername

# Basic PHP production settings
RUN printf "display_errors = Off\nlog_errors = On\nupload_max_filesize = 8M\npost_max_size = 10M\nsession.cookie_httponly = 1\nsession.use_strict_mode = 1\n" \
    > /usr/local/etc/php/conf.d/orms.ini

WORKDIR /var/www/html
COPY . /var/www/html/

# Ensure uploads directory and subdirectories exist and are writable by Apache
RUN mkdir -p /var/www/html/uploads/rooms /var/www/html/uploads/activitys \
    && chown -R www-data:www-data /var/www/html/uploads \
    && chmod -R 775 /var/www/html/uploads \
    && touch /var/www/html/welcome.html /var/www/html/about_us.html \
    && chown www-data:www-data /var/www/html/welcome.html /var/www/html/about_us.html

EXPOSE 10000

# Inline PORT binding avoids CRLF / chmod issues from Windows checkouts
CMD ["sh", "-c", "PORT=${PORT:-10000}; sed -ri \"s/Listen [0-9]+/Listen ${PORT}/\" /etc/apache2/ports.conf; sed -ri \"s/<VirtualHost \\*:[0-9]+>/<VirtualHost *:${PORT}>/\" /etc/apache2/sites-available/000-default.conf; exec apache2-foreground"]
