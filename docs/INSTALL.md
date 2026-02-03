# espgcode/landing-suite — Installation

This package provides an **admin UI** to manage landing-page components. **Step 1 included:** Slider + Slides builder (wizard).

## Requirements

- PHP **8.2+**
- Laravel **11.x** or **12.x**
- MySQL 8+ (or compatible)
- Storage disk configured (default: `public`)

> UI assumes **Bootstrap 5** is available in your app layout. Bootstrap Icons are optional.

---

## Installation (normal server)

### 1) Require the package

```bash
composer require espgcode/landing-suite
```

### 2) Publish resources (recommended)

```bash
php artisan vendor:publish --tag="espgcode-landing-suite-config"
php artisan vendor:publish --tag="espgcode-landing-suite-views"
php artisan vendor:publish --tag="espgcode-landing-suite-migrations"
php artisan vendor:publish --tag="espgcode-landing-suite-assets"
# optional (if you want the seeders published into your app)
php artisan vendor:publish --tag="espgcode-landing-suite-seeders"
```

### 3) Run migrations

```bash
php artisan migrate
```

### 4) Storage symlink (needed for images)

```bash
php artisan storage:link
```

### 5) Seed permissions + demo (optional)

```bash
php artisan db:seed --class="Espgcode\\LandingSuite\\Database\\Seeders\\LandingSuitePermissionSeeder"
php artisan db:seed --class="Espgcode\\LandingSuite\\Database\\Seeders\\LandingSuiteDemoSeeder"
```

### 6) Clear caches (recommended)

```bash
php artisan optimize:clear
```

### One-shot installer (optional)

```bash
php artisan espgcode:landing-suite:install --seed
```

---

## Installation (Docker / docker compose)

> Replace `php` with your PHP service name if different.

### 1) Require the package

```bash
docker compose exec php sh -lc "composer require espgcode/landing-suite"
```

### 2) Publish resources

```bash
docker compose exec php sh -lc "php artisan vendor:publish --tag='espgcode-landing-suite-config'"
docker compose exec php sh -lc "php artisan vendor:publish --tag='espgcode-landing-suite-views'"
docker compose exec php sh -lc "php artisan vendor:publish --tag='espgcode-landing-suite-migrations'"
docker compose exec php sh -lc "php artisan vendor:publish --tag='espgcode-landing-suite-assets'"
# optional
docker compose exec php sh -lc "php artisan vendor:publish --tag='espgcode-landing-suite-seeders'"
```

### 3) Run migrations

```bash
docker compose exec php sh -lc "php artisan migrate"
```

### 4) Storage symlink

```bash
docker compose exec php sh -lc "php artisan storage:link"
```

### 5) Seed permissions + demo (optional)

```bash
docker compose exec php sh -lc "php artisan db:seed --class='Espgcode\\LandingSuite\\Database\\Seeders\\LandingSuitePermissionSeeder'"
docker compose exec php sh -lc "php artisan db:seed --class='Espgcode\\LandingSuite\\Database\\Seeders\\LandingSuiteDemoSeeder'"
```

### 6) Clear caches

```bash
docker compose exec php sh -lc "php artisan optimize:clear"
```

### One-shot installer (optional)

```bash
docker compose exec php sh -lc "php artisan espgcode:landing-suite:install --seed"
```

---

## Admin routes

Default prefix: `admin/landing` (configurable).

- Sliders list: `GET /admin/landing/sliders`
- Slider builder: `GET /admin/landing/sliders/{slider}/builder`

You can change `route_prefix` and `middleware` in `config/landing-suite.php`.

---

## Permissions

Default permissions created by the seeder:

- `landing.sliders.view`
- `landing.sliders.create`
- `landing.sliders.update`
- `landing.sliders.delete`
- `landing.slides.manage`

If a role named **Super Admin** exists, the seeder assigns all of them to it.

---

## Notes

- Images are stored on disk `public` by default under `landing/slides`.
- The Slide builder uses **final Save** (no per-step AJAX). Steps are purely UI navigation until you click **Save**.
