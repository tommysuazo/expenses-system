# Sistema de Control de Gastos (Microservicios)

**Resumen**
Sistema para registrar y consultar gastos empresariales con autenticación, roles y comprobantes. El frontend vive en el Gateway (Blade) y los servicios están desacoplados para permitir escalabilidad y mantenimiento.

**Arquitectura (BFF + Microservicios)**
```
Navegador
  ↓
Gateway (Frontend Blade + API)
  ├── Users Service (auth, tokens, roles)
  └── Expenses Service (gastos, categorías, comprobantes)

Gateway MySQL
  ├── users_db
  └── expenses_db

Expenses Service
  └── storage/app/public/receipts
```

**Servicios**
- `gateway`: frontend, BFF y API pública (`/api/*`).
- `users-service`: registro, login, validación de tokens y roles.
- `expenses-service`: registro y consulta de gastos y categorías.

**Frontend (Gateway)**
- `/` redirige según sesión.
- `/login` ingreso.
- `/register` registro.
- `/expenses` listado paginado.
- `/expenses/create` registro de gasto.

**API del Gateway**
Base: `/api`
- `POST /api/auth/register` registra usuarios.
- `POST /api/auth/login` inicia sesión.
- `GET /api/expense-categories` categorías.
- `GET /api/expenses` listado paginado.
- `POST /api/expenses` crea gasto.

**Formato estándar de respuesta**
```json
{
  "status": "success" | "error",
  "message": "Mensaje informativo",
  "data": { "..." },
  "errors": { "campo": ["mensaje"] }
}
```

**Usuarios y Roles**
- Roles: `admin` (id 1), `employee` (id 2).
- Seeder de roles en `users-service`.
- Permisos actuales:
  - **Employee**: puede registrar gastos y listar sus propios gastos.
  - **Admin**: puede listar gastos y ver registros globales (no crea gastos en este MVP).
- Usuario admin inicial:
  - Email: `admin@test.com`
  - Password: `password`
  - Rol: `admin`
  - Se crea automáticamente en `users-service` al correr los seeders.

**Categorías de gastos**
- Alimentación, Transporte, Alojamiento, Otros.
- Seeder en `expenses-service`.

**Comprobantes**
- Se guardan en `expenses-service/storage/app/public/receipts`.
- Acceso público vía `APP_URL/storage/receipts/<archivo>`.

## Configuración local

**Requisitos**
- Docker + Docker Compose.
- Composer (solo si ejecutas fuera de Sail).

**Red de Docker**
Los servicios comparten una red externa.
- Crear una vez: `docker network create expenses_net`.

**Variables .env**
- Cada servicio usa su propio `.env` y `.env.example`.
- Ajusta puertos y URLs si cambias contenedores.

Valores por defecto:
- Gateway: `APP_PORT=8080`
- Users Service: `APP_PORT=8081`
- Expenses Service: `APP_PORT=8082`

## Pasos de arranque (Sail)

1. Gateway
Comandos:
```bash
cd gateway
composer install
./vendor/bin/sail up -d
```

2. Users Service
Comandos:
```bash
cd users-service
composer install
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate --seed
```

3. Expenses Service
Comandos:
```bash
cd expenses-service
composer install
./vendor/bin/sail up -d
./vendor/bin/sail artisan migrate --seed
./vendor/bin/sail artisan storage:link
```

## Notas de seguridad
- El Gateway maneja sesión con cookie segura y CSRF para formularios.
- El token se valida centralmente en `users-service`.

## Contacto rápido de endpoints internos (microservicios)
**Users Service**
- `POST /auth/register`
- `POST /auth/login`
- `POST /auth/validate`

**Expenses Service**
- `GET /expense-categories`
- `GET /expenses`
- `POST /expenses`
