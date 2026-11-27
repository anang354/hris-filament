FROM dunglas/frankenphp:php8.4

COPY --from=oven/bun:1 /usr/local/bin/bun /usr/local/bin/bun
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
# Instal ekstensi PHP yang sering digunakan Laravel & Filament
RUN install-php-extensions \
    pdo_mysql \
    pdo_pgsql \
    gd \
    intl \
    zip \
    opcache

# Buat user dengan UID/GID yang sama dengan user WSL
ARG UID=1000
ARG GID=1000
RUN groupadd -g ${GID} www && \
    useradd -u ${UID} -g www -m -s /bin/bash www

# Izin akses tulis ke folder yang dibutuhkan 
RUN chown -R www:www /data/caddy /config/caddy

# Jalankan sebagai user www
USER www

ENV SERVER_NAME=:8000