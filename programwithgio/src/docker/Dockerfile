# Usa PHP 8.2 com FPM
# FROM php:8.2-fpm
FROM php:8.3-fpm

# Instala dependências necessárias para compilar extensões
RUN apt-get update && apt-get install -y \
    libzip-dev \
    libpq-dev \
    libsqlite3-dev \
    default-mysql-client \
    default-libmysqlclient-dev \
    && docker-php-ext-install pdo pdo_mysql pdo_sqlite \
    && docker-php-ext-enable pdo_mysql pdo_sqlite

# Instala o Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Define diretório de trabalho
WORKDIR /var/www

# Copia os arquivos do projeto (opcional se já estiver montado via volume)
# COPY . /var/www

# Dá permissões (opcional, depende do host)
# RUN chown -R www-data:www-data /var/www