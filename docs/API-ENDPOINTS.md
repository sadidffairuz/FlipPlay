# FlipPlay API — Endpoint Documentation

Base URL lokal: `http://127.0.0.1:8000/api`  
Header umum: `Accept: application/json`  
Protected route: `Authorization: Bearer <access_token>`

## Authentication
| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| POST | `/auth/register` | No | Publik (role selalu user) | Registrasi dan memperoleh JWT |
| POST | `/auth/login` | No | Publik | Login dan memperoleh JWT |
| GET | `/auth/me` | JWT | Semua role | Profil pengguna aktif |
| POST | `/auth/logout` | JWT | Semua role | Invalidasi token aktif |
| POST | `/auth/refresh` | JWT | Semua role | Perbarui token |

Register body: `name`, `email`, `password`, `password_confirmation`. Login body: `email`, `password`.

## Public catalog
| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| GET | `/contents` | No | Publik | Daftar konten; filter `type`, `search`, `genre`, `per_page` |
| GET | `/contents/{id}` | No | Publik | Detail konten |
| GET | `/animes` | No | Publik | Katalog legacy Modul 4 |
| GET | `/animes/{id}` | No | Publik | Detail anime legacy |

## Creator Studio
| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| GET | `/creator/contents` | JWT | creator, admin | Konten milik creator aktif |
| POST | `/contents` | JWT | creator, admin | Buat konten; multipart FormData untuk cover |
| PATCH/PUT | `/contents/{id}` | JWT | creator, admin | Perbarui konten dan/atau cover |
| DELETE | `/contents/{id}` | JWT | creator, admin | Hapus konten dan file cover |

Field konten: `media_type` (anime, manga, manhwa, manhua, comic, light_novel, donghua), `title` (wajib), `synopsis`, `creator`, `genres[]`, `episodes`, `chapters`, `status` (ongoing/completed/hiatus/upcoming), `score` (0–10), `release_year`, `external_url`, `cover` (jpg/jpeg/png/webp maks 5 MB).

## Personal watchlist
| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| GET | `/watchlist` | JWT | Semua role | Daftar tersimpan pengguna aktif |
| POST | `/watchlist/{content}` | JWT | Semua role | Simpan konten (201; 409 jika duplikat) |
| DELETE | `/watchlist/{content}` | JWT | Semua role | Hapus dari daftar (404 jika tidak ada) |

## Modul 4 — Legacy Anime CRUD
| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| POST | `/animes` | JWT | creator, admin | Tambah anime |
| PATCH/PUT | `/animes/{id}` | JWT | creator, admin | Ubah anime |
| DELETE | `/animes/{id}` | JWT | creator, admin | Hapus anime |

Validasi Laravel mengembalikan HTTP 422 dengan object `errors` per field. Role tidak sesuai menghasilkan HTTP 403; token tidak ada/tidak valid menghasilkan HTTP 401.


## Modul 4 — Anime many-to-many relationship (legacy pivot `anime_user`)
| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| GET | `/anime-watchlist` | JWT | Semua role | Daftar anime tersimpan milik user aktif |
| POST | `/anime-watchlist/{anime}` | JWT | Semua role | Attach anime ke user aktif (201; 409 jika duplikat) |
| DELETE | `/anime-watchlist/{anime}` | JWT | Semua role | Detach anime dari user aktif (404 jika tidak ada) |
