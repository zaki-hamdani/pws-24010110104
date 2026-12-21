# Tugas 1 dan 2

REST API Wilayah: Province, City, dan District.
Tugas 1 & 2 Pemrograman Web Service.

## Identitas

- Nama: **Muhammad Zakki Hamdani**
- NIM: **24010110104**

## Perhitungan Nomor Provinsi

Rumus: nomor provinsi = (dua digit terakhir NIM mod 38) + 1

- NIM: 24010110104
- Dua digit terakhir: 04
- 4 mod 38 = 4
- Nomor provinsi = 4 + 1 = **5**, yaitu **Jambi** (kode wilayah Kemendagri 15)

## Data Seeder

- Provinsi: Jambi (`JAMBI`)
- Kota/kabupaten (4): Kabupaten Batang Hari (15.04), Kabupaten Muaro Jambi (15.05), Kota Jambi (15.71), Kota Sungai Penuh (15.72)
- Kecamatan: 2 untuk setiap kota/kabupaten (total 8)

## Daftar Endpoint

Semua URL diawali `/api` dan dikirim dengan header `Accept: application/json`.

### Endpoint City

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /cities | Daftar kota, paginasi 10 per halaman, urut berdasarkan `code` | 200 |
| GET | /provinces/{province}/cities | Daftar kota di satu provinsi, paginasi dan urutan sama. Provinsi tidak ada: 404 | 200 / 404 |
| GET | /cities/{city} | Detail kota beserta data induknya ( province ) | 200 / 404 |
| POST | /cities | Tambah kota | 201 / 422 |
| PUT / PATCH | /cities/{city} | PUT wajib lengkap, PATCH boleh sebagian (seperti Province) | 200 / 422 |
| DELETE | /cities/{city} | Hapus kota (soft delete) | 204 / 409 |

Kota yang masih punya kecamatan tidak bisa dihapus: `409 City still has districts.`

### Endpoint District

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /districts | Daftar kecamatan, paginasi 10 per halaman, berdasarkan urut `code` | 200 |
| GET | /cities/{city}/districts | Daftar kecamatan di satu kota, paginasi dan urutan sama. Kota tidak ada: 404 | 200 / 404 |
| GET | /districts/{district} | Detail kecamatan beserta data induknya ( city ) | 200 / 404 |
| POST | /districts | Tambah kecamatan | 201 / 422 |
| PUT / PATCH | /districts/{district} | PUT wajib lengkap, PATCH boleh sebagian (seperti Province) | 200 / 422 |
| DELETE | /districts/{district} | Hapus kecamatan (soft delete) | 204 |

## Bukti Uji Postman

### Endpoint City

### GET /api/cities (200)
![GET cities](images/cities.png)

### GET /api/provinces/{province}/cities (200)
![GET cities](images/province-3-cities.png)

### GET /api/cities/{city} (200)
![GET cities](images/cities-3.png)

### POST /api/cities (201)
![GET cities](images/post-cities.png)

### PUT /api/cities/{city} (200)
![GET cities](images/put-cities-3.png)

### PUT /api/cities/{city} (204)
![GET cities](images/delete-cities.png)

### Endpoint District

### GET /api/district (200)
![GET cities](images/districts.png)

### GET /api/cities/{city}/districts (200)
![GET cities](images/cities-1-districts.png)

### GET /api/districts/{district} (200)
![GET cities](images/districts-1.png)

### POST /api/districts (201)
![GET cities](images/post-district.png)

### PUT /api/districts/{district} (200)
![GET cities](images/put-district.png)

### POST /api/districts/{district} (204)
![GET cities](images/delete-districts.png)


# Tugas 3: JWT dan Hak Akses

### Akun uji

| Email | Password | Role |
|---|---|---|
| admin@example.com | admin123 | admin |
| operator@example.com | operator123 | operator |
| user@example.com | user123 | user |

### Tabel hak akses

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET semua endpoint provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE /api/provinces | 401 | 403 | 403 | boleh |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts | 401 | 403 | boleh | boleh |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401 | 403 | 403 | boleh |

Gate yang dipakai: `manage-provinces` (admin), `manage-regions` (admin dan operator), `restore-regions` (admin).

### Restore

| Keadaan | Status | Respons |
|---|---|---|
| Tanpa token / token tidak valid | 401 | `Unauthenticated.` |
| Token user atau operator | 403 | `This action is unauthorized.` |
| ID tidak ada, atau datanya tidak sedang terhapus | 404 | `Data not found.` |
| City yang provinsinya sudah dihapus | 409 | `Province is deleted.` |
| District yang kotanya sudah dihapus | 409 | `City is deleted.` |

**Contoh restore berhasil** (`POST /api/cities/6/restore`, token admin), status 200:
![GET cities](images/restore-city-admin.png)

## Hasil Uji

### GET /api/cities (401 - tanpa token)
![GET cities](images/cities-tanpa-token.png)

### GET /api/cities/1/districts (200 - akun user)
![GET cities](images/cities-1-districts-token.png)

### POST /api/cities (403)
![GET cities](images/post-cities-.png)

### POST /api/cities (201 - operator)
![GET cities](images/post-cities-operator.png)

### POST /api/cities (201 - operator)
![GET cities](images/delete-cities-operator.png)

### POST /api/provinces (403 - operator)
![GET cities](images/post-provinces-operator.png)

### POST /api/cities/5/restore (403 - operator)
![GET cities](images/restore-city-operator.png)

### POST /api/cities/5/restore (200 - admin)
![GET cities](images/restore-city-admin.png)

### POST /api/cities/5/restore (200 - admin)
![GET cities](images/restore-lagi.png)

### POST /api/provinces (201 - admin)
![GET cities](images/post-province-admin.png)

### POST /api/cities/4 (201 - admin)
![GET cities](images/cities-4-admin.png)

### POST /api/cities/6 (204 - admin)
![GET cities](images/delete-cities-admin.png)

### POST /api/provinces/4 (409 - admin)
![GET cities](images/delete-province-city-ada.png)






