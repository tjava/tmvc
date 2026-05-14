# TMVC

TMVC is a tiny PHP 8.5 MVC starter for HTML pages and JSON APIs.

## Requirements

- PHP 8.5+
- Composer 2
- PDO with one of: `pdo_mysql`, `pdo_pgsql`, or `pdo_sqlite`

## Setup

```bash
cp .env.example .env
composer install
php -S localhost:8080 -t public
```

Open `http://localhost:8080`.

## Routes

Define routes in `config/routes.php`.

```php
$router->get('/', 'Home@index');
$router->get('/api/health', 'Api@health');
$router->post('/api/echo', 'Api@echo');
```

Controller methods return `Core\Response` objects, arrays, or strings. Arrays are returned as JSON.

## Database

Set `DB_CONNECTION` to `mysql`, `pgsql`, or `sqlite` in `.env`.

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=tmvc
DB_USERNAME=tmvc
DB_PASSWORD=secret
```

Use `Core\Database::connection()` or extend `Core\Model` and call `static::db()`.

## Docker

```bash
cp .env.example .env
docker compose up --build
```

The default Compose setup runs Apache/PHP with PostgreSQL.

## cPanel

For cPanel/shared hosting, set the document root to the `public` directory. Keep `App`, `Core`, `config`, `vendor`, and `storage` outside the public web root when your hosting panel allows it.
