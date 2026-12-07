# TugasKu

Aplikasi web untuk mahasiswa mencatat dan melacak tugas yang diberikan. Input tugas dari mata kuliah yang diberikan dosen,  deadline dan prioritas pengerjaannya. Tugas dapat dipantau untuk melihat mana yang sudah selesai, yang belum selesai, yang terlambat, dan yang diterima walau terlambat.

- Nama: Allesandro Giovanny Suawa
- NIM: 22210130

## Fitur

- **Akun pengguna**: daftar, login, dan logout. Data tiap pengguna terpisah, tugas orang lain tidak dapat dibuka.
    - Akun 1, Email: admin@blog.test
             Pass : password
    - Akun 2, Email : member@blog.test
             Pass : password
- **Kelola tugas**: tambah, ubah, dan hapus tugas.
  - Wajib: input mata kuliah, judul, deadline, prioritas.
  - Opsional: input nama dosen, keterangan.
- **Lampiran**: 1 dokumen (PDF/DOC/DOCX, maks. 5 MB) dan hingga 3 foto/screenshot (maks. 2 MB per foto) untuk mengingat isi tugas. File disimpan privat dan hanya bisa dibuka pemiliknya.
- **Beranda**
  - Kartu statistik: Total, Belum selesai, Terlambat, Selesai, Diterima.
  - Tugas dikelompokkan per mata kuliah.
  - Filter berdasarkan status, mata kuliah, dan deadline.
- **Status tugas**
  - Belum selesai (abu-abu), Terlambat (merah), Selesai (hijau).
  - Diterima (kuning): tugas yang terlambat tetapi sudah diselesaikan.
  - Tombol Selesai langsung di kartu tugas, bisa dibatalkan.
- **Hitung mundur**: mulai 3 hari sebelum deadline, lalu hari dan jam, jam dan menit, hingga menit. Diperbarui otomatis per detik.
- **Prioritas**: Tinggi (merah), Sedang (kuning), Rendah (biru).
- **Daftar Tugas**: tabel semua tugas dengan filter prioritas.

## Teknologi

Laravel 12, Laravel Fortify, MySQL, Tailwind CSS 4, FlyonUI, Alpine.js, Vite.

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

Buat database kosong bernama `db_tugasku` di MySQL, lalu pastikan `.env` berisi:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_tugasku
DB_USERNAME=root
DB_PASSWORD=
```

Lanjutkan:

```bash
php artisan migrate
```

Jalankan di dua terminal:

```bash
npm run dev
```
```bash
php artisan serve
```

Buka `http://127.0.0.1:8000`, daftar akun baru, lalu mulai menambahkan tugas.

## Struktur penting

| Lokasi | Isi |
|---|---|
| `app/Models/Assignment.php` | Model tugas: status, warna, dan logika terlambat/diterima |
| `app/Http/Controllers/AssignmentController.php` | CRUD tugas, tombol selesai, lampiran |
| `app/Http/Controllers/DashboardController.php` | Statistik, pengelompokan, dan filter beranda |
| `resources/views/` | Tampilan (layout, beranda, form, detail tugas) |
| `resources/js/app.js` | Hitung mundur dengan Alpine.js |
| `routes/web.php` | Daftar route | 