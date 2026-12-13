# KABA Food & Beverage

Website UMKM dessert KABA: halaman pelanggan (Blade) dan panel admin (Filament v5) di `/admin`.
Laravel 13, PHP 8.4.

## Menjalankan di komputer sendiri (Docker)

```bash
docker build -t kaba-php docker
r() { docker run --rm --network host -u "$(id -u):$(id -g)" -e HOME=/tmp -v "$PWD":/app -w /app kaba-php "$@"; }
r composer install
cp .env.example .env
r php artisan key:generate
r php artisan migrate --seed
r php artisan storage:link
r php artisan serve
```

Buka http://127.0.0.1:8000. Isi `APP_URL=http://127.0.0.1:8000` di `.env` agar foto tampil.
Akun contoh (hanya lokal): `admin@kaba.id` / `admin123`, `budi@contoh.id` / `budi123`.

Tes: `r php artisan test`

Panduan lain: [kerja tim](CONTRIBUTING.md), [deploy](docs/DEPLOY.md), dan [rollback serta cadangan database](docs/ROLLBACK.md).
