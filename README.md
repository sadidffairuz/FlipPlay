# FlipPlay
Platform katalog anime/manga/drama. Frontend HTML/CSS/JS, backend REST API Laravel 12 + MySQL + JWT.

## Instalasi
Kebutuhan: PHP 8.2+, Composer, MySQL (XAMPP), Git.

    git clone <url-repo> && cd <folder-repo>/backend
    composer install
    copy .env.example .env      # isi kredensial database
    php artisan key:generate
    php artisan jwt:secret
    php artisan migrate --seed  # database "flipplay" harus sudah ada
    php artisan storage:link

## Menjalankan
- Backend: `cd backend && php artisan serve`
- Frontend: `cd frontend && php -S 127.0.0.1:5500`, buka http://127.0.0.1:5500

Akun demo: `creator@flipplay.test` dan `user@flipplay.test`, password `password123`.

## Fitur dan cara pakai
- Register/Login/Logout: form di halaman utama.
- Cari judul dan filter Aura: kotak cari dan tombol Aura.
- Koleksi: tombol "+ Koleksi" (login), lihat lewat "Koleksiku".
- Creator Studio (role creator): tambah, edit, hapus media beserta cover (jpg/png/webp, maks 2 MB).

## Endpoint (prefix /api)
| Method | Endpoint | Auth | Role | Deskripsi |
|---|---|---|---|---|
| POST | /auth/register | Tidak | - | Daftar |
| POST | /auth/login | Tidak | - | Login |
| GET | /me | Ya | semua | Profil |
| POST | /auth/logout | Ya | semua | Logout |
| GET | /media, /media/{id} | Tidak | - | Daftar dan detail |
| POST | /media | Ya | creator | Tambah |
| PATCH | /media/{id} | Ya | creator | Ubah |
| DELETE | /media/{id} | Ya | creator | Hapus |
| GET | /collection | Ya | semua | Koleksi saya |
| POST/DELETE | /collection/{id} | Ya | semua | Tambah/hapus koleksi |

## Struktur
`backend/` API, `frontend/` tampilan, `postman/` collection.

## Fitur Development Challenge (isi setelah UAP)
- Deskripsi fitur baru:
- Yang belum selesai / kendala:
