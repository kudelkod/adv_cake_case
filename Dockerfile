FROM php:8.4-cli

WORKDIR /app

RUN apt-get update && apt-get install -y \
    libonig-dev \
    git \
    unzip \
    && docker-php-ext-install mbstring \
    && apt-get clean \
    && rm -rf /var/lib/apt/lists/*

COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

COPY composer.json /app/

# Устанавливаем зависимости в контейнере
RUN composer install --no-interaction --optimize-autoloader

COPY src/ /app/src/
COPY tests/ /app/tests/

ENV LANG=C.UTF-8
ENV LC_ALL=C.UTF-8

CMD ["vendor/bin/phpunit", "tests/", "--colors=always"]