#!/bin/bash

# Script de inicialización de TalaTrivia

echo "============================================"
echo "  Inicializando TalaTrivia API"
echo "============================================"

# Esperar a que MySQL esté disponible
echo "Esperando a que MySQL esté disponible..."
sleep 10

# Generar clave de aplicación
echo "Generando clave de aplicación..."
php artisan key:generate

# Ejecutar migraciones
echo "Ejecutando migraciones..."
php artisan migrate --force

# Ejecutar seeders
echo "Poblando base de datos con datos de ejemplo..."
php artisan db:seed --force

# Limpiar caché
echo "Limpiando caché..."
php artisan config:clear
php artisan cache:clear
php artisan route:clear

echo "============================================"
echo "  ¡TalaTrivia API iniciada exitosamente!"
echo "============================================"
echo "La aplicación está corriendo en: http://localhost:8000"
echo "phpMyAdmin disponible en: http://localhost:8080"
echo ""
echo "Credenciales de prueba:"
echo "- Admin: admin@talatrivia.com / password123"
echo "- Jugador: juan.perez@example.com / password123"
echo "============================================"
