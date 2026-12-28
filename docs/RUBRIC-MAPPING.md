# Pemetaan Rubrik Demo Modul 4–6 ke Implementasi FlipPlay

Dokumen ini memetakan poin rubrik ke file, endpoint, dan bukti demo. Checklist operasional terdapat di `DEMO-CHECKLIST.md`.

## Modul 4 — Demo (80%)

| Poin rubrik | Implementasi | Bukti yang ditampilkan |
|---|---|---|
| CRUD API lengkap (20%) | `AnimeController`, `StoreAnimeRequest`, `routes/api.php` | GET list/detail; POST 201; PATCH/PUT; DELETE. Tulis memerlukan JWT creator/admin. |
| Eloquent Relationship (20%) | `User`, `Anime`, `anime_user` migration | `belongsToMany`; `AnimeController@show` eager-load `users`; API Resource memakai `whenLoaded`. |
| Form Request & 422 (15%) | `StoreAnimeRequest` | Kirim title kosong atau score >10 di Postman; lihat HTTP 422 dan `errors`. |
| API Resource + whenLoaded (10%) | `AnimeResource` | Response list/detail konsisten; `users` disertakan ketika relasi dimuat. |
| Custom action attach/detach (10%) | `AnimeWatchlistController` | POST `/anime-watchlist/{anime}`, GET `/anime-watchlist`, DELETE `/anime-watchlist/{anime}`; transaksi + unique pivot. |
| Postman happy/failure path (5%) | Postman collection | Create valid, invalid 422, duplicate attach 409, detach, CRUD. |

## Modul 5 — Demo (80%)

| Poin rubrik | Implementasi | Bukti yang ditampilkan |
|---|---|---|
| JWT (15%) | `AuthController`, `User implements JWTSubject`, `config/jwt.php` | Login menghasilkan Bearer token; token dipakai pada `/auth/me`. |
| Empat endpoint wajib (10%) | `/auth/register`, `/auth/login`, `/auth/logout`, `/auth/me` | Uji register, login, me, logout; refresh disediakan sebagai tambahan. |
| Role-based auth (15%) | kolom `users.role`, `EnsureUserHasRole` | User mendapat 403 pada Creator Studio; creator/admin mendapat akses. |
| Middleware (10%) | `auth:api`, alias `role` di `bootstrap/app.php` | Request protected tanpa token → 401; role salah → 403. |
| Public/protected routes (5%) | `routes/api.php` | GET katalog publik; `/creator/contents` protected. |
| Creator Studio (15%) | `ContentController`, `Content` | CRUD konten; creator hanya mengelola konten miliknya; admin semua konten. |
| File upload (5%) | `StoreContentRequest`, `ContentController`, `ContentResource`, `config/filesystems.php` | Upload cover multipart; validasi image/max 5 MB; buka `cover_url`. |
| Postman testing (5%) | `postman/FlipPlay-Modul-4-6.postman_collection.json` | Uji auth, role, CRUD, upload, watchlist. |

## Modul 6 — Demo

| Ketentuan | Implementasi | Bukti yang ditampilkan |
|---|---|---|
| Register/login | `resources/views/flipplay.blade.php`, `public/assets/app.js` | Form register dan login. |
| Simpan token & logout | `TOKEN_KEY`, `authenticate`, handler logout | LocalStorage token; logout memanggil API lalu menghapus token. |
| Bearer token | `api()` dan `authHeaders()` | Protected request otomatis menyertakan token. |
| Role-based UI | `showAuthState()` | Creator Studio disembunyikan untuk guest/user. |
| Upload FormData | `content-form` submit handler | Upload file cover tanpa set Content-Type manual. |
| URL publik file | `ContentResource.cover_url` | Cover tampil di kartu katalog setelah tersimpan. |
| Loading/error state | `setLoading`, indikator global pada `api()`, pesan form | Loading global pada request, loading katalog, error fetch, error validasi per field. |
| Base URL terpusat | konstanta `API_BASE_URL` menerima konfigurasi dari `APP_URL` melalui Blade `window.FLIPPLAY_API_BASE_URL` | Satu deklarasi di awal `app.js`, dapat dioverride konfigurasi global. |
| Dokumentasi | README, `.env.example`, API docs, Postman | Tunjukkan empat artefak dokumentasi. |

## Batas verifikasi saat paket disiapkan

Source PHP dan JavaScript telah diperiksa secara sintaks statis. Runtime Laravel belum dapat dijalankan di lingkungan penyusunan karena folder `vendor` belum tersedia dan Composer tidak terpasang di lingkungan tersebut. Karena itu, setelah ZIP diekstrak, jalankan `composer install`, konfigurasi `.env`, migration, dan test; jangan menyebut seluruh tes runtime lulus sebelum perintah tersebut berhasil dijalankan pada laptop.
