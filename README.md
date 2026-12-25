# Web Service Wilayah: Province, City, dan District

REST API wilayah Indonesia (Laravel 13) untuk mata kuliah Pemrograman Web Service.

- Nama: Emy Yuliastini
- NIM: 24010110068

## Perhitungan Nomor Provinsi

Nomor provinsi = (dua digit terakhir NIM mod 38) + 1

68 mod 38 = 30, lalu 30 + 1 = 31, yaitu **Maluku** (kode wilayah 81).

## Endpoint City

Semua URL diawali `/api` dan dikirim dengan header `Accept: application/json`.
Semua endpoint City dan District wajib memakai token JWT.

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /api/cities | Daftar kota, paginasi 10 per halaman, urut code | 200 |
| GET | /api/provinces/{province}/cities | Daftar kota di satu provinsi | 200 / 404 |
| GET | /api/cities/{city} | Detail kota beserta province | 200 / 404 |
| POST | /api/cities | Tambah kota | 201 / 422 |
| PUT / PATCH | /api/cities/{city} | Ubah kota (PUT lengkap, PATCH sebagian) | 200 / 422 |
| DELETE | /api/cities/{city} | Hapus kota (soft delete), 409 jika masih punya kecamatan | 204 / 409 |
| POST | /api/cities/{id}/restore | Pulihkan kota (admin) | 200 / 404 / 409 |

## Endpoint District

| Method | URL | Keterangan | Status |
|---|---|---|---|
| GET | /api/districts | Daftar kecamatan, paginasi 10 per halaman, urut code | 200 |
| GET | /api/cities/{city}/districts | Daftar kecamatan di satu kota | 200 / 404 |
| GET | /api/districts/{district} | Detail kecamatan beserta city | 200 / 404 |
| POST | /api/districts | Tambah kecamatan | 201 / 422 |
| PUT / PATCH | /api/districts/{district} | Ubah kecamatan (PUT lengkap, PATCH sebagian) | 200 / 422 |
| DELETE | /api/districts/{district} | Hapus kecamatan (soft delete) | 204 |
| POST | /api/districts/{id}/restore | Pulihkan kecamatan (admin) | 200 / 404 / 409 |

## Aturan Penghapusan

- Province yang masih punya City ditolak dengan 409: `Province still has cities.`
- City yang masih punya District ditolak dengan 409: `City still has districts.`

## Cara Menjalankan

```
composer install
copy .env.example .env
php artisan key:generate
php artisan jwt:secret
php artisan migrate:fresh --seed
php artisan serve
```

## Tugas 3: JWT dan Hak Akses

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST/PUT/PATCH/DELETE provinces | 401 | 403 | 403 | boleh |
| POST/PUT/PATCH/DELETE cities, districts | 401 | 403 | boleh | boleh |
| POST restore cities, districts | 401 | 403 | 403 | boleh |

### Restore berhasil (200)

`POST /api/cities/8/restore` dengan token admin

```json
{"data":{"id":8,"province_id":1,"code":"99.98","name":"Kota Contoh","created_at":"2026-12-25T05:28:39.000000Z","updated_at":"2026-12-25T05:30:41.000000Z"}}
```

### Restore ditolak (409)

`POST /api/cities/7/restore` saat provinsinya sudah dihapus

```json
{"message":"Province is deleted."}
```