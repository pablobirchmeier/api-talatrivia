# Instalación

## Con Docker

```bash
cp .env.docker .env
docker-compose up -d --build
docker exec -it tala_trivia_app ./init.sh
```

API: http://localhost:8000/api

## Local

```bash
composer install
cp .env.example .env
```

Edita el `.env` con tus datos de MySQL y luego:

```bash
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

