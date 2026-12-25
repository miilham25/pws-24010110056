# PWS - Tugas 1 & 2

Nama: Muhamad Ilham Maulana
NIM: 24010110056

## Perhitungan Nomor Provinsi

Dua digit terakhir NIM: 56
56 mod 38 = 18
18 + 1 = 19
Provinsi nomor 19: Nusa Tenggara Timur (kode 53)

## Endpoint

### City

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/cities | Daftar kota, 10 per halaman, urut kode |
| GET | /api/provinces/{province}/cities | Kota dalam satu provinsi |
| GET | /api/cities/{city} | Detail kota + provinsi |
| POST | /api/cities | Tambah kota |
| PUT/PATCH | /api/cities/{city} | Ubah kota |
| DELETE | /api/cities/{city} | Hapus (409 jika masih punya kecamatan) |

### District

| Method | URL | Keterangan |
|---|---|---|
| GET | /api/districts | Daftar kecamatan, 10 per halaman, urut kode |
| GET | /api/cities/{city}/districts | Kecamatan dalam satu kota |
| GET | /api/districts/{district} | Detail kecamatan + kota |
| POST | /api/districts | Tambah kecamatan |
| PUT/PATCH | /api/districts/{district} | Ubah kecamatan |
| DELETE | /api/districts/{district} | Hapus kecamatan |


## Tugas 3: Mengamankan API Wilayah dengan JWT dan Hak Akses

### Tabel Hak Akses

| Endpoint | Tanpa token | user | operator | admin |
|---|---|---|---|---|
| GET semua endpoint provinces, cities, districts | 401 | 200 | 200 | 200 |
| POST, PUT, PATCH, DELETE /api/provinces | 401 | 403 | 403 | boleh |
| POST, PUT, PATCH, DELETE /api/cities dan /api/districts | 401 | 403 | boleh | boleh |
| POST /api/cities/{id}/restore dan /api/districts/{id}/restore | 401 | 403 | 403 | boleh |

### Contoh Respons Restore

- **200** — `POST http://127.0.0.1:8000/api/cities/{id}/restore` (token admin):
```json
{ "data": { "id": 5, "province_id": 1, "code": "99.99", "name": "Kota Uji" } }
```

- **409** — `POST http://127.0.0.1:8000/api/cities/{id}/restore` (token admin, provinsi masih terhapus):
```json
{ "message": "Province is deleted." }
```