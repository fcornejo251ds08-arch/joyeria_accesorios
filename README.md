# Sistema Web de Gestión · Joyería y Accesorios

Proyecto integrador de DSI406 Tecnología Backend (Laravel + PostgreSQL).

## Requisitos
- PHP 8.3 o superior con pdo_pgsql
- Composer 2 y PostgreSQL

## Instalación
1. `git clone https://github.com/TU-USUARIO/joyeria_accesorios.git`
2. `cd joyeria_accesorios`
3. `composer install`
4. `copy .env.example .env` (y completar `DB_PASSWORD`)
5. `php artisan key:generate`
6. Crear la base de datos `joyeria_accesorios` en PostgreSQL
7. `php artisan migrate`
8. `php artisan serve`

**Autor:** fcornejo251ds08-arch