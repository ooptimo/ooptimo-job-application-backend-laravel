# Prueba técnica — Backend (Laravel)

## Objetivo

Implementar una API REST básica en Laravel 11 enfocada en claridad, calidad y testing. El dominio es neutral; trabajaremos con una pequeña libreta de contactos.

## Requisitos funcionales

### Entidad `Contact`
Campos mínimos:
- `id` (autogenerado)
- `name` (string, obligatorio)
- `email` (string, obligatorio, **único**)
- `phone` (string, opcional)
- `created_at`, `updated_at`

### Endpoints
- **POST `/api/contacts`** → crear contacto  
  Validaciones: `name` requerido; `email` requerido, formato válido y **único**.
- **GET `/api/contacts`** → listar contactos (sin paginación obligatoria).
- **GET `/api/contacts/{id}`** → obtener un contacto.
- **PUT `/api/contacts/{id}`** → actualizar un contacto.
- **DELETE `/api/contacts/{id}`** → eliminar un contacto.

Errores de validación → **422 Unprocessable Entity**.

## Requisitos técnicos (obligatorios)
- **Laravel 11** + migraciones.
- **Base de datos**: puedes usar **SQLite** por simplicidad o **PostgreSQL** si lo prefieres.
- **Al menos 1 feature test** (PHPUnit) cubriendo creación con datos válidos e inválidos (email duplicado, formato inválido, etc.).
- README breve con instrucciones para instalar y provar.

## Entregables
- Haz un fork del repositorio.
- Trabaja en una branch nueva dentro de tu fork (feature/nombre-candidato).
- Haz una PR hacia nuestro repo
- Añadir instrucciones y/o aclaraciones en el PR y/o en el README.

## Instrucciones

```
# 1) Preparar entorno
make setup

# 2) Arrancar el servidor
make serve
# App en http://127.0.0.1:8000

# 3) Executar tests
make test

```

## Notas
- Mantén el código simple y legible; prefiere claridad a “más features”.
- Si asumes algo, **descríbelo brevemente** en el README.



## 🧩 Notas personales / Observaciones técnicas

Durante la implementación se utilizó **Laravel 11** con entorno **Dockerizado** mediante *Laravel Sail*, y base de datos **PostgreSQL 16**.  
El contenedor principal expone el proyecto en el puerto `8080`, y se incluye un contenedor adicional de **Adminer** para inspeccionar fácilmente la base de datos (puerto `8081`).

### 🔧 Entorno Docker
- PHP 8.3 (FPM)
- PostgreSQL 16
- Adminer 4.8
- Composer + Node integrados en build
- Makefile con comandos `make setup`, `make serve`, y `make test`  
  → simplifican la ejecución y validación del proyecto.

#### 🗄️ Acceso rápido a la base de datos
| Parámetro | Valor |
|------------|--------|
| **Host** | `pgsql` o `localhost` |
| **Puerto** | `5432` |
| **Usuario** | `sail` |
| **Contraseña** | `password` |
| **Base de datos** | `contacts_db` |
| **Adminer** | http://localhost:8081 |

---

### 🧪 Tests
Los tests se ejecutan dentro del contenedor usando:

```
make test
```

o directamente:

```
./vendor/bin/sail artisan test
```

Los tests utilizan **SQLite en memoria** (archivo `.env.testing`) para un entorno de test rápido y aislado, cubriendo casos:
- ✅ Creación correcta de contacto
- 🚫 Email inválido
- 🚫 Email duplicado

---

### 📮 Postman
Se incluye la colección lista para importar:

📁 `contacts_api.postman_collection.json`

Contiene las rutas principales:
- `POST /api/contacts` → crear contacto
- `GET /api/contacts` → listar todos
- `GET /api/contacts/{id}` → obtener uno
- `PUT /api/contacts/{id}` → actualizar
- `DELETE /api/contacts/{id}` → eliminar

Variable global:
```
{{base_url}} = http://localhost:8082
```

---


### 🧱 Estructura de respuesta estándar

Se implementó un formato JSON uniforme para todas las respuestas, tanto en éxito como en error:

#### ✅ Éxito
```json
{
  "success": true,
  "code": 200,
  "message": "Contact retrieved successfully",
  "data": {
    "id": 1,
    "name": "David Rodriguez",
    "email": "david@rodriguez.com",
    "phone": "610180280"
  }
}
```

#### ❌ Error
```json
{
  "success": false,
  "code": 404,
  "message": "Contact not found",
  "errors": null
}
```

Este formato es gestionado mediante el trait `App\Traits\ApiResponse` y manejo centralizado de excepciones en `Handler.php`, incluyendo:
- Validaciones (`422`)
- Modelos no encontrados (`404`)
- Errores SQL o de tipo (`400`)
- Excepciones inesperadas (`500`)

---

## ⚙️ Guía para ejecutar el proyecto

A continuación se detallan los pasos necesarios para ejecutar correctamente la API en un entorno local utilizando **Docker**, **Laravel Sail** y **PostgreSQL**.

### 🧩 1. Clonar el repositorio
```
git clone https://github.com/<tu-usuario>/<nombre-del-repo>.git
cd <nombre-del-repo>
```

### 🧰 2. Copiar el archivo de entorno
```
cp .env.example .env
```

Asegúrate de configurar las credenciales correctas para PostgreSQL:

```
DB_CONNECTION=pgsql
DB_HOST=pgsql
DB_PORT=5432
DB_DATABASE=ooptimo_api
DB_USERNAME=sail
DB_PASSWORD=password
```

### 🐳 3. Construir y levantar los contenedores
```
docker compose up -d
```

Esto levantará:
- `app` → Contenedor PHP/Laravel
- `pgsql` → Base de datos PostgreSQL
- `adminer` → Panel de administración (http://localhost:8081)

### 💾 4. Instalar dependencias
```
docker compose exec laravel.test composer install
```

### 🧱 5. Generar la clave de aplicación
```
docker compose exec laravel.test php artisan key:generate
```

### 🗃️ 6. Ejecutar migraciones y seeders
```
docker compose exec laravel.test php artisan migrate --seed
```

### 🚀 7. Acceder a la aplicación
API → http://localhost:8082/api/contacts  
Adminer → http://localhost:7780

### 🧪 8. Ejecutar tests
```
make test
```
O bien:
```
docker compose exec laravel.test php artisan test
```

### 📬 9. Probar con Postman
Importar la colección `contacts_api.postman_collection.json` y usar:
```
{{base_url}} = http://localhost:8082
```

### 🔁 10. Detener el entorno
```
docker compose down
```

---

✅ **Autor:** David Rodríguez  
**Branch:** `feature/david-rodriguez`  
**Fecha:** Octubre 2025  
**Framework:** Laravel 11  
**Base de datos:** PostgreSQL 16  
**Testing:** PHPUnit + SQLite in-memory  
**Infraestructura:** Docker / Laravel Sail  
**Postman:** Incluido (`contacts_api.postman_collection.json`)
