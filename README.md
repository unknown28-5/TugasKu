# TugasKu

Aplikasi web untuk mahasiswa mencatat dan melacak tugas kuliah. Pengguna mencatat tugas dari tiap mata kuliah beserta deadline dan prioritasnya, lalu memantau mana yang belum selesai, terlambat, sudah selesai, atau diterima meski terlambat.

Dibuat untuk tugas mata kuliah Framework Programming.

- Nama: Allesandro Giovanny Suawa
- NIM: 22210130

## Akun

Terdapat 2 akun yang telah dibuat untuk uji coba

| Akun | Email | Password |
|---|---|---|
| 1 | admin@blog.test | password |
| 2 | member@blog.test | password |

Pengguna bisa mendaftar sendiri lewat halaman Daftar.

## Fitur

- **Akun pengguna**: daftar, login, dan logout. Halaman **Akun Saya** untuk mengubah nama panggilan, email, dan password. Data tiap pengguna terpisah, tugas dan lampiran milik orang lain tidak bisa dibuka.
- **Beranda**
  - Kartu ringkasan: Total, Belum selesai, Terlambat, Selesai, Diterima. Kartunya bisa diklik untuk memfilter.
  - Tugas dikelompokkan per mata kuliah.
  - Filter berdasarkan status, mata kuliah, dan deadline.
  - Tiap kartu menampilkan hitung mundur, prioritas, tombol **Selesai/Batal**, ikon mata (pratinjau lampiran), dan ikon panah (detail tugas).
- **Daftar Tugas**: tabel semua tugas dengan filter prioritas, kolom lampiran dengan pratinjau, tombol selesai, detail, **edit**, dan **hapus** (dengan konfirmasi). Edit dan hapus hanya ada di halaman ini.
- **Data tugas**
  - Wajib: mata kuliah, judul, deadline, prioritas.
  - Opsional: nama dosen, keterangan.
  - Mata kuliah cukup diketik, dengan saran otomatis dari yang pernah diisi.
- **Lampiran**: 1 dokumen (PDF/DOC/DOCX, maks. 5 MB) dan hingga 3 foto/screenshot (JPG/PNG/WEBP, maks. 6 MB per foto) untuk mengingat isi tugas. File disimpan privat dan hanya bisa dibuka pemiliknya.
- **Pratinjau lampiran**: ikon mata menampilkan foto pertama dan halaman pertama dokumen tanpa membuka halaman edit. Pratinjau dokumen hanya untuk PDF. File DOC/DOCX tetap bisa dibuka lewat tombol **Buka dokumen**.
- **Status tugas**

  | Status | Arti | Warna |
  |---|---|---|
  | Belum selesai | belum dikerjakan, deadline belum lewat | abu-abu |
  | Terlambat | belum dikerjakan, deadline sudah lewat | merah |
  | Selesai | selesai sebelum deadline | hijau |
  | Diterima | selesai setelah deadline | kuning |

  Warna ini tampil sebagai garis tepi kartu di Beranda.
- **Hitung mundur**: mulai 3 hari sebelum deadline ("Sisa 2 hari 5 jam"), lalu jam dan menit, hingga menit saja. Setelah lewat tampil "Terlambat ...". Diperbarui otomatis setiap 15 detik tanpa refresh halaman.
- **Prioritas**: Tinggi (merah), Sedang (kuning), Rendah (biru), ditandai titik berwarna di kartu.

## Teknologi

Laravel 12, Laravel Fortify, MySQL, Tailwind CSS 4, FlyonUI, Alpine.js, PDF.js (`pdfjs-dist`), Vite.

## Cara menjalankan

Syarat: PHP 8.2+, Composer, Node.js 20+, dan MySQL (misalnya lewat Laragon atau XAMPP).

```bash
git clone https://github.com/USERNAME/TugasKu.git
cd TugasKu

composer install
npm install

copy .env.example .env
php artisan key:generate
```

Di Mac/Linux, ganti `copy` dengan `cp`.

Buat database kosong bernama `db_tugasku` di MySQL (misalnya lewat phpMyAdmin). Pengaturan di `.env.example` sudah mengarah ke MySQL lokal dengan user `root` tanpa password. Ubah di `.env` bila berbeda.

```bash
php artisan migrate --seed
```

Perintah itu membuat semua tabel, dua akun demo, dan beberapa contoh tugas.

Jalankan di dua terminal:

```bash
npm run dev
```
```bash
php artisan serve
```

Buka `http://127.0.0.1:8000` lalu masuk dengan akun demo.

### Batas unggahan

Satu tugas bisa berisi 1 dokumen (5 MB) dan 3 foto (6 MB), total sekitar 23 MB per pengiriman. Pastikan di `php.ini`:

```ini
upload_max_filesize = 10M
post_max_size = 30M
```

Jika batasnya lebih kecil, unggahan gagal dan formulir kembali dengan semua kolom tertulis "wajib diisi". Setelah mengubah `php.ini`, jalankan ulang `php artisan serve`.

## Struktur penting

| Lokasi | Isi |
|---|---|
| `app/Models/Assignment.php` | Model tugas: status, warna, logika terlambat/diterima, data pratinjau |
| `app/Http/Controllers/AssignmentController.php` | CRUD tugas, tombol selesai, lampiran |
| `app/Http/Controllers/DashboardController.php` | Statistik, pengelompokan, dan filter beranda |
| `app/Http/Controllers/ProfileController.php` | Halaman Akun Saya |
| `database/seeders/DatabaseSeeder.php` | Akun demo dan contoh tugas |
| `resources/views/` | Tampilan (layout, beranda, daftar tugas, form, detail, akun) |
| `resources/views/components/` | Komponen: ikon, tombol pratinjau, tombol detail, jendela pratinjau, konfirmasi hapus |
| `resources/js/app.js` | Hitung mundur dan pratinjau lampiran (Alpine.js, PDF.js) |
| `routes/web.php` | Daftar route |