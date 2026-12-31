# OpenCart 3.0.3.3 needs PHP 7, not PHP 8.
FROM php:7.4-apache

# Debian 11 is retired: its packages are only complete on the archive server.
RUN printf '%s\n' \
		'deb http://archive.debian.org/debian bullseye main' \
		'deb http://archive.debian.org/debian bullseye-updates main' \
		'deb http://archive.debian.org/debian-security bullseye-security main' \
		> /etc/apt/sources.list \
	&& apt-get update \
	&& apt-get install -y --no-install-recommends libfreetype6-dev libjpeg62-turbo-dev libpng-dev libwebp-dev libzip-dev \
	&& docker-php-ext-configure gd --with-freetype --with-jpeg --with-webp \
	&& docker-php-ext-install -j2 gd mysqli opcache zip \
	&& a2enmod expires headers remoteip rewrite \
	&& rm -rf /var/lib/apt/lists/*

COPY docker/php.ini /usr/local/etc/php/conf.d/app.ini
COPY docker/apache.conf /etc/apache2/sites-available/000-default.conf
COPY . /app

WORKDIR /app
EXPOSE 80

HEALTHCHECK --interval=30s --timeout=5s --start-period=60s --retries=3 CMD curl -fsS -o /dev/null http://127.0.0.1/image/profile.png || exit 1

ENTRYPOINT ["/app/docker/entrypoint.sh"]
CMD ["apache2-foreground"]
