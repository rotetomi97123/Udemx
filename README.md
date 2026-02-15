# Car Rental Application

Ez egy Laravel-alapú autóbérlő alkalmazás, amely lehetővé teszi az autók keresését, foglalását és adminisztrációját. A projekt PostgreSQL adatbázist használ, Bootstrap 5-öt a frontend-hez, és teljes API támogatással rendelkezik.

## Funkciók

- **Nyilvános interface**: Autók keresése dátum alapján, foglalás létrehozása.
- **Admin interface**: Autók és foglalások kezelése (hozzáadás, deaktiválás, törlés).
- **API**: REST API az autók és foglalások eléréséhez.
- **Tesztek**: PHPUnit tesztek a funkciók validálására.
- **Docker**: Konténerizált környezet PostgreSQL-lel és PgAdmin-nel.

## Követelmények

- PHP 8.2+
- Composer
- Node.js és npm
- Docker és Docker Compose

## Telepítés és Futtatás

1. Klónozd a repository-t:
   ```
   git clone <repository-url>
   cd backend
   ```

2. Telepítsd a függőségeket:
   ```
   composer install
   npm install
   npm run build
   ```

3. Másold az `.env.example` fájlt `.env`-re és állítsd be:
   ```
   cp .env.example .env
   php artisan key:generate
   ```

4. Futtasd a migrációkat és seed-eket:
   ```
   php artisan migrate
   php artisan db:seed
   ```

5. Indítsd el a szervert:
   ```
   php artisan serve
   ```

Az alkalmazás elérhető: `http://localhost:8000`

Admin panel: `http://localhost:8000/admin/cars?key=<admin_key>` (az admin_key az `.env`-ben van).

## Docker használata

1. Indítsd el a konténereket:
   ```
   docker-compose up -d
   ```

2. Az app elérhető: `http://localhost:8000`
3. PgAdmin: `http://localhost:5050`

## Tesztek futtatása

```
php artisan test
```

## API Dokumentáció

- `GET /api/cars?from=YYYY-MM-DD&to=YYYY-MM-DD`: Elérhető autók listája.
- `POST /api/bookings`: Új foglalás létrehozása.

## Technológiák

- Laravel 11
- PostgreSQL
- Bootstrap 5
- PHPUnit
- Docker

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
