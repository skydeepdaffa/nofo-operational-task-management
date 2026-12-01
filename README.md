# PT Nofo — Project Terintegrasi (PHP Native + PostgreSQL)

## Isi project
- `dashboard.php`: ringkasan Field Task, status, farmer group, dan penugasan.
- `fieldtask/`: CRUD Field Task dari Keandrea.
- `assignment/`: modul penugasan karyawan dari Muthiah.
- `layout/`, `assets/`: navigasi, CSS, dan JavaScript bersama.
- `config/db.php`: konfigurasi koneksi lokal PostgreSQL.

## Cara memasang di XAMPP
1. Ekstrak folder `nofo_project` ke `C:\xampp\htdocs\`.
2. Buka `config/db.php`, isi `$password` dengan password PostgreSQL lokal pada komputer yang akan menjalankan aplikasi. Jangan membagikan file yang berisi password asli.
3. Pastikan PostgreSQL aktif pada port `5432` dan database `Basdat_Projek3` tersedia.
4. Jalankan Apache di XAMPP. MySQL XAMPP tidak diperlukan karena aplikasi memakai PostgreSQL.
5. Buka `http://localhost/nofo_project/dashboard.php`.

> Jika nama folder project tidak `nofo_project`, ubah `$baseUrl` pada `layout/navbar.php` dan `layout/header.php`, serta link stylesheet pada halaman `fieldtask`.

## Catatan dashboard
- Total Field Task, jumlah per status, kelompok tani, dan karyawan yang mendapat penugasan dihitung langsung dari PostgreSQL.
- Tugas selesai dihitung jika nilai status adalah `Completed`, `Selesai`, atau `Done`. Jika constraint/status dalam database tidak menggunakan nilai tersebut, kartu Tugas Selesai akan menampilkan 0. Sesuaikan daftar status berdasarkan aturan final database sebelum demo.

## Catatan database
File project ini tidak menyertakan dump skema dan data PostgreSQL. Ekspor database `Basdat_Projek3` secara terpisah melalui pgAdmin/DBeaver untuk lampiran pengumpulan.
