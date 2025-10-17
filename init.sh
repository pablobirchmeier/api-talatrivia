#!/bin/bash

echo "Iniciando proyecto..."

sleep 5

php artisan key:generate
php artisan migrate --force
php artisan db:seed --force

php artisan config:clear
php artisan cache:clear

echo "Listo!"
echo ""
echo "Admin: admin@talatrivia.com / password123"
echo "Jugador: juan.perez@example.com / password123"
