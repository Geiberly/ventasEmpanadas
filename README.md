# ventasEmpanadas

Aplicación Laravel 12 (PHP 8.2) con PostgreSQL y Vite lista para desarrollo en Docker y despliegue en Railway usando la misma imagen.

## Stack detectado
- Laravel 12 / PHP ^8.2 (`composer.json`)
- Frontend con Vite (`package.json`)
- Base de datos Postgres (variables `DB_*` ya presentes en `.env.example`)

## Requisitos previos
- Docker y Docker Compose v2
- Opcional: cliente psql o GUI para conectar al puerto `5433` expuesto en local

## Variables de entorno
- Usa `.env.docker` como ejemplo para levantar en local (no incluye secretos). Copia y ajusta si lo prefieres:
  - Linux/macOS: `cp .env.docker .env`
  - Windows PowerShell: `Copy-Item .env.docker .env`
- No subas archivos `.env` reales al repositorio (ignorados en `.gitignore`).

## Levantar el entorno local con Docker
1) Construir y levantar contenedores (app + Postgres):
   ```bash
   docker compose up -d --build
   ```
2) Generar APP_KEY (solo la primera vez):
   ```bash
   docker compose exec app php artisan key:generate
   ```
3) Ejecutar migraciones (y seeders si aplica):
   ```bash
   docker compose exec app php artisan migrate
   docker compose exec app php artisan db:seed   # si tienes seeders
   ```
4) Accede a la app en `http://localhost:8000`. La base de datos Postgres queda accesible en el host por `localhost:5433` (db `ventas_db`, user `postgres`, pass `postgres_password_seguro`).

### Notas de desarrollo
- El código del host se monta en el contenedor (`.:/var/www/html`) para recarga inmediata. Los directorios `vendor` y `storage` usan volúmenes nombrados para que existan dependencias y permisos correctos dentro del contenedor.
- Si cambias dependencias PHP dentro del contenedor: `docker compose exec app composer install`.
- Para recompilar assets Vite en la imagen, vuelve a construir: `docker compose build app` (los assets productivos se generan en el build de la imagen).

## Despliegue en Railway con la imagen Docker
1) Construye la imagen localmente (opcional) o deja que Railway use el `Dockerfile`:
   ```bash
   docker build -t ventas-empanadas .
   ```
2) En Railway, define las variables de entorno de Laravel (ejemplo):
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://tu-dominio`
   - `APP_KEY` (genera con `php artisan key:generate --show` y copia el valor)
   - `DB_CONNECTION=pgsql`
   - `DB_HOST=${PGHOST}`
   - `DB_PORT=${PGPORT}`
   - `DB_DATABASE=${PGDATABASE}`
   - `DB_USERNAME=${PGUSER}`
   - `DB_PASSWORD=${PGPASSWORD}`
3) Conecta el addon de Postgres de Railway. Sus variables (`PGHOST`, `PGPORT`, etc.) se mapean como se ve arriba.
4) Tras desplegar la imagen, ejecuta migraciones dentro del contenedor en Railway (shell web/CLI): `php artisan migrate --force` y `php artisan db:seed --force` si lo necesitas.

## Dockerfile (producción)
- Multi-stage: Composer → Node (build Vite) → `php:8.2-apache` final.
- Extensiones instaladas: `pdo_pgsql`, `intl`, `zip`, `gd` (útil para DomPDF), `pdo`.
- Habilita `mod_rewrite` y define `APACHE_DOCUMENT_ROOT=/var/www/html/public`.
- Copia `vendor` desde el stage de Composer y `public/build` desde el stage de Node.
- Ajusta permisos para `storage` y `bootstrap/cache` a `www-data`.

## docker-compose.yml (desarrollo)
- Servicio `app` construye la imagen con `APP_ENV=local`, expone `8000:80`, monta el código del host y usa volúmenes para `vendor` y `storage`.
- Servicio `db` usa `postgres:15`, expone `5433:5432`, credenciales de ejemplo (`ventas_db` / `postgres` / `postgres_password_seguro`) y volumen persistente.

## Migraciones y Postgres
- La conexión `pgsql` queda como predeterminada. Usa variables `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`.
- Si encuentras migraciones con tipos `unsigned*`, Laravel las mapea correctamente a Postgres (`integer`, `bigint`, etc.). No se requieren motores/ENGINE ni `charset` específicos.

## Limpieza / buenas prácticas
- `.env`, `.env.*` sensibles siguen ignorados en `.gitignore` (excepto `.env.docker` y `.env.example` que son plantillas).
- No subas `vendor`, `node_modules` ni caches; ya están en `.gitignore`.
- Si ya tenías `.env` local, no se sobrescribe: usa `.env.docker` como plantilla para Docker o Railsway.
