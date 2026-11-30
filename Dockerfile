# ValidaCore — PHP 8.3 + Apache
# Serve para Render, Fly.io, Railway, VPS ou qualquer host com Docker.

FROM php:8.3-apache

# Extensões usadas pelo projeto:
#   mbstring  -> mb_strlen() na validação do nome
#   fileinfo  -> mime_content_type() na validação do PDF (já vem habilitada)
RUN apt-get update \
    && apt-get install -y --no-install-recommends libonig-dev \
    && docker-php-ext-install mbstring \
    && rm -rf /var/lib/apt/lists/*

# Limites de upload (o projeto aceita até 2 MB)
RUN { \
        echo 'upload_max_filesize = 8M'; \
        echo 'post_max_size = 10M'; \
        echo 'expose_php = Off'; \
    } > /usr/local/etc/php/conf.d/validacore.ini

# Apache: permite .htaccess (proteção da pasta uploads) e esconde listagens
RUN a2enmod rewrite headers \
    && printf '%s\n' \
        'ServerName localhost' \
        '<Directory /var/www/html>' \
        '    Options -Indexes' \
        '    AllowOverride All' \
        '    Require all granted' \
        '</Directory>' \
        > /etc/apache2/conf-available/validacore.conf \
    && a2enconf validacore

COPY . /var/www/html/

# A pasta de uploads e a de dados precisam ser graváveis pelo usuário do Apache
RUN mkdir -p /var/www/html/front/beck/uploads /var/www/html/data \
    && chown -R www-data:www-data /var/www/html/front/beck/uploads /var/www/html/data

# Ajusta a porta em tempo de execução (Render injeta $PORT)
COPY docker-entrypoint.sh /usr/local/bin/docker-entrypoint.sh
RUN chmod +x /usr/local/bin/docker-entrypoint.sh

EXPOSE 80
CMD ["docker-entrypoint.sh"]
