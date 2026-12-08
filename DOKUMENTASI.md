# Sistem Pengaduan Layanan Sekolah

## Cara menjalankan
1. Salin folder `pengaduan_sekolah` ke `htdocs` (XAMPP) atau `www` (Laragon).
2. Nyalakan Apache dan MySQL.
3. Buka phpMyAdmin, menu Import, pilih `database.sql`.
4. Buka http://localhost/pengaduan_sekolah/

Akun contoh (password semua: `123456`): `admin`, `petugas`, `pelapor`.

## Peran dan hak akses
| Peran | Tugas |
|---|---|
| Pelapor | Mengirim pengaduan dan memantau status miliknya |
| Petugas | Melihat semua pengaduan dan mengubah status |
| Admin | Menambah dan mengubah akun |

## Flowchart
```mermaid
flowchart TD
  A([Mulai]) --> B[Login]
  B --> C{Akun benar?}
  C -- Tidak --> B
  C -- Ya, pelapor --> D[Isi pengaduan]
  D --> E[Status Baru]
  E --> F[Petugas memproses]
  F --> G[Status Diproses / Selesai]
  G --> H[Pelapor memantau]
  H --> I([Logout])
```
Admin: Login -> Kelola akun -> Logout.

## Rancangan database
- users: **id** (PK), nama, username, password, role
- categories: **id** (PK), nama_kategori
- complaints: **id** (PK), nomor_pengaduan, user_id (FK users), category_id (FK categories), judul, isi, tanggal, status

Relasi: users 1—N complaints, categories 1—N complaints.

## Sketsa halaman
```
LOGIN               DASHBOARD                 FORM PENGADUAN
[ Username ]        [Judul aplikasi][Keluar]  [ Kategori v ]
[ Password ]        Baru | Diproses | Selesai [ Judul      ]
[ Masuk ]           [ Tabel data ]            [ Isi        ]
                                              [ Kirim      ]
```

## Lembar pengujian (isi setelah dicoba)
| No | Langkah | Hasil yang diharapkan | Berhasil/Belum |
|---|---|---|---|
| 1 | Login dan logout tiap role; coba password salah | Diarahkan sesuai role; yang salah ditolak | |
| 2 | Pelapor mengirim pengaduan | Nomor dan tanggal otomatis | |
| 3 | Pelapor melihat daftar | Status tampil | |
| 4 | Petugas mengubah status | Status berubah di akun pelapor | |
| 5 | Admin menambah dan mengubah akun | Data tersimpan | |
| 6 | Pelapor membuka petugas.php / admin.php | "Akses ditolak" | |
| 7 | Buat pelapor kedua lalu login | Pengaduan pelapor pertama tidak tampil | |
