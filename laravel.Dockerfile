FROM php:8.4-cli

RUN apt-get update && apt-get install -y libpq-dev zip unzip \
    && docker-php-ext-install pdo pdo_pgsql

WORKDIR /app

# The app itself will be mounted via docker-compose volumes
CMD ["php", "artisan", "serve", "--host=0.0.0.0", "--port=8000"]
