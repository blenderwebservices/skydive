FROM php:7.2.3-apache

WORKDIR /var/www/html

RUN echo "<?php phpinfo() ?>" >> index.php