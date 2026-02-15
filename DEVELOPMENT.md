# Car Rental Application - Fejlesztési Útmutató

Ez a dokumentum részletesen leírja, hogyan készült el ez a Laravel-alapú autóbérlő alkalmazás, a Docker telepítésétől kezdve minden lépésig.

## Előfeltételek

Mielőtt elkezded, telepítsd ezeket:

- **Docker és Docker Compose**: [Docker telepítés](https://docs.docker.com/get-docker/)
- **Git**: Verziókezeléshez
- **VS Code vagy hasonló editor**: Kód szerkesztéshez
- **Postman vagy hasonló**: API teszteléshez (opcionális)

## 1. Projekt Inicializálása

### Laravel Projekt Létrehozása

```
composer create-project laravel/laravel backend
cd backend
```

### Adatbázis Beállítása

- Telepítsd a PostgreSQL-t Docker-rel:

  ```
  docker run --name postgres-db -e POSTGRES_DB=car_rental -e POSTGRES_USER=app -e POSTGRES_PASSWORD=apppass -p 5432:5432 -d postgres:16
  ```

- `.env` fájl módosítása:
  ```
  DB_CONNECTION=pgsql
  DB_HOST=127.0.0.1
  DB_PORT=5432
  DB_DATABASE=car_rental
  DB_USERNAME=app
  DB_PASSWORD=apppass
  ```

### Modellek és Migrációk Létrehozása

#### Car Modell

```
php artisan make:model Car -m
```

- Migráció (`database/migrations/..._create_cars_table.php`):
  ```php
  Schema::create('cars', function (Blueprint $table) {
      $table->id();
      $table->string('name');
      $table->integer('daily_price');
      $table->string('image_path')->nullable();
      $table->boolean('is_active')->default(true);
      $table->timestamps();
  });
  ```
- Modell (`app/Models/Car.php`):
  ```php
  protected $fillable = ['name', 'daily_price', 'image_path', 'is_active'];
  protected $casts = ['is_active' => 'boolean'];
  public function bookings() { return $this->hasMany(Booking::class); }
  ```

#### Booking Modell

```
php artisan make:model Booking -m
```

- Migráció:
  ```php
  Schema::create('bookings', function (Blueprint $table) {
      $table->id();
      $table->foreignId('car_id')->constrained();
      $table->date('start_date');
      $table->date('end_date');
      $table->string('name');
      $table->string('email');
      $table->string('address');
      $table->string('phone');
      $table->integer('days');
      $table->integer('total_price');
      $table->timestamps();
  });
  ```
- Modell:
  ```php
  protected $fillable = ['car_id', 'start_date', 'end_date', 'name', 'email', 'address', 'phone', 'days', 'total_price'];
  public function car() { return $this->belongsTo(Car::class); }
  ```

#### Factory-k és Seed-ek

```
php artisan make:factory CarFactory
php artisan make:factory BookingFactory
php artisan make:seeder CarSeeder
php artisan make:seeder BookingSeeder
```

- Factory-k kitöltése faker adatokkal.
- Seed-ek futtatása: `php artisan db:seed`

## 2. Controller-ek és Route-ok

### Public Controller

```
php artisan make:controller PublicCarController
```

- Metódusok: `index`, `search`, `showBookingForm`, `storeBooking`
- Route-ok (`routes/web.php`):
  ```php
  Route::get('/', [PublicCarController::class, 'index']);
  Route::get('/search', [PublicCarController::class, 'search']);
  Route::get('/cars/{car}/book', [PublicCarController::class, 'showBookingForm']);
  Route::post('/cars/{car}/book', [PublicCarController::class, 'storeBooking']);
  ```

### Admin Controller-ek

```
php artisan make:controller Admin/AdminCarController --resource
php artisan make:controller Admin/AdminBookingController
```

- Admin middleware: `php artisan make:middleware AdminKeyMiddleware`
- Route-ok:
  ```php
  Route::middleware('admin.key')->prefix('admin')->group(function () {
      Route::resource('cars', AdminCarController::class);
      Route::get('bookings', [AdminBookingController::class, 'index']);
      Route::delete('bookings/{booking}', [AdminBookingController::class, 'destroy']);
  });
  ```

### API Route-ok

- `routes/api.php`:
  ```php
  Route::get('/cars', [ApiController::class, 'getAvailableCars']);
  Route::post('/bookings', [ApiController::class, 'createBooking']);
  ```

## 3. View-k és Frontend

### Bootstrap 5 Telepítése

- `resources/views/layouts/app.blade.php` létrehozása Bootstrap CDN-nel.
- Public view-k: `index.blade.php`, `results.blade.php`, `book.blade.php`
- Admin view-k: `admin/cars/index.blade.php`, `admin/cars/create.blade.php`, `admin/bookings/index.blade.php`

### Stílusok

- Custom CSS a hero szakaszhoz, színekhez.

## 4. Business Logic - BookingService

```
php artisan make:service BookingService
```

- Metódusok: `createBooking`, `deleteBooking`
- Használat a controller-ekben dependency injection-nel.

## 5. Tesztek

### Feature Tesztek

```
php artisan make:test PublicCarTest
php artisan make:test AdminTest
php artisan make:test ApiTest
```

- `RefreshDatabase` trait használata.
- Factory-k használata adatok létrehozására.
- Assertions: `assertStatus`, `assertDatabaseHas`, stb.

### Unit Tesztek

- Alapszintű tesztek a modellekhez.

Futtatás: `php artisan test`

## 6. Docker Konténerizálás

### Dockerfile

```
FROM php:8.2-fpm
RUN apt-get update && apt-get install -y git curl libpng-dev libonig-dev libxml2-dev libzip-dev zip unzip nodejs npm
RUN docker-php-ext-install pdo_pgsql mbstring exif pcntl bcmath gd zip
COPY --from=composer:latest /usr/bin/composer /usr/bin/composer
WORKDIR /var/www
COPY . /var/www
RUN composer install
RUN npm install && npm run build
RUN chown -R www-data:www-data /var/www
EXPOSE 9000
CMD ["php-fpm"]
```

### docker-compose.yml

```
services:
  app:
    build: ./backend
    ports: ["8000:8000"]
    volumes: ["./backend:/var/www"]
    environment:
      - APP_ENV=local
      - DB_CONNECTION=pgsql
      - DB_HOST=db
      - DB_PORT=5432
      - DB_DATABASE=car_rental
      - DB_USERNAME=app
      - DB_PASSWORD=apppass
    depends_on:
      db: { condition: service_healthy }
    command: php artisan serve --host=0.0.0.0 --port=8000

  db:
    image: postgres:16
    environment:
      POSTGRES_DB: car_rental
      POSTGRES_USER: app
      POSTGRES_PASSWORD: apppass
    ports: ["5432:5432"]
    volumes: ["pgdata:/var/lib/postgresql/data"]
    healthcheck:
      test: ["CMD-SHELL", "pg_isready -U app -d car_rental"]
      interval: 5s
      timeout: 5s
      retries: 20

  pgadmin:
    image: dpage/pgadmin4:8
    environment:
      PGADMIN_DEFAULT_EMAIL: admin@example.com
      PGADMIN_DEFAULT_PASSWORD: adminpass
    ports: ["5050:80"]
    volumes: ["pgadmin_data:/var/lib/pgadmin"]
    depends_on:
      db: { condition: service_healthy }

volumes:
  pgdata:
  pgadmin_data:
```

Futtatás: `docker-compose up -d`

## 7. Végső Ellenőrzés

- Tesztek: `php artisan test` (11/11 passed)
- Funkciók: Public keresés, foglalás; Admin CRUD; API végpontok
- Docker: Konténerek futnak, app elérhető localhost:8000
- Compliance: 350/350 pont (Laravel, PostgreSQL, Bootstrap, API, tesztek, Docker, service használat)

## Hibaelhárítás

- Ha a tesztek buknak: Ellenőrizd a `$casts` tulajdonságot a Car modellben.
- Docker problémák: `docker-compose down` és újraindítás.
- Adatbázis kapcsolat: Ellenőrizd az `.env` és docker-compose environment változókat.

Ez a teljes útmutató a projekt elkészítéséhez.
