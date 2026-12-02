# Utilizza Apache con PHP integrato tramite mod_php, sostituendo PHP-FPM
FROM php:8.4.2-apache

# Aggiorna apt e installa le dipendenze necessarie per Laravel
RUN apt-get update && apt-get install -y \
    libpng-dev \
    libjpeg62-turbo-dev \
    libfreetype6-dev \
    libxml2-dev \
    libzip-dev \
    unzip \
    && apt-get install -y libcurl4-openssl-dev \
    && apt-get install -y libicu-dev \
    && apt-get install -y libonig-dev \
    && apt-get install -y default-mysql-client \
    && apt-get clean

# Installa Node.js 20.x (versione compatibile con npm@11.x)
RUN curl -sL https://deb.nodesource.com/setup_20.x | bash - \
    && apt-get install -y nodejs

# Configura e installa le estensioni PHP necessarie
RUN docker-php-ext-configure gd --with-freetype --with-jpeg \
    && docker-php-ext-install pdo pdo_mysql mbstring exif pcntl bcmath gd xml opcache \
    && docker-php-ext-enable gd

# Installa Composer (necessario per Laravel)
RUN curl -sS https://getcomposer.org/installer | php -- --install-dir=/usr/local/bin --filename=composer

# Configurazione della directory di lavoro
WORKDIR /var/www/html

# Copia il codice dell'applicazione Laravel nel container
COPY . .

# Installa le dipendenze PHP di Laravel tramite Composer
RUN composer install

# Installa le dipendenze front-end con npm
RUN npm install

# Imposta i permessi per la cartella
RUN chown -R www-data:www-data /var/www/html

# Ho configurato Apache abilitando i moduli rewrite e headers
# disabilitando il virtual host predefinito e attivando quello di RegOps
COPY apache.conf /etc/apache2/sites-available/regops.conf
RUN a2enmod rewrite headers \
    && a2dissite 000-default \
    && a2ensite regops

# Avvia Apache in primo piano
CMD ["apache2-foreground"]
