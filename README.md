# VALOQ — Mini Project PDE Deployment

Website **VALOQ Automotive** yang dibangun dari desain Figma (Hi-Fi + Prototype) memakai **Laravel 13**.
Alur yang ada di prototype semuanya jalan:

`Home → Lineup (search/filter/sort) → Detail model → Configurator → Test Drive → Booking Successful`
`Store → Product Detail → Cart → Checkout → Order Confirmed`

Mobil punya animasi: meluncur masuk saat muncul, melayang, roda berputar (ngebut saat di-hover),
lampu depan/belakang berdenyut, kilau body, speed lines, tilt 3D mengikuti mouse, dan efek "rev" saat ganti mesin
di configurator. Warna mobil di configurator berubah live. Semua animasi otomatis mati kalau
sistem user pakai *reduced motion*.

## Jalankan lokal

Butuh: PHP 8.3+, Composer. (Tidak perlu Node/npm — CSS & JS ada di `public/`.)

```bash
cd "mini project pde deployment"
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite        # Windows PowerShell: New-Item database/database.sqlite
php artisan migrate
php artisan serve
```

Buka http://127.0.0.1:8000

Atau cukup: `composer run setup` lalu `php artisan serve`.

## Pakai foto asli dari Figma (opsional)

Default-nya mobil & produk digambar sebagai SVG animasi supaya project langsung jalan tanpa aset.
Kalau mau foto asli dari Figma, export lalu taruh dengan nama ini — otomatis dipakai (dan tetap teranimasi):

| File | Dipakai di |
|---|---|
| `public/images/cars/apex.jpg` `gt.jpg` `phantom.jpg` `vantage.jpg` | Hero, Lineup, Detail |
| `public/images/interior.jpg` | Home — Crafted Around The Driver |
| `public/images/designer.jpg` | Home — Designer quote |
| `public/images/products/signature-t-shirt.jpg` `essential-hoodie.jpg` `classic-cap.jpg` `ceramic-mug.jpg` | Store |

(Format `.jpg/.jpeg/.webp/.png` semua didukung. Halaman Configurator tetap pakai SVG supaya warna bisa berubah.)

## Deploy

Sudah disiapkan `Dockerfile`, `docker/start.sh` (migrate + cache + serve), `render.yaml`, dan `Procfile`.

**Render.com (gratis):** push folder ini ke GitHub → *New > Blueprint* → pilih repo.
Isi env `APP_KEY` (`php artisan key:generate --show`) dan `APP_URL`.

**Railway / Fly.io:** deploy dari Dockerfile yang sama, set `APP_KEY` & `APP_URL`.

**VPS / shared hosting (Nginx/Apache):** `composer install --no-dev`, set document root ke `public/`,
`php artisan migrate --force`, `php artisan config:cache route:cache view:cache`.

> Catatan: database memakai SQLite di dalam container, jadi data booking/order hilang kalau container
> di-redeploy di plan gratis. Untuk produksi, ganti `DB_CONNECTION` ke MySQL/Postgres di env.

## Struktur singkat

- `app/Support/Catalog.php` — data mobil, produk, warna & mesin
- `app/Http/Controllers/*` — Page, Configurator, TestDrive, Store, Cart, Checkout
- `app/Models/*` + `database/migrations/*` — `TestDriveBooking`, `Order`
- `resources/views/pages/*` — tiap halaman Figma; `partials/car.blade.php` = mobil animasi
- `public/css/valoq.css`, `public/js/valoq.js` — style guide Figma (Tech Blue #007BFF, Obsidian #0A0A0A) + animasi
