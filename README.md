# FlipPlay — Laravel 12 | Demo Modul 4, 5, dan 6

FlipPlay adalah platform discovery untuk menemukan **anime, manga, manhwa, manhua, komik, light novel, dan donghua**. Project ini melanjutkan source FlipPlay sebelumnya, mempertahankan katalog anime lama, lalu menambahkan REST API lintas media, JWT, role-based access, Creator Studio, upload cover, watchlist personal, dan frontend JavaScript yang terhubung ke API.

## Fitur dan cakupan materi

### Modul 4 — Laravel REST API
- Laravel 12, MySQL, migration, seeder, Eloquent ORM.
- CRUD Anime legacy: `GET/POST/GET by id/PUT/PATCH/DELETE /api/animes`.
- `StoreAnimeRequest` untuk validasi; `AnimeResource` untuk format JSON.
- Relasi many-to-many User–Anime dan pivot `anime_user`.
- Custom attach/detach relasi Anime–User (`/api/anime-watchlist`) dan Content–User (`/api/watchlist`); unique constraint + transaksi mencegah duplikasi.
- API Resource menggunakan `whenLoaded`; eager loading pada endpoint detail/list yang membutuhkan relasi.

### Modul 5 — JWT, middleware, role, file storage
- JWT: register, login, me, logout, refresh.
- Middleware `auth:api` dan middleware `role`.
- Role `user`, `creator`, `admin`. Registrasi publik selalu menghasilkan role `user`; role creator/admin tidak dapat dipilih melalui form register.
- Public catalog dan protected route.
- Creator Studio hanya untuk creator/admin dengan CRUD konten.
- Upload cover JPG/JPEG/PNG/WEBP maksimal 5 MB; file disimpan di `storage/app/public` dan disajikan melalui URL publik.

### Modul 6 — Frontend integration
- Frontend Blade + HTML/CSS/JavaScript murni.
- Base URL API terpusat dalam `API_BASE_URL`.
- Fetch katalog, loading/error state, register/login/logout, token localStorage, Bearer token pada protected request.
- UI Creator Studio berdasarkan role.
- Upload `FormData`, tampilkan cover dari URL API, update/delete konten.
- Watchlist terhubung ke akun yang sedang login.

## Struktur Proyek

FlipPlay/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   ├── Middleware/
│   │   ├── Requests/
│   │   └── Resources/
│   └── Models/
├── bootstrap/
├── config/
├── database/
│   ├── migrations/
│   └── seeders/
├── docs/
├── postman/
├── public/
│   └── assets/
├── resources/
│   └── views/
├── routes/
├── storage/
├── tests/
├── .env.example
├── artisan
├── composer.json
└── README.md


## Teknologi

- PHP 8.2+
- Laravel 12
- MySQL
- JWT Authentication
- Eloquent ORM
- HTML5
- CSS3
- JavaScript
- Fetch API
- Postman

## Persiapan Windows (XAMPP)

1. Ekstrak ZIP dan buka folder `FlipPlay_Laravel12` di VS Code.
2. Jalankan Apache (opsional untuk phpMyAdmin) dan MySQL dari XAMPP. Laravel dev server menggunakan `php artisan serve`.
3. Buat database MySQL bernama `flipplay_db`.
4. Salin `.env.example` menjadi `.env`, lalu sesuaikan DB host, database, username, dan password.
5. Jalankan perintah berikut dari folder yang memiliki file `artisan`:

```bash
composer install
php artisan key:generate
```

6. Generate secret JWT (package `tymon/jwt-auth` sudah dicantumkan di `composer.json`):

```bash
php artisan jwt:secret
```

7. Jalankan migration dan seeder:

```bash
php artisan migrate --seed
php artisan storage:link
php artisan config:clear
```

8. Jalankan backend:

```bash
php artisan serve
```

9. Buka `http://127.0.0.1:8000`.

> Jika project pernah dimigrasi sebelumnya, `php artisan migrate --seed` akan menambahkan migration baru. Jangan menjalankan `migrate:fresh` pada database berisi data penting karena perintah tersebut menghapus semua tabel.

## Akun demo

| Role | Email | Password |
|---|---|---|
| user | `demo@flipplay.test` | `password` |
| creator | `creator@flipplay.test` | `password` |

Akun demo hanya untuk lokal/presentasi. Jangan gunakan password tersebut pada deployment publik. Untuk pengujian role, register akun baru akan selalu menghasilkan role `user`.

## CORS dan konfigurasi frontend

`config/filesystems.php` mengatur disk `public` dan symlink storage. `config/cors.php` membaca daftar origin dari `FRONTEND_ORIGINS` di `.env`. Contoh lokal:

```env
FRONTEND_ORIGINS=http://127.0.0.1:8000,http://localhost:8000,http://127.0.0.1:5500,http://localhost:5500
```

Frontend Blade yang dibuka melalui `http://127.0.0.1:8000` satu origin dengan API sehingga tidak membutuhkan CORS lintas-origin. Jika frontend dijalankan terpisah melalui Live Server port 5500, pastikan origin itu tercantum. Setelah mengubah konfigurasi:

```bash
php artisan config:clear
```

Base URL API terpusat di `.env` melalui `APP_URL`; Blade meneruskannya sebagai `window.FLIPPLAY_API_BASE_URL`, lalu `public/assets/app.js` membacanya melalui konstanta `API_BASE_URL`. Untuk host berbeda, ubah `APP_URL` dan clear config.

## Endpoint dan pengujian

Dokumentasi lengkap method, endpoint, auth, role, dan deskripsi ada di [`docs/API-ENDPOINTS.md`](docs/API-ENDPOINTS.md). Checklist demo ada di [`docs/DEMO-CHECKLIST.md`](docs/DEMO-CHECKLIST.md). Postman collection ada di [`postman/FlipPlay-Modul-4-6.postman_collection.json`](postman/FlipPlay-Modul-4-6.postman_collection.json).

Import collection di Postman, lalu atur variable `baseUrl` jika port berbeda. Login sebagai creator untuk request Creator Studio dan simpan token dari respons login ke variable collection (script login melakukannya otomatis). Untuk upload file, pilih file cover lokal pada field `cover` di tab Body → form-data. Jangan set `Content-Type` multipart secara manual; Postman harus membuat boundary sendiri.

Jalankan test otomatis setelah dependency tersedia:

```bash
php artisan test
```

## Catatan penting
- `GET /api/contents` adalah katalog utama lintas media dan dapat diakses publik.
- Operasi tulis konten hanya untuk role creator/admin. Pengguna biasa akan mendapat HTTP 403.
- Protected route tanpa token atau token tidak valid akan mendapat HTTP 401.
- Validasi Laravel mengembalikan HTTP 422 dan detail dalam object `errors`.
- Cover harus disimpan di disk `public`; `php artisan storage:link` membuat URL file dapat diakses dari browser.
- Data contoh lintas media dibuat oleh seeder; konten baru yang dibuat creator disimpan di database MySQL.
- Project ini memakai JWT bearer token untuk latihan demo. Untuk produksi perlu HTTPS, secret kuat, kebijakan refresh/expiry, rate limiting, dan pengelolaan secret yang aman.
