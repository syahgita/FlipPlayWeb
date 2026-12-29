# FlipPlay — Full-Stack Web App & REST API (Modul 1–6)

FlipPlay adalah platform hiburan digital berbasis web untuk katalog streaming dan bacaan digital (**Anime**, **Drama**, **Manga**, dan **Light Novel**). Proyek ini menggabungkan landing page responsif, The Vibe Grid, REST API Laravel (autentikasi JWT, role-based access `user` & `creator`, Creator Studio CRUD, upload thumbnail, CORS), serta integrasi frontend JavaScript murni berbasis `fetch` dan Vite.

---

## Daftar Fitur yang Telah Diimplementasikan & Cara Penggunaan

1. **Landing Page & The Vibe Grid (`/`)**
   - **Deskripsi:** Halaman utama berisi Hero, Tentang FlipPlay (`#about`), Pilihan Konten (`#konten`), The Vibe Grid (`#vibe-grid`), Kenapa FlipPlay (`#fitur`), dan Form Kontak (`#contact`).
   - **Cara menggunakan:** Buka `http://127.0.0.1:8000/`. Ketik judul pada kolom pencarian atau pilih filter **Jenis** / **Status**, serta klik tombol Aura (**Semua**, **High Energy**, **Melancholy**, **Binge Mode**) untuk menyaring konten secara real-time dari `GET /api/media`.

2. **Autentikasi JWT (`/register`, `/login`, `/api/me`, Logout)**
   - **Deskripsi:** Registrasi akun baru (`user` atau `creator`), login untuk memperoleh JWT token, pengecekan profil aktif, penanganan sesi kedaluwarsa (`401`), dan logout dengan token blacklist.
   - **Cara menggunakan:**
     - Buka `/register` untuk membuat akun baru dan memilih role.
     - Buka `/login` untuk masuk menggunakan email & password; token (`token`) dan role (`userRole`) tersimpan otomatis di `localStorage`.
     - Klik tombol **Logout** di navbar untuk menonaktifkan token di server (`POST /api/auth/logout`) dan menghapus sesi lokal.

3. **Koleksi Pribadi (`/collection`)**
   - **Deskripsi:** Pengguna yang sudah login (`user` maupun `creator`) dapat menyimpan media yang berstatus *Tersedia* ke koleksi pribadinya dan menghapusnya kembali.
   - **Cara menggunakan:** Pada halaman katalog (`/`), klik **`+ Tambah ke Koleksi`** di kartu media. Buka menu **Koleksi Saya** (`/collection`) untuk melihat profil aktif (`/api/me`) dan daftar koleksi Anda.

4. **Role-Based Access & Creator Studio (`/creator-studio`)**
   - **Deskripsi:** Fitur CRUD konten khusus untuk akun dengan role `creator`, terisolasi per pemilik konten (`creator_id`).
   - **Cara menggunakan:**
     - Login sebagai `creator` → menu **Creator Studio** muncul di navbar.
     - Tambah konten baru melalui formulir, lihat daftar **Konten Saya** (dengan pagination), klik **Edit** untuk memperbarui konten, atau klik **Hapus** untuk menghapusnya.
     - Jika halaman `/creator-studio` dibuka tanpa login (`401`) atau oleh role `user` (`403`), route guard akan menampilkan pesan penolakan dan mengalihkan ke `/login`.

5. **Upload File Cover/Thumbnail & URL Publik**
   - **Deskripsi:** Mendukung unggah file gambar saat membuat maupun memperbarui konten menggunakan `FormData` (`POST` + `_method=PATCH` saat update), dengan validasi tipe (`jpg, jpeg, png, webp`) dan ukuran maksimal `2 MB`.
   - **Cara menggunakan:** Di form Creator Studio, pilih gambar pada input **Cover / Thumbnail** lalu simpan. Gambar langsung tampil lewat `thumbnail_url` publik (`http://127.0.0.1:8000/storage/thumbnails/...`) dan dapat dibuka melalui tautan **Buka Gambar Publik ↗** di Creator Studio maupun halaman utama.

---

## Teknologi yang Digunakan
- **Backend:** PHP 8.3+, Laravel 13, `tymon/jwt-auth` (JWT Authentication)
- **Database:** MySQL (lokal via Laragon/XAMPP) / SQLite (automated test)
- **Frontend:** HTML5, Tailwind CSS v4, JavaScript (ES Modules + `fetch` API), Vite
- **Testing & Dokumentasi API:** PHPUnit, Postman Collection

---

## Struktur Folder
```text
demo4/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/CreatorStudioContentController.php  # CRUD konten milik creator + upload
│   │   │   ├── AuthController.php                      # Register, login, me, logout (JWT)
│   │   │   └── MediaController.php                     # Katalog publik & koleksi user
│   │   ├── Middleware/RoleMiddleware.php               # Pembatasan akses berdasarkan role
│   │   ├── Requests/                                   # Form Request Validation (422)
│   │   └── Resources/MediaResource.php                 # Format JSON + thumbnail_url publik
│   └── Models/                                         # User (JWTSubject) & Media
├── config/
│   ├── auth.php                                        # Guard 'api' driver 'jwt'
│   ├── cors.php                                        # CORS via CORS_ALLOWED_ORIGINS
│   ├── filesystems.php                                 # Disk 'public' untuk upload
│   └── jwt.php                                         # Konfigurasi JWT
├── database/
│   ├── migrations/                                     # Skema users, media, media_user, role
│   └── seeders/                                        # Seeder media awal & akun demo
├── postman/
│   ├── FlipPlay-Modul5.postman_collection.json         # Postman Collection pengujian API
│   └── FlipPlay-Local.postman_environment.json         # Environment lokal Postman
├── resources/
│   ├── js/
│   │   ├── config.js                                   # Base URL API terpusat (VITE_API_BASE_URL)
│   │   ├── api.js                                      # Fungsi apiFetch terpusat, token/userRole, handler 401
│   │   ├── ui.js                                       # Navbar berbasis role, sanitasi XSS, helper UI
│   │   ├── app.js                                      # Entry point per halaman
│   │   └── pages/                                      # Modul halaman home, login, register, creator-studio, collection
│   └── views/                                          # Halaman Blade (home, login, register, creator-studio, collection)
├── routes/
│   ├── api.php                                         # Endpoint REST API (/api/*)
│   └── web.php                                         # Route halaman frontend
├── API.md                                              # Dokumentasi lengkap seluruh endpoint API
├── .env.example                                        # Template variabel environment
└── README.md
```

---

## Cara Instalasi

1. **Clone / masuk ke folder project:**
   ```powershell
   cd demo4
   ```
2. **Install dependency backend & frontend:**
   ```powershell
   composer install
   npm install
   ```
3. **Salin file environment dan lengkapi konfigurasi:**
   ```powershell
   Copy-Item .env.example .env
   php artisan key:generate
   php artisan jwt:secret
   ```
4. **Sesuaikan `.env` untuk database lokal dan Base URL frontend:**
   ```env
   APP_URL=http://127.0.0.1:8000

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=flipplay
   DB_USERNAME=root
   DB_PASSWORD=

   VITE_API_BASE_URL=http://127.0.0.1:8000/api
   CORS_ALLOWED_ORIGINS=http://localhost:5173,http://127.0.0.1:5173,http://localhost:3000,http://localhost:8000,http://127.0.0.1:8000
   ```
5. **Jalankan migrasi, seeder, dan storage link:**
   ```powershell
   php artisan migrate --seed
   php artisan storage:link
   ```

---

## Cara Menjalankan

### 1. Build aset frontend (atau jalankan dev server Vite)
- **Mode build statis (cukup sekali atau setelah ubah JS/CSS):**
  ```powershell
  npm run build
  ```
- **Mode development (hot reload Vite):**
  ```powershell
  npm run dev
  ```
### 2. Jalankan server Laravel API & Web
```powershell
php artisan serve
```
Aplikasi dapat diakses melalui `http://127.0.0.1:8000`:
- Halaman Utama (Katalog Publik): `http://127.0.0.1:8000/`
- Register: `http://127.0.0.1:8000/register`
- Login: `http://127.0.0.1:8000/login`
- Koleksi Saya (Protected): `http://127.0.0.1:8000/collection`
- Creator Studio (Role `creator` only): `http://127.0.0.1:8000/creator-studio`

---

## Akun Demo (Hasil Seeder)

| Role | Email | Password | Hak Akses |
| :--- | :--- | :--- | :--- |
| `user` | `user@flipplay.test` | `password123` | Katalog publik & Koleksi Saya (ditolak `403` di Creator Studio) |
| `creator` | `creator@flipplay.test` | `password123` | Katalog publik, Koleksi Saya, & Creator Studio CRUD + Upload |

---

## Dokumentasi Endpoint API

Dokumentasi detail (payload, validasi, dan contoh respons) tersedia di [API.md](API.md). Ringkasan seluruh endpoint:

| Method | Endpoint | Auth | Role | Deskripsi |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/api/auth/register` | Tidak | Public | Mendaftarkan akun baru (`user` atau `creator`) |
| `POST` | `/api/auth/login` | Tidak | Public | Login dengan email & password, mengembalikan token JWT |
| `GET` | `/api/auth/me` | Ya (Bearer) | `user`, `creator` | Mengambil profil pengguna yang sedang login |
| `GET` | `/api/me` | Ya (Bearer) | `user`, `creator` | Alias `/api/auth/me` untuk mengambil profil aktif |
| `POST` | `/api/auth/logout` | Ya (Bearer) | `user`, `creator` | Menonaktifkan token JWT aktif (blacklist) |
| `GET` | `/api/media` | Tidak | Public | Menampilkan daftar katalog media (mendukung `search`, `jenis`, `is_available`) |
| `GET` | `/api/media/{media}` | Tidak | Public | Menampilkan detail satu media berdasarkan ID |
| `POST` | `/api/media` | Ya (Bearer) | `user`, `creator` | Menambahkan media baru ke katalog (mendukung upload `thumbnail`) |
| `PUT/PATCH/POST` | `/api/media/{media}` | Ya (Bearer) | `user`, `creator` | Memperbarui data media (gunakan `POST` + `_method=PUT` untuk upload file) |
| `DELETE` | `/api/media/{media}` | Ya (Bearer) | `user`, `creator` | Menghapus media dari katalog |
| `POST` | `/api/media/{media}/add-to-collection` | Ya (Bearer) | `user`, `creator` | Menambahkan media tersedia ke koleksi user login |
| `DELETE` | `/api/media/{media}/remove-from-collection` | Ya (Bearer) | `user`, `creator` | Menghapus media dari koleksi user login |
| `GET` | `/api/users/{user}/collection` | Ya (Bearer) | Pemilik akun | Melihat daftar koleksi milik user login (`403` untuk user lain) |
| `GET` | `/api/creator-studio/contents` | Ya (Bearer) | `creator` | Menampilkan daftar konten milik creator yang sedang login |
| `POST` | `/api/creator-studio/contents` | Ya (Bearer) | `creator` | Membuat konten baru milik creator beserta upload `thumbnail` |
| `GET` | `/api/creator-studio/contents/{media}` | Ya (Bearer) | `creator` | Menampilkan detail konten milik creator (`404` jika milik creator lain) |
| `PUT/PATCH/POST` | `/api/creator-studio/contents/{media}` | Ya (Bearer) | `creator` | Memperbarui konten milik creator (pakai `POST` + `_method=PUT` untuk file) |
| `DELETE` | `/api/creator-studio/contents/{media}` | Ya (Bearer) | `creator` | Menghapus konten milik creator beserta file thumbnail |

---

## Pengujian

### 1. Postman
1. Import `postman/FlipPlay-Local.postman_environment.json` dan `postman/FlipPlay-Modul5.postman_collection.json`.
2. Pilih environment **FlipPlay Local**.
3. Jalankan urutan skenario: **Auth** (Register / Login User / Login Creator / Me / Logout) → **Public Route** → **Protected Endpoint** (`401`) → **Role-Based Access** (`403`) → **Creator Studio** (CRUD) → **File Upload** (file valid, non-gambar `422`, >2 MB `422`).
4. Untuk request upload file di Postman, pilih file lokal secara manual pada field `thumbnail` (`form-data`).

### 2. Automated Test (PHPUnit)
```powershell
php artisan test --compact
```
*(Jika PHP CLI sistem belum memiliki ekstensi `mbstring`, gunakan PHP dari Laragon/XAMPP).*

---

## Deploy Readiness Checklist
Sebelum deploy ke production (misalnya Railway untuk Laravel & Vercel/static hosting):
1. Set `APP_ENV=production` dan `APP_DEBUG=false`.
2. Generate ulang `APP_KEY` dan `JWT_SECRET` khusus production.
3. Konfigurasikan database production (`DB_*`) dan jalankan `php artisan migrate --force`.
4. Jalankan `php artisan storage:link` dan pasang persistent volume di `/app/storage/app/public` agar file upload tidak hilang saat redeploy.
5. Set `CORS_ALLOWED_ORIGINS` agar mencakup domain frontend production.
6. Set `VITE_API_BASE_URL` ke domain backend production (`https://.../api`) lalu jalankan `npm run build`.
7. Pastikan `.env` tidak ikut ter-commit ke Git (`.gitignore` sudah mengecualikan `.env`).
