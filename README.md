BalearTrek

Aplicación para explorar y gestionar rutas y puntos de interés en las Islas Baleares.

## Modelo relacional

![Diagrama relacional de la base de datos](db_baleartrek.png)

## Estructura del repositorio

- `Backend/BalearTrek` — Aplicación backend en Laravel (API, modelos, migraciones, seeds).
- `Frontend/baleartrek-front` — Aplicación frontend (React + Vite).

## Requisitos

- PHP 8.1+ y extensiones necesarias para Laravel
- Composer
- Node.js 16+ / npm o pnpm
- Base de datos (MySQL / MariaDB / PostgreSQL)

## Configuración — Backend (Laravel)

1. Abrir carpeta `Backend/BalearTrek`.
2. Instalar dependencias PHP:

```bash
cd Backend/BalearTrek
composer install
```

3. Copiar y configurar el archivo de entorno:

```bash
cp .env.example .env
# editar .env: DB_CONNECTION, DB_HOST, DB_PORT, DB_DATABASE, DB_USERNAME, DB_PASSWORD
php artisan key:generate
```

4. Ejecutar migraciones y seeders:

```bash
php artisan migrate --seed
```

5. Instalar dependencias JS para recursos si es necesario y compilar assets:

```bash
npm install
npm run dev    # modo desarrollo
npm run build  # build para producción
```

6. Servir la aplicación (para desarrollo):

```bash
php artisan serve --host=127.0.0.1 --port=8000
```

7. Ejecutar tests de backend (PHPUnit):

```bash
./vendor/bin/phpunit
```

## Configuración — Frontend (React + Vite)

1. Abrir carpeta `Frontend/baleartrek-front`.
2. Instalar dependencias y levantar en desarrollo:

```bash
cd Frontend/baleartrek-front
npm install
npm run dev
```

3. Build para producción:

```bash
npm run build
```

Nota: el frontend consume la API del backend. Ajustar la URL base en `src` o variables de entorno según corresponda.

## Variables importantes

- Backend: `Backend/BalearTrek/.env` — configurar `APP_URL`, `DB_*`, `MAIL_*`, `FILESYSTEM_DRIVER`.
- Frontend: `Frontend/baleartrek-front` — revisar `vite` config y variables si existen.

## Docker / Contenedores

No hay una configuración Docker incluida por defecto. Para producción se recomienda contenerizar PHP + base de datos y servir el frontend vía CDN o servidor estático.

## Contribución

- Abrir issues describiendo el cambio o bug.
- Crear pull request desde una rama con nombre descriptivo.

## Contacto y licencia

Indicar aquí licencia y contacto del proyecto (pendiente).
