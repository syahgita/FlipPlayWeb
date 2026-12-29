# Dokumentasi API FlipPlay

Base URL lokal: `http://127.0.0.1:8000/api`  
Header umum untuk endpoint terproteksi:
- `Accept: application/json`
- `Authorization: Bearer <jwt_token>`

---

## Ringkasan Seluruh Endpoint

| Method | Endpoint | Auth | Role | Deskripsi |
| :--- | :--- | :--- | :--- | :--- |
| `POST` | `/api/auth/register` | Tidak | Public | Registrasi akun baru (`user` atau `creator`) |
| `POST` | `/api/auth/login` | Tidak | Public | Login dan mendapatkan JWT access token |
| `GET` | `/api/auth/me` | Ya (Bearer) | `user`, `creator` | Mengambil profil pengguna aktif |
| `GET` | `/api/me` | Ya (Bearer) | `user`, `creator` | Alias `/api/auth/me` |
| `POST` | `/api/auth/logout` | Ya (Bearer) | `user`, `creator` | Logout dan invalidate JWT token |
| `GET` | `/api/media` | Tidak | Public | Mengambil katalog media (query: `search`, `jenis`, `is_available`) |
| `GET` | `/api/media/{media}` | Tidak | Public | Mengambil detail media |
| `POST` | `/api/media` | Ya (Bearer) | `user`, `creator` | Menambah media baru (+ opsional upload `thumbnail`) |
| `PUT/PATCH/POST` | `/api/media/{media}` | Ya (Bearer) | `user`, `creator` | Mengubah media (+ opsional upload `thumbnail` via `POST` + `_method=PUT`) |
| `DELETE` | `/api/media/{media}` | Ya (Bearer) | `user`, `creator` | Menghapus media |
| `POST` | `/api/media/{media}/add-to-collection` | Ya (Bearer) | `user`, `creator` | Menambah media ke koleksi pribadi user |
| `DELETE` | `/api/media/{media}/remove-from-collection` | Ya (Bearer) | `user`, `creator` | Menghapus media dari koleksi pribadi user |
| `GET` | `/api/users/{user}/collection` | Ya (Bearer) | Pemilik akun | Melihat daftar koleksi pribadi milik user |
| `GET` | `/api/creator-studio/contents` | Ya (Bearer) | `creator` | Melihat daftar konten milik creator login |
| `POST` | `/api/creator-studio/contents` | Ya (Bearer) | `creator` | Membuat konten baru milik creator (+ upload `thumbnail`) |
| `GET` | `/api/creator-studio/contents/{media}` | Ya (Bearer) | `creator` | Melihat detail konten milik creator |
| `PUT/PATCH/POST` | `/api/creator-studio/contents/{media}` | Ya (Bearer) | `creator` | Mengubah konten milik creator (+ upload `thumbnail` via `POST` + `_method=PUT`) |
| `DELETE` | `/api/creator-studio/contents/{media}` | Ya (Bearer) | `creator` | Menghapus konten milik creator |

---

## Detail Request & Response

### 1. Authentication

#### `POST /api/auth/register` (Public)
Body JSON:
```json
{
  "name": "Creator Demo",
  "email": "creatorbaru@flipplay.test",
  "password": "password123",
  "role": "creator"
}
```
- `role` opsional (`user` atau `creator`, default `user`).
- Respons `201 Created`:
```json
{
  "message": "Registrasi berhasil.",
  "user": {
    "id": 3,
    "name": "Creator Demo",
    "email": "creatorbaru@flipplay.test",
    "role": "creator"
  }
}
```

#### `POST /api/auth/login` (Public)
Body JSON:
```json
{
  "email": "creator@flipplay.test",
  "password": "password123"
}
```
- Respons `200 OK`:
```json
{
  "message": "Login berhasil.",
  "user": {
    "id": 2,
    "name": "Demo Creator",
    "email": "creator@flipplay.test",
    "role": "creator"
  },
  "token": "<jwt_token>",
  "token_type": "bearer",
  "expires_in": 3600
}
```
- Respons `401 Unauthorized`: `{"message": "Email atau password salah."}`

#### `GET /api/me` atau `GET /api/auth/me` (Protected — Bearer)
- Respons `200 OK`: `{"user": {"id": 2, "name": "Demo Creator", "email": "creator@flipplay.test", "role": "creator"}}`
- Respons `401 Unauthorized`: `{"message": "Unauthenticated."}`

#### `POST /api/auth/logout` (Protected — Bearer)
- Respons `200 OK`: `{"message": "Logout berhasil."}`

---

### 2. Katalog Publik & Koleksi User

#### `GET /api/media` (Public)
Query params opsional: `search`, `jenis`, `is_available` (`1` atau `0`).
- Respons `200 OK`: daftar media dalam key `data` dengan `thumbnail_url` publik (`http://127.0.0.1:8000/storage/thumbnails/...`).

#### `POST /api/media/{media}/add-to-collection` (Protected — Bearer)
- Respons `200 OK`: detail media dengan daftar `users`.
- Respons `409 Conflict`: `{"message": "Media tidak tersedia di library."}`
- Respons `400 Bad Request`: `{"message": "Media sudah ada dalam koleksi pengguna ini."}`

#### `GET /api/users/{user}/collection` (Protected — Bearer, Pemilik Akun)
- Respons `200 OK`: daftar media koleksi user.
- Respons `403 Forbidden`: `{"message": "Forbidden: hanya bisa melihat koleksi sendiri."}`

---

### 3. Creator Studio (Protected — Bearer + Role `creator`)

Semua endpoint `/api/creator-studio/*` mengembalikan:
- `401 Unauthorized` jika tidak membawa token valid.
- `403 Forbidden` (`{"message": "Forbidden: role tidak diizinkan"}`) jika user memiliki role selain `creator`.

#### `POST /api/creator-studio/contents`
Menggunakan `multipart/form-data` (`FormData`):
- `judul` (required, string, max 255, unique)
- `jenis` (required, string, max 100)
- `genre` (required, string, max 100)
- `deskripsi`, `episodes`, `score` (`0..10`), `country`, `chapters`, `volumes`, `is_available` (`1`/`0`)
- `thumbnail` (nullable, file gambar `jpg, jpeg, png, webp`, maksimal `2048` KB / 2 MB)

#### `POST /api/creator-studio/contents/{media}` (Update dengan `_method=PUT`)
Gunakan method `POST` + field `_method=PUT` saat mengirim `multipart/form-data` agar file `thumbnail` terbaca oleh PHP/Laravel.
- Respons `404 Not Found` jika konten bukan milik creator yang login.
- Respons `422 Unprocessable Entity` jika validasi gagal (termasuk tipe/ukuran file `thumbnail`).
