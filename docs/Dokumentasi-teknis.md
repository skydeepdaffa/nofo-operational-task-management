# Dokumentasi Teknis Singkat — PT Nofo

## Teknologi
- PHP Native melalui Apache XAMPP.
- PostgreSQL sebagai DBMS.
- PDO PostgreSQL untuk query parameterized.
- HTML, CSS, dan JavaScript untuk antarmuka.

## Modul dan tabel

| Modul | Tabel utama | Fungsi |
|---|---|---|
| Dashboard | `fieldtask`, `farmergroup`, `mengerjakan` | Ringkasan total tugas, status, kelompok tani, dan karyawan terlibat |
| Field Task | `fieldtask`, `farmergroup` | Create, Read, Update, Delete Field Task; nama kelompok tani ditampilkan dengan JOIN |
| Penugasan Karyawan | `mengerjakan`, `employee`, `fieldtask`, `farmergroup` | Menampilkan, menambahkan, dan membatalkan penugasan |

## Aturan bisnis pada modul Assignment
Berdasarkan kode modul Assignment yang diserahkan, aplikasi memeriksa: (1) karyawan tidak boleh ditugaskan dua kali pada Field Task yang sama; (2) maksimal 3 staf untuk satu Field Task; dan (3) maksimal 4 Field Task aktif per karyawan.

## Alur navigasi
1. `dashboard.php` sebagai halaman awal/ringkasan.
2. Menu Field Task membuka `fieldtask/index.php`.
3. Menu Penugasan Karyawan membuka `assignment/index.php`.

## Catatan angka tugas selesai
Dashboard menghitung status `Completed`, `Selesai`, atau `Done` sebagai tugas selesai. Periksa nilai yang diizinkan oleh CHECK constraint `fieldtask_status_check` di database. Jika nilai status final berbeda, sesuaikan kondisi pada `dashboard.php`. Jangan mengubah constraint tanpa memeriksa rancangan Fase 3 terlebih dahulu.


# DOKUMENTASI TEKNIS
## Nofo Operational Task Management System
**Proyek Basis Data – Fase 4 | PT Nofo**

### 1. Deskripsi Sistem

Nofo Operational Task Management System merupakan aplikasi berbasis web yang dirancang untuk membantu pengelolaan tugas lapangan (*Field Task Management*) dan pembagian tugas karyawan pada PT Nofo. Sistem ini mendukung pencatatan tugas, pemantauan status dan prioritas pekerjaan, serta pengelolaan penugasan karyawan pada setiap tugas lapangan.

Aplikasi dikembangkan menggunakan database PostgreSQL yang merupakan hasil implementasi perancangan basis data pada Fase 3. Pada Fase 4, database tersebut diintegrasikan dengan aplikasi web menggunakan PHP agar pengelolaan data dapat dilakukan melalui antarmuka yang lebih mudah digunakan.

### 2. Proses Bisnis

Proses bisnis utama yang diimplementasikan adalah pengelolaan Field Task dan penugasan karyawan. Alur prosesnya meliputi:

1. Pengelolaan Field Task: Pengguna dapat menambahkan tugas lapangan dengan mengisi informasi berupa Task ID, kelompok tani, jenis tugas, deskripsi, lokasi, tanggal penugasan, tanggal selesai, status, dan prioritas.
2. Pemantauan Field Task: Pengguna dapat melihat daftar tugas lapangan beserta informasi kelompok tani, jadwal, status, dan prioritas pekerjaan.
3. Penugasan Karyawan: Pengguna dapat menghubungkan karyawan dengan Field Task melalui tabel `mengerjakan`.
4. Validasi Penugasan: Sistem mencegah penggunaan Task ID yang sudah terdaftar dan mencegah karyawan yang sama ditugaskan lebih dari satu kali pada Field Task yang sama.
5. Pemantauan Operasional: Dashboard menyajikan ringkasan jumlah tugas, status pekerjaan, kelompok tani, karyawan yang terlibat, serta rasio penyelesaian tugas.

### 3. Teknologi yang Digunakan

| Komponen | Teknologi |
|---|---|
| Backend | PHP Native 8.3 |
| Web Server | Apache (XAMPP) |
| DBMS | PostgreSQL 18.6 |
| Koneksi Database | PDO PostgreSQL |
| Frontend | HTML, CSS, JavaScript |
| Pengelolaan Database | DBeaver |
| Code Editor | Visual Studio Code |

Database menggunakan schema `public` dengan 13 tabel, yaitu `employee`, `fieldagronomist`, `logisticsofficer`, `assigned_to`, `farmergroup`, `fieldtask`, `mengerjakan`, `b2bclient`, `purchaseorder`, `transactionarchive`, `documentrevision`, `task_po`, dan `po_dokumen`.

Struktur database dilengkapi dengan Primary Key, Foreign Key, UNIQUE, NOT NULL, dan CHECK constraint untuk menjaga integritas data. Selain itu, terdapat view `v_beban_kerja` yang digunakan untuk menyajikan informasi beban kerja karyawan.

### 4. Fitur Aplikasi

A. Dashboard

Dashboard merupakan halaman utama yang menyajikan ringkasan informasi operasional, meliputi:
- Total Field Task.
- Jumlah tugas berdasarkan status.
- Jumlah tugas yang telah selesai.
- Jumlah kelompok tani.
- Jumlah karyawan yang terlibat dalam penugasan.
- Grafik distribusi status Field Task.
- Rasio penyelesaian tugas.
- Daftar Field Task terbaru.

Data pada dashboard diperoleh secara langsung dari database PostgreSQL dan diperbarui mengikuti perubahan data.

B. Field Task Management (CRUD)

Modul Field Task menyediakan empat operasi utama:
- Create: Menambahkan data tugas lapangan baru.
- Read: Menampilkan daftar tugas lapangan beserta informasi terkait.
- Update: Mengubah informasi tugas, termasuk status dan prioritas.
- Delete: Menghapus data tugas lapangan yang tidak diperlukan dengan memperhatikan relasi antartabel.

Status Field Task yang tersedia adalah `Assigned`, `On Field`, `Pending Review`, dan `Completed`.

C. Penugasan Karyawan (Assignment)

Modul Assignment digunakan untuk mengelola hubungan antara karyawan dan Field Task melalui tabel `mengerjakan`. Fitur yang tersedia meliputi:
- Menampilkan daftar penugasan karyawan.
- Menambahkan karyawan ke suatu Field Task.
- Mencegah penugasan ganda pada tugas yang sama.
- Membatalkan penugasan karyawan.

Informasi penugasan ditampilkan bersama identitas karyawan, jenis tugas, kelompok tani, lokasi, jadwal, dan status pekerjaan.

### 5. Hasil Pengujian Sistem

Pengujian dilakukan secara langsung melalui aplikasi web lokal untuk memastikan fungsi utama berjalan sesuai kebutuhan.

| No. | Pengujian | Hasil |
|---|---|---|
| 1 | Koneksi PHP ke PostgreSQL | Berhasil |
| 2 | Create Field Task | Berhasil |
| 3 | Read Field Task | Berhasil |
| 4 | Update Field Task | Berhasil |
| 5 | Delete Field Task | Berhasil |
| 6 | Validasi Task ID duplikat | Berhasil ditolak |
| 7 | Create Assignment | Berhasil |
| 8 | Validasi Assignment duplikat | Berhasil ditolak |
| 9 | Delete Assignment | Berhasil |
| 10 | Tampilan dan pembaruan Dashboard | Berhasil |
| 11 | Navigasi ant halaman | Berhasil |

Hasil pengujian menunjukkan bahwa fungsi utama pengelolaan Field Task, penugasan karyawan, dan dashboard dapat dijalankan melalui aplikasi web.

### 6. Cara Menjalankan Aplikasi

1. Pastikan PostgreSQL aktif dan database `Basdat_Projek3` telah tersedia beserta seluruh tabel dan data.
2. Letakkan folder `nofo_project` di dalam direktori `C:\xampp\htdocs\`.
3. Buka file `config/db.php`, kemudian sesuaikan konfigurasi host, port, nama database, username, dan password PostgreSQL dengan pengaturan lokal.
4. Pastikan ekstensi PHP `pdo_pgsql` telah aktif pada XAMPP.
5. Jalankan Apache melalui XAMPP Control Panel. Modul MySQL tidak perlu dijalankan karena aplikasi menggunakan PostgreSQL.
6. Buka browser dan akses alamat berikut:

   `http://localhost/nofo_project/dashboard.php`

7. Gunakan menu Dashboard, Field Task, dan Penugasan Karyawan untuk mengakses fitur aplikasi.

---