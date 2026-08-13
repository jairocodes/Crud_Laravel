# Crud_Laravel

CRUD de estudiantes construido en Laravel, con vistas Blade y Materialize CSS.

## Funcionalidad

- Listado, alta, edicion y borrado de estudiantes (`name`, `email`, `phone`, `address`).
- Validacion de formulario en el servidor antes de guardar/actualizar cada registro.

## Requisitos

- PHP 8.2+
- Composer
- Node.js (para compilar los assets con Vite)

## Instalacion local

```shell script
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate
npm install && npm run build
php artisan serve
```

La app queda disponible en `http://localhost:8000/students`.
