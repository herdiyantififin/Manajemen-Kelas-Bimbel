# Sistem Informasi Manajemen Kelas Bimbingan Belajar

## Deskripsi Proyek

Proyek ini merupakan aplikasi web untuk membantu pengelolaan kegiatan operasional lembaga bimbingan belajar (bimbel). Aplikasi dikembangkan sebagai tugas mata kuliah Sistem Manajemen Basis Data pada Program Studi Sistem Informasi.

Sistem ini mengintegrasikan berbagai data bimbel, mulai dari data pengajar, siswa, paket kelas, jadwal pembelajaran, hingga transaksi ke dalam database yang saling terhubung.

Aplikasi dikembangkan menggunakan PHP, HTML, CSS, Bootstrap, JavaScript, dan MySQL.

## Fitur Aplikasi

- **Manajemen Data Pengajar:** Mengelola informasi dan data pengajar.
- **Manajemen Data Siswa:** Menambahkan, melihat, mengubah, dan menghapus data siswa.
- **Manajemen Paket Bimbel:** Mengelola paket bimbingan belajar yang ditawarkan.
- **Manajemen Kelas:** Melihat informasi kelas dan jumlah siswa yang terdaftar pada setiap paket kelas.
- **Manajemen Jadwal:** Mengelola jadwal pembelajaran serta melihat jadwal mengajar setiap pengajar.
- **Manajemen Transaksi:** Mengelola dan memantau transaksi yang masuk.
- **Manajemen Akun:** Mengelola akun pengguna untuk mengakses sistem.

## Implementasi Basis Data

Proyek ini menerapkan konsep Sistem Manajemen Basis Data melalui pengelolaan data yang saling berelasi menggunakan MySQL.

Beberapa konsep dan fitur database yang diterapkan meliputi:

- **CRUD (Create, Read, Update, Delete):** Pengelolaan data melalui operasi tambah, tampil, ubah, dan hapus.
- **SQL JOIN:** Menggabungkan data dari beberapa tabel untuk menampilkan informasi terkait, seperti jadwal pengajar, data kelas, dan siswa.
- **SQL Trigger:** Mengotomatisasi proses tertentu pada database berdasarkan operasi yang dilakukan.
- **SQL Query:** Mengolah dan menampilkan informasi berdasarkan kebutuhan sistem.
- **Looping:** Mengelola dan menampilkan kumpulan data secara dinamis pada halaman web.

## Teknologi yang Digunakan

- HTML
- CSS
- PHP
- JavaScript
- Bootstrap
- MySQL

## Cara Menjalankan Aplikasi

1. Clone repository ini atau unduh source code.
2. Pindahkan folder proyek ke direktori `htdocs` pada XAMPP.
3. Jalankan Apache dan MySQL melalui XAMPP Control Panel.
4. Buka phpMyAdmin melalui `http://localhost/phpmyadmin`.
5. Buat database sesuai nama yang digunakan pada konfigurasi koneksi.
6. Import file database `.sql` yang tersedia pada repository.
7. Sesuaikan konfigurasi koneksi database pada file PHP.
8. Buka aplikasi melalui browser:

```text
http://localhost/kelasbimbel/
```

## Tujuan Proyek

Proyek ini bertujuan menerapkan konsep perancangan dan pengelolaan basis data relasional ke dalam aplikasi berbasis web, termasuk penggunaan query SQL untuk menghubungkan, mengolah, dan menampilkan data sesuai kebutuhan operasional bimbingan belajar.
