# 📦 Guía de Instalación - TalaTrivia API

## 🐳 Instalación con Docker (Recomendado)

### Requisitos Previos
- Docker Desktop instalado
- Docker Compose instalado
- Git

### Pasos de Instalación

1. **Clonar el repositorio**
```bash
git clone <url-del-repositorio>
cd api-trivia-talana
```

2. **Configurar variables de entorno**
```bash
# Copiar el archivo de ejemplo
cp .env.example .env

# O usar la configuración específica para Docker
cp .env.docker .env
```

3. **Construir y levantar los contenedores**
```bash
docker-compose up -d --build
```

Este comando construirá la imagen Docker y levantará los siguientes servicios:
- **app**: Aplicación Laravel (Puerto 8000)
- **mysql**: Base de datos MySQL (Puerto 3307)
- **phpmyadmin**: Interfaz web para MySQL (Puerto 8080)

4. **Inicializar la aplicación**

Opción A - Usando el script automático:
```bash
docker exec -it tala_trivia_app bash
chmod +x init.sh
./init.sh
exit
```

Opción B - Comandos manuales:
```bash
docker exec -it tala_trivia_app php artisan key:generate
docker exec -it tala_trivia_app php artisan migrate --force
docker exec -it tala_trivia_app php artisan db:seed --force
```

5. **Verificar que todo funciona**

Abre tu navegador en: http://localhost:8000/api

Deberías ver la información básica de la API.

### Accesos

- **API**: http://localhost:8000/api
- **phpMyAdmin**: http://localhost:8080
  - Servidor: `mysql`
  - Usuario: `root`
  - Contraseña: `root`

### Comandos Útiles de Docker

```bash
# Ver logs de la aplicación
docker-compose logs -f app

# Ver logs de MySQL
docker-compose logs -f mysql

# Detener los contenedores
docker-compose down

# Detener y eliminar volúmenes (¡cuidado! esto borra la BD)
docker-compose down -v

# Reiniciar un servicio específico
docker-compose restart app

# Acceder al contenedor de la app
docker exec -it tala_trivia_app bash

# Ejecutar comandos de Artisan
docker exec -it tala_trivia_app php artisan [comando]
```

### Troubleshooting Docker

**Problema: El contenedor no inicia**
```bash
# Ver los logs
docker-compose logs app

# Reconstruir sin caché
docker-compose build --no-cache
docker-compose up -d
```

**Problema: Error de permisos**
```bash
docker exec -it tala_trivia_app chown -R www-data:www-data /var/www/html/storage
docker exec -it tala_trivia_app chmod -R 775 /var/www/html/storage
```

**Problema: MySQL no está listo**
```bash
# Esperar unos segundos y verificar estado
docker-compose ps

# Reiniciar el contenedor de MySQL
docker-compose restart mysql
```

---

## 💻 Instalación Local (Sin Docker)

### Requisitos Previos
- PHP 8.2 o superior
- Composer
- MySQL 8.0
- Extensiones de PHP: PDO, mbstring, OpenSSL, JSON, Tokenizer, XML, Ctype, Fileinfo

### Pasos de Instalación

1. **Clonar el repositorio**
```bash
git clone <url-del-repositorio>
cd api-trivia-talana
```

2. **Instalar dependencias de PHP**
```bash
composer install
```

3. **Configurar variables de entorno**
```bash
cp .env.example .env
```

Editar el archivo `.env` y configurar la conexión a la base de datos:
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=tala_trivia
DB_USERNAME=tu_usuario
DB_PASSWORD=tu_password
```

4. **Crear la base de datos**

Accede a MySQL y crea la base de datos:
```sql
CREATE DATABASE tala_trivia CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

5. **Generar clave de aplicación**
```bash
php artisan key:generate
```

6. **Ejecutar migraciones**
```bash
php artisan migrate
```

7. **Poblar la base de datos con datos de ejemplo**
```bash
php artisan db:seed
```

8. **Iniciar el servidor de desarrollo**
```bash
php artisan serve
```

La API estará disponible en: http://localhost:8000

### Comandos Útiles Locales

```bash
# Limpiar caché
php artisan cache:clear
php artisan config:clear
php artisan route:clear

# Ver rutas disponibles
php artisan route:list

# Ejecutar tests
php artisan test

# Crear nueva migración
php artisan make:migration nombre_migracion

# Crear nuevo controlador
php artisan make:controller NombreController

# Crear nuevo modelo
php artisan make:model NombreModelo
```

---

## 🧪 Probando la API

### 1. Con cURL

```bash
# Registrar usuario
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "nombre": "Test User",
    "email": "test@example.com",
    "password": "password123",
    "password_confirmation": "password123"
  }'

# Login
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@talatrivia.com",
    "password": "password123"
  }'
```

### 2. Con Postman

1. Importar la colección: `POSTMAN_COLLECTION.json`
2. Configurar las variables de entorno:
   - `base_url`: http://localhost:8000
   - `token`: (se llenará después del login)

### 3. Con la Base de Datos de Ejemplo

Después de ejecutar los seeders, puedes usar estas credenciales:

**Administrador:**
- Email: `admin@talatrivia.com`
- Password: `password123`

**Jugadores:**
- `juan.perez@example.com`
- `maria.gonzalez@example.com`
- `carlos.lopez@example.com`

Todos con password: `password123`

---

## 📊 Verificación de la Instalación

1. **Verificar que la API responde**
```bash
curl http://localhost:8000/api
```

2. **Verificar conexión a la base de datos**
```bash
# Docker
docker exec -it tala_trivia_app php artisan migrate:status

# Local
php artisan migrate:status
```

3. **Verificar que hay datos en la BD**
```bash
# Docker
docker exec -it tala_trivia_app php artisan tinker
>>> \App\Models\User::count()
>>> \App\Models\Pregunta::count()
>>> \App\Models\Trivia::count()

# Local
php artisan tinker
>>> \App\Models\User::count()
>>> \App\Models\Pregunta::count()
>>> \App\Models\Trivia::count()
```

Deberías ver:
- 9 usuarios (1 admin + 8 jugadores)
- 15 preguntas (5 fáciles + 5 medias + 5 difíciles)
- 3 trivias

---

## 🔄 Resetear la Base de Datos

Si necesitas empezar de cero:

```bash
# Docker
docker exec -it tala_trivia_app php artisan migrate:fresh --seed

# Local
php artisan migrate:fresh --seed
```

**⚠️ Advertencia**: Este comando eliminará TODOS los datos existentes.

---

## 📝 Notas Adicionales

- Los logs de Laravel se encuentran en `storage/logs/laravel.log`
- El caché se guarda en `storage/framework/cache`
- Las sesiones se almacenan en la base de datos

---

**¡Listo! Tu instalación de TalaTrivia está completa** 🎉
