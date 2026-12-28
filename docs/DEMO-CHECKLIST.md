# Checklist Demo Modul 4–6 — FlipPlay

## Modul 4 — REST API, Eloquent, Relationship
- [ ] `php artisan route:list --path=api` memperlihatkan endpoint.
- [ ] GET `/api/animes` dan GET `/api/animes/1` (public/read).
- [ ] Login creator, lalu POST `/api/animes` → 201.
- [ ] PATCH `/api/animes/{id}` → 200; DELETE `/api/animes/{id}` → 200.
- [ ] Uji title kosong / score di luar 0–10 → 422 dan errors per field.
- [ ] Tunjukkan migration `animes`, `anime_user`, model `Anime` dan `User`, relasi `belongsToMany`.
- [ ] Uji relasi anime_user: POST `/api/anime-watchlist/{id}` attach → 201, GET `/api/anime-watchlist`, DELETE detach; duplikat → 409. Uji watchlist konten lintas media juga melalui `/api/watchlist`.
- [ ] Jelaskan API Resource, Form Request, eager loading `with('creatorUser')`, dan unique constraint pivot.

## Modul 5 — JWT, Role, Middleware, Creator Studio, Upload
- [ ] Register akun baru → 201, role otomatis `user`, token dikembalikan.
- [ ] Login `demo@flipplay.test` / `password` → token.
- [ ] GET `/api/auth/me` tanpa token → 401; dengan token → 200.
- [ ] Login user `demo@flipplay.test`; GET `/api/creator/contents` → 403.
- [ ] Login creator `creator@flipplay.test` / `password`; Creator Studio tersedia.
- [ ] POST `/api/contents` dengan multipart `cover` JPG/PNG/WEBP → 201.
- [ ] Buka `cover_url` dari respons di browser; file harus dapat diakses.
- [ ] File non-image atau >5 MB → 422.
- [ ] Logout → 200; request protected memakai token lama → ditolak.

## Modul 6 — Frontend integration
- [ ] Frontend mengambil katalog `/api/contents` dari database (bukan dummy).
- [ ] Loading dan error state tampil pada fetch.
- [ ] Register/login menyimpan JWT di localStorage; logout memanggil endpoint dan menghapus token.
- [ ] Protected requests mengirim Bearer token.
- [ ] Role user tidak melihat Creator Studio; creator melihatnya.
- [ ] Creator membuat konten dengan FormData; cover URL ditampilkan dari API.
- [ ] Konten baru langsung tampil tanpa reload manual.
- [ ] Error validasi ditampilkan; base URL ada di satu konstanta `API_BASE_URL`.
- [ ] README, `.env.example`, endpoint docs, dan Postman collection tersedia.

## Akun demo (lokal setelah `migrate --seed`)
- User: `demo@flipplay.test` / `password`
- Creator: `creator@flipplay.test` / `password`

Jangan gunakan akun/password demo ini di deployment publik.
