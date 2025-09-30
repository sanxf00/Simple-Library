# Simple-Library Books API

Proyek ini adalah REST API sederhana untuk mengelola data buku menggunakan **Laravel 12**.

## Fitur
- `GET /books` → List semua buku
- `POST /books` → Tambah buku baru
- `GET /books/{id}` → Detail buku berdasarkan ID
- `PUT /books/{id}` → Update buku berdasarkan ID
- `DELETE /books/{id}` → Hapus buku berdasarkan ID

## Cara Menjalankan Project

### 1. Clone Repository
```bash
git clone https://github.com/username/nama-project.git
cd nama-project
```

### 2. Install Dependency
Pastikan sudah menginstal [Composer](https://getcomposer.org/).
```bash
composer install
```

### 3. Copy File `.env`
```bash
cp .env.example .env
```
Atau di Windows:
```bash
copy .env.example .env
```

### 4. Generate Key
```bash
php artisan key:generate
```

### 5. Konfigurasi Database
- Buka file `.env`
- Atur konfigurasi database sesuai environment kamu, contoh:
  ```
  DB_DATABASE=laravel_books
  DB_USERNAME=root
  DB_PASSWORD=
  ```

### 6. Migrasi Database
```bash
php artisan migrate
```

### 7. Jalankan Server
```bash
php artisan serve
```
API akan tersedia di:  
👉 `http://127.0.0.1:8000/books`

---

## 🧪 Contoh Request API

### GET semua buku
```http
GET /books
```

### Tambah buku
```http
POST /ooks
Content-Type: application/json

{
  "title": "Laravel for Beginner",
  "author": "Fitriani",
  "year": 2025
}
```

### Detail buku
```http
GET /books/1
```

### Update buku
```http
PUT /books/1
Content-Type: application/json

{
  "title": "Laravel for Beginner - Revised",
  "author": "Fitriani",
  "year": 2026
}
```

### Hapus buku
```http
DELETE /books/1
```

---

## 📌 Catatan
- Gunakan **Postman / Thunder Client / cURL** untuk menguji endpoint `POST`, `PUT`, dan `DELETE`.
- Endpoint `GET` bisa langsung dibuka di browser.
