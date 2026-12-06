#!/bin/sh
set -e

# Railway le asigna el puerto en $PORT; Apache debe escuchar ahí.
PORT=${PORT:-80}
sed -i "s/Listen 80/Listen $PORT/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:$PORT>/" /etc/apache2/sites-available/000-default.conf

# En Railway, APP_KEY y las variables de base de datos vienen de Variables.
# No se corre el seeder aquí: se corre una sola vez a mano, para no duplicar
# productos y usuarios en cada reinicio.
php artisan storage:link --force || true
php artisan migrate --force

exec apache2-foreground
