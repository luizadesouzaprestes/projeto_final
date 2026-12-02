FROM php:8.3-apache

# extensões necessárias para conectar ao MySQL
RUN docker-php-ext-install mysqli pdo pdo_mysql

# habilita mod_rewrite e listagem de diretórios
RUN a2enmod rewrite autoindex

RUN echo "<Directory /var/www/html>\n\
    Options Indexes FollowSymLinks\n\
    AllowOverride All\n\
    Require all granted\n\
</Directory>" > /etc/apache2/conf-available/custom.conf \
&& a2enconf custom

RUN echo "upload_max_filesize=10M\npost_max_size=12M" > /usr/local/etc/php/conf.d/uploads.ini