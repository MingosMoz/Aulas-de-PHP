# Imagem base com PHP e extensões comuns
FROM php:8.1-fpm

# Instala dependências do sistema
RUN apt-get update && apt-get install -y \
    git \
    curl \
    zip \
    unzip \
    libpng-dev \
    libonig-dev \
    libxml2-dev \
    libzip-dev \
    && docker-php-ext-install pdo_mysql mbstring zip exif pcntl

# Instala Composer
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Define diretório de trabalho
WORKDIR /var/www

# Copia arquivos da aplicação
COPY . .

# Define permissões
RUN chown -R www-data:www-data /var/www \
    && chmod -R 755 /var/www

# Expõe a porta (opcional, se não for gerenciado pelo nginx)
EXPOSE 9000

# Comando padrão
CMD ["php-fpm"]