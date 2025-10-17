# 🎯 TalaTrivia API

API REST para gestionar trivias de recursos humanos desarrollada con Laravel 12 y MySQL.

## 📋 Tabla de Contenidos

- [Características](#características)
- [Requisitos](#requisitos)
- [Instalación](#instalación)
- [Estructura de la Base de Datos](#estructura-de-la-base-de-datos)
- [Endpoints de la API](#endpoints-de-la-api)
- [Ejemplos de Uso](#ejemplos-de-uso)
- [Autenticación](#autenticación)
- [Roles y Permisos](#roles-y-permisos)

## ✨ Características

- ✅ Sistema de autenticación con Laravel Sanctum
- ✅ Gestión de usuarios con roles (Admin y Jugador)
- ✅ CRUD completo de preguntas con múltiples opciones
- ✅ CRUD completo de trivias
- ✅ Sistema de participación en trivias
- ✅ Validación de respuestas y cálculo automático de puntajes
- ✅ Sistema de ranking por trivia
- ✅ API RESTful con respuestas JSON estructuradas
- ✅ Validaciones robustas en todas las peticiones
- ✅ Dockerizado para fácil despliegue
- ✅ Seeders con datos de ejemplo
- ✅ Código completamente documentado en español

## 🔧 Requisitos

- Docker y Docker Compose
- Git

**O si prefieres instalación local:**
- PHP 8.2 o superior
- Composer
- MySQL 8.0
- Extensiones de PHP: PDO, mbstring, OpenSSL, JSON, etc.

## 🚀 Instalación

### Opción 1: Con Docker (Recomendado)

```bash
# 1. Clonar el repositorio
git clone <url-del-repositorio>
cd api-trivia-talana

# 2. Copiar el archivo de variables de entorno
cp .env.example .env

# 3. Construir y levantar los contenedores
docker-compose up -d --build

# 4. Entrar al contenedor de la aplicación
docker exec -it tala_trivia_app bash

# 5. Dentro del contenedor, ejecutar el script de inicialización
chmod +x init.sh
./init.sh

# O ejecutar los comandos manualmente:
php artisan key:generate
php artisan migrate --seed
```

La aplicación estará disponible en:
- **API**: http://localhost:8000
- **phpMyAdmin**: http://localhost:8080

### Opción 2: Instalación Local

```bash
# 1. Clonar el repositorio
git clone <url-del-repositorio>
cd api-trivia-talana

# 2. Instalar dependencias
composer install

# 3. Configurar el archivo .env
cp .env.example .env
# Editar .env con tus credenciales de base de datos

# 4. Generar la clave de la aplicación
php artisan key:generate

# 5. Ejecutar migraciones y seeders
php artisan migrate --seed

# 6. Iniciar el servidor
php artisan serve
```

## 🗄️ Estructura de la Base de Datos

### Tablas Principales

- **users**: Usuarios del sistema (admin y jugadores)
- **preguntas**: Preguntas de trivia con dificultad y puntos
- **opciones_pregunta**: Opciones de respuesta para cada pregunta
- **trivias**: Juegos de trivia
- **trivia_preguntas**: Relación entre trivias y preguntas
- **trivia_usuarios**: Participación de usuarios en trivias
- **respuestas_usuarios**: Respuestas de usuarios a preguntas

### Niveles de Dificultad y Puntos

- **Fácil**: 1 punto
- **Medio**: 2 puntos
- **Difícil**: 3 puntos

## 📡 Endpoints de la API

### Autenticación

| Método | Endpoint | Descripción | Auth |
|--------|----------|-------------|------|
| POST | `/api/auth/register` | Registrar nuevo usuario | No |
| POST | `/api/auth/login` | Iniciar sesión | No |
| POST | `/api/auth/logout` | Cerrar sesión | Sí |
| GET | `/api/auth/me` | Obtener usuario actual | Sí |

### Usuarios

| Método | Endpoint | Descripción | Auth | Rol |
|--------|----------|-------------|------|-----|
| GET | `/api/usuarios` | Listar usuarios | Sí | Todos |
| GET | `/api/usuarios/{id}` | Ver usuario específico | Sí | Todos |
| PUT | `/api/usuarios/{id}` | Actualizar usuario | Sí | Admin/Propio |
| DELETE | `/api/usuarios/{id}` | Eliminar usuario | Sí | Admin |

### Preguntas (Solo Admin)

| Método | Endpoint | Descripción | Auth | Rol |
|--------|----------|-------------|------|-----|
| GET | `/api/preguntas` | Listar preguntas | Sí | Admin |
| POST | `/api/preguntas` | Crear pregunta | Sí | Admin |
| GET | `/api/preguntas/{id}` | Ver pregunta | Sí | Admin |
| PUT | `/api/preguntas/{id}` | Actualizar pregunta | Sí | Admin |
| DELETE | `/api/preguntas/{id}` | Eliminar pregunta | Sí | Admin |

### Trivias

| Método | Endpoint | Descripción | Auth | Rol |
|--------|----------|-------------|------|-----|
| GET | `/api/trivias` | Listar trivias | Sí | Todos |
| POST | `/api/trivias` | Crear trivia | Sí | Admin |
| GET | `/api/trivias/{id}` | Ver trivia | Sí | Todos |
| PUT | `/api/trivias/{id}` | Actualizar trivia | Sí | Admin |
| DELETE | `/api/trivias/{id}` | Eliminar trivia | Sí | Admin |
| POST | `/api/trivias/{id}/asignar-usuarios` | Asignar usuarios | Sí | Admin |
| POST | `/api/trivias/{id}/remover-usuarios` | Remover usuarios | Sí | Admin |

### Participación en Trivias

| Método | Endpoint | Descripción | Auth | Rol |
|--------|----------|-------------|------|-----|
| GET | `/api/participacion/mis-trivias` | Mis trivias asignadas | Sí | Jugador |
| POST | `/api/participacion/trivias/{id}/iniciar` | Iniciar trivia | Sí | Jugador |
| POST | `/api/participacion/trivias/{triviaId}/preguntas/{preguntaId}/responder` | Responder pregunta | Sí | Jugador |
| GET | `/api/participacion/trivias/{id}/progreso` | Ver progreso | Sí | Jugador |
| GET | `/api/trivias/{id}/ranking` | Ver ranking | Sí | Todos |

## 📝 Ejemplos de Uso

### 1. Registro de Usuario

```bash
curl -X POST http://localhost:8000/api/auth/register \
  -H "Content-Type: application/json" \
  -d '{
    "nombre": "María García",
    "email": "maria@example.com",
    "password": "password123",
    "password_confirmation": "password123",
    "rol": "jugador"
  }'
```

**Respuesta:**
```json
{
  "mensaje": "Usuario registrado exitosamente",
  "usuario": {
    "id": 1,
    "nombre": "María García",
    "email": "maria@example.com",
    "rol": "jugador",
    "creado_en": "2024-10-15 10:30:00"
  },
  "access_token": "1|xxxxxxxxxxx",
  "token_type": "Bearer"
}
```

### 2. Login

```bash
curl -X POST http://localhost:8000/api/auth/login \
  -H "Content-Type: application/json" \
  -d '{
    "email": "admin@talatrivia.com",
    "password": "password123"
  }'
```

### 3. Crear Pregunta (Admin)

```bash
curl -X POST http://localhost:8000/api/preguntas \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer TU_TOKEN" \
  -d '{
    "texto_pregunta": "¿Qué es el onboarding?",
    "dificultad": "medio",
    "opciones": [
      {
        "texto_opcion": "Proceso de integración de nuevos empleados",
        "es_correcta": true
      },
      {
        "texto_opcion": "Proceso de despido",
        "es_correcta": false
      },
      {
        "texto_opcion": "Evaluación de desempeño",
        "es_correcta": false
      },
      {
        "texto_opcion": "Plan de jubilación",
        "es_correcta": false
      }
    ]
  }'
```

### 4. Crear Trivia (Admin)

```bash
curl -X POST http://localhost:8000/api/trivias \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer TU_TOKEN" \
  -d '{
    "nombre": "Fundamentos de RRHH",
    "descripcion": "Trivia sobre conceptos básicos de recursos humanos",
    "activa": true,
    "preguntas": [1, 2, 3, 4, 5],
    "usuarios": [2, 3, 4]
  }'
```

### 5. Iniciar Trivia (Jugador)

```bash
curl -X POST http://localhost:8000/api/participacion/trivias/1/iniciar \
  -H "Authorization: Bearer TU_TOKEN"
```

**Respuesta:**
```json
{
  "mensaje": "Trivia iniciada exitosamente",
  "participacion": {
    "id": 1,
    "trivia": {...},
    "puntaje": 0,
    "completada": false,
    "iniciada_en": "2024-10-15 11:00:00"
  },
  "preguntas": [
    {
      "id": 1,
      "texto_pregunta": "¿Qué significa RRHH?",
      "opciones": [
        {
          "id": 1,
          "texto_opcion": "Recursos Humanos"
        },
        {
          "id": 2,
          "texto_opcion": "Relaciones Humanas"
        }
      ]
    }
  ]
}
```

### 6. Responder Pregunta (Jugador)

```bash
curl -X POST http://localhost:8000/api/participacion/trivias/1/preguntas/1/responder \
  -H "Content-Type: application/json" \
  -H "Authorization: Bearer TU_TOKEN" \
  -d '{
    "opcion_pregunta_id": 1
  }'
```

**Respuesta:**
```json
{
  "mensaje": "Respuesta registrada exitosamente",
  "respuesta": {
    "id": 1,
    "pregunta_id": 1,
    "opcion_seleccionada_id": 1,
    "es_correcta": true,
    "puntos_obtenidos": 1,
    "respondida_en": "2024-10-15 11:05:00"
  },
  "puntaje_actual": 1,
  "trivia_completada": false
}
```

### 7. Ver Ranking

```bash
curl -X GET http://localhost:8000/api/trivias/1/ranking \
  -H "Authorization: Bearer TU_TOKEN"
```

**Respuesta:**
```json
{
  "mensaje": "Ranking recuperado exitosamente",
  "trivia": {
    "id": 1,
    "nombre": "Fundamentos de RRHH"
  },
  "ranking": [
    {
      "posicion": 1,
      "usuario": {
        "id": 2,
        "nombre": "Juan Pérez",
        "email": "juan.perez@example.com"
      },
      "puntaje": 12,
      "completada_en": "2024-10-15 11:15:00"
    },
    {
      "posicion": 2,
      "usuario": {
        "id": 3,
        "nombre": "María González",
        "email": "maria.gonzalez@example.com"
      },
      "puntaje": 10,
      "completada_en": "2024-10-15 11:20:00"
    }
  ]
}
```

## 🔐 Autenticación

La API utiliza **Laravel Sanctum** para autenticación basada en tokens.

### Uso del Token

Incluir en todas las peticiones autenticadas:

```
Authorization: Bearer TU_TOKEN_AQUI
```

### Credenciales de Prueba

Después de ejecutar los seeders, puedes usar:

**Administrador:**
- Email: `admin@talatrivia.com`
- Password: `password123`

**Jugadores:**
- Email: `juan.perez@example.com`
- Email: `maria.gonzalez@example.com`
- Email: `carlos.lopez@example.com`
- Password (todos): `password123`

## 👥 Roles y Permisos

### Admin
- Crear, editar y eliminar preguntas
- Crear, editar y eliminar trivias
- Asignar usuarios a trivias
- Ver todos los usuarios
- Eliminar usuarios
- Ver rankings

### Jugador
- Ver trivias asignadas
- Participar en trivias
- Responder preguntas
- Ver su progreso
- Ver rankings
- Actualizar su propio perfil

## 🏗️ Arquitectura del Proyecto

```
api-trivia-talana/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── UserController.php
│   │   │   ├── PreguntaController.php
│   │   │   ├── TriviaController.php
│   │   │   └── ParticipacionController.php
│   │   ├── Requests/
│   │   │   ├── LoginRequest.php
│   │   │   ├── RegisterRequest.php
│   │   │   ├── StorePreguntaRequest.php
│   │   │   ├── UpdatePreguntaRequest.php
│   │   │   ├── StoreTriviaRequest.php
│   │   │   ├── UpdateTriviaRequest.php
│   │   │   └── SubmitRespuestaRequest.php
│   │   └── Resources/
│   │       ├── UserResource.php
│   │       ├── PreguntaResource.php
│   │       ├── PreguntaAdminResource.php
│   │       ├── OpcionPreguntaResource.php
│   │       ├── TriviaResource.php
│   │       ├── TriviaAdminResource.php
│   │       ├── ParticipacionResource.php
│   │       ├── RankingResource.php
│   │       └── RespuestaResource.php
│   └── Models/
│       ├── User.php
│       ├── Pregunta.php
│       ├── OpcionPregunta.php
│       ├── Trivia.php
│       ├── TriviaUsuario.php
│       └── RespuestaUsuario.php
├── database/
│   ├── migrations/
│   └── seeders/
│       ├── UserSeeder.php
│       ├── PreguntaSeeder.php
│       └── TriviaSeeder.php
├── routes/
│   └── api.php
├── docker/
│   └── apache/
│       └── 000-default.conf
├── Dockerfile
├── docker-compose.yml
└── README.md
```

## 🧪 Testing

```bash
# Ejecutar tests
php artisan test

# Con coverage
php artisan test --coverage
```

## 📦 Tecnologías Utilizadas

- **Framework**: Laravel 12
- **Base de Datos**: MySQL 8.0
- **Autenticación**: Laravel Sanctum
- **Containerización**: Docker & Docker Compose
- **Lenguaje**: PHP 8.2
- **Servidor Web**: Apache

## 🤝 Contribución

Este proyecto fue desarrollado como parte del desafío técnico de TalaTrivia.

## 📄 Licencia

MIT License

---

**Desarrollado con ❤️ para Talana**
