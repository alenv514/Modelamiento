FROM php:8.2-apache

# Carpeta donde Apache sirve los archivos
WORKDIR /var/www/html

# Extensiones para trabajar con MySQL (si las necesitas)
RUN docker-php-ext-install pdo pdo_mysql mysqli

# Copiar la carpeta de tu proyecto PHP dentro del DocumentRoot
COPY AppModel/ /var/www/html/

# Habilitar mod_rewrite (por si usas .htaccess o rutas amigables)
RUN a2enmod rewrite

EXPOSE 80

CMD ["apache2-foreground"]
