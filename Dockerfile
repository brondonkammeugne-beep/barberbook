FROM php:8.2-apache

# Installer les extensions PHP indispensables et outils système
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg-dev \
    libfreetype6-dev \
    zip \
    unzip \
    git \
    && docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo_mysql gd bcmath

# Activer le module de réécriture Apache (mod_rewrite) indispensable pour Laravel
RUN a2enmod rewrite

# Configurer Apache pour pointer sur le dossier /public de Laravel
ENV APACHE_DOCUMENT_ROOT /var/www/html/public
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/sites-available/*.conf
RUN sed -ri -e 's!/var/www/html!${APACHE_DOCUMENT_ROOT}!g' /etc/apache2/apache2.conf /etc/apache2/conf-available/*.conf

# Installer Composer proprement
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer

# Définir le dossier de travail et copier le projet
WORKDIR /var/www/html
COPY . .

# Installer les dépendances PHP de production
RUN composer install --no-dev --optimize-autoloader --no-interaction

# Donner les droits d'écriture à Apache sur le stockage Laravel
RUN chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

# Exposer le port par défaut du conteneur
EXPOSE 80