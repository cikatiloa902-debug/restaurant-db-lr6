FROM php:8.3-apache
RUN docker-php-ext-install pdo_mysql \
    && install -d -m 0750 -o www-data -g www-data /var/www/storage \
    && printf 'display_errors=0\nlog_errors=1\nexpose_php=0\npost_max_size=2M\nupload_max_filesize=1M\n' > /usr/local/etc/php/conf.d/lab6.ini
COPY app/public/ /var/www/html/
COPY app/src/ /var/www/src/
