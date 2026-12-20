# FlipPlay

Aplikasi katalog media (Movie, Series, Anime, Podcast) berbasis REST API Laravel dengan autentikasi JWT, otorisasi berbasis role (`user` dan `creator`), upload cover thumbnail, serta frontend HTML/CSS/JavaScript murni.

## Teknologi yang Digunakan

- PHP 8.2+ & Laravel 12
- `php-open-source-saver/jwt-auth`
- SQLite (default `.env.example`) atau MySQL
- HTML5, CSS3, Vanilla JavaScript (Fetch API & FormData)
- Postman untuk pengujian endpoint API

## Struktur Folder

```text
.
├── app/
│   ├── Http/Controllers/    # AuthController, MediaController, CreatorMediaController
│   ├── Http/Middleware/     # CheckRole
│   ├── Http/Requests/       # LoginRequest, RegisterRequest, StoreMediaRequest
│   ├── Http/Resources/      # MediaResource
│   └── Models/              # User, Media
├── config/                  # Konfigurasi auth, cors, jwt, filesystems
├── database/
│   ├── migrations/          # Skema tabel users, role, media, media_user
│   └── seeders/             # CreatorSeeder
├── routes/api.php           # Definisi endpoint REST API
├── frontend/                # Frontend FlipPlay (config.js, api.js, HTML, CSS)
├── FlipPlay_API.postman_collection.json
├── .env.example
└── README.md
```

## Instalasi Backend

1. Masuk ke folder project dan install dependency:
   ```bash
   composer install
   ```
2. Salin environment variable:
   ```bash
   cp .env.example .env
   ```
3. Generate application key dan JWT secret:
   ```bash
   php artisan key:generate
   php artisan jwt:secret
   ```
4. Buat database SQLite (jika memakai default SQLite):
   ```bash
   touch database/database.sqlite
   ```
   (Jika memakai MySQL/Laragon, sesuaikan `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env`.)
5. Jalankan migration dan seeder:
   ```bash
   php artisan migrate --seed
   ```
6. Buat symlink storage agar file thumbnail dapat diakses lewat URL:
   ```bash
   php artisan storage:link
   ```
7. Publish dan sesuaikan `config/cors.php` agar mencakup origin frontend (mis. `http://127.0.0.1:5500` atau `http://localhost:5500`), lalu bersihkan cache konfigurasi:
   ```bash
   php artisan config:clear
   ```

## Menjalankan Aplikasi

- **Backend**:
  ```bash
  php artisan serve
  ```
  API berjalan di `http://localhost:8000/api`. Pastikan `APP_URL=http://localhost:8000` di `.env`.

- **Frontend**:
  Buka file `frontend/index.html` menggunakan ekstensi **Live Server** di VS Code (`http://127.0.0.1:5500/frontend/index.html` atau `http://127.0.0.1:5500/index.html`).
  Jika alamat backend berbeda, ubah nilai `API_BASE_URL` di `frontend/config.js`.

## Akun Demo

| Role | Email | Password | Keterangan |
| :--- | :--- | :--- | :--- |
| `creator` | `creator@flipplay.test` | `password123` | Tersedia otomatis dari `CreatorSeeder` |
| `user` | `user@flipplay.test` | `password123` | Buat melalui halaman `Register` atau endpoint `POST /api/auth/register` |

## Dokumentasi Endpoint API

Base URL: `http://localhost:8000/api`

| Method | Endpoint | Auth | Role | Deskripsi |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/api/auth/register` | Tidak | Public | Mendaftarkan akun baru (role default `user`) |
| `POST` | `/api/auth/login` | Tidak | Public | Login dan mengembalikan token JWT serta data user |
| `GET` | `/api/media` | Tidak | Public | Menampilkan daftar konten FlipPlay (mendukung `?title=` dan `?page=`) |
| `GET` | `/api/media/{media}` | Tidak | Public | Menampilkan detail satu konten media |
| `GET` | `/api/auth/me` | Ya (Bearer) | `user`, `creator` | Menampilkan profil pengguna yang sedang login |
| `POST` | `/api/auth/logout` | Ya (Bearer) | `user`, `creator` | Mengakhiri sesi login dan melakukan blacklist token JWT |
| `GET` | `/api/collection` | Ya (Bearer) | `user`, `creator` | Menampilkan daftar koleksi pribadi milik user aktif |
| `POST` | `/api/collection` | Ya (Bearer) | `user`, `creator` | Menambahkan media ke koleksi pribadi (`media_id`) |
| `DELETE` | `/api/collection/{media}` | Ya (Bearer) | `user`, `creator` | Menghapus media dari koleksi pribadi |
| `GET` | `/api/creator/media` | Ya (Bearer) | `creator` | Menampilkan daftar konten milik creator yang sedang login (pagination) |
| `POST` | `/api/creator/media` | Ya (Bearer) | `creator` | Menambahkan konten baru (`FormData`, mendukung upload `thumbnail`) |
| `GET` | `/api/creator/media/{media}` | Ya (Bearer) | `creator` | Menampilkan detail konten milik creator sendiri |
| `PATCH` | `/api/creator/media/{media}` | Ya (Bearer) | `creator` | Mengubah konten milik sendiri (gunakan `POST` + `_method=PATCH` untuk `FormData`) |
| `DELETE` | `/api/creator/media/{media}` | Ya (Bearer) | `creator` | Menghapus konten milik sendiri beserta file thumbnail |

## Catatan Pengujian

Import file `FlipPlay_API.postman_collection.json` ke Postman. Request **Login** sudah menyertakan script otomatis untuk menyimpan `token` ke variable koleksi agar langsung dipakai oleh seluruh request protected.
