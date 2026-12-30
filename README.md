# Sistem Kemitraan Orang Tua dan Sekolah

Project UAS Mata Kuliah Pemrograman Web.

## 1. Deskripsi

Sistem Kemitraan Orang Tua dan Sekolah adalah aplikasi web untuk
membantu administrator mengelola data peserta didik dan menyediakan
sarana bagi orang tua untuk memberikan penilaian serta masukan terhadap
layanan sekolah.

Aplikasi memiliki dua peran: - **Admin**: mengelola data siswa dan
memantau jumlah respons survei. - **Orang tua**: masuk menggunakan NISN
siswa dan nomor HP orang tua, melihat dashboard, serta mengisi survei
kemitraan.

## 2. Fitur

-   Login administrator menggunakan username dan password.
-   Login orang tua menggunakan NISN dan nomor HP orang tua.
-   CRUD data siswa: tambah, lihat, ubah, dan hapus.
-   Pencarian data siswa berdasarkan NISN, nama, atau kelas.
-   Pagination daftar siswa, dengan batas 8 data per halaman.
-   Survei orang tua berisi enam pernyataan dengan skala 1--4 dan kolom
    saran.
-   Pembatasan akses halaman administrasi untuk administrator.

## 3. Teknologi

-   PHP Native
-   PHP OOP dan struktur modular
-   MySQL/MariaDB
-   PDO untuk koneksi database
-   Apache dan `.htaccess` untuk routing
-   Bootstrap 5 untuk antarmuka responsif

## 4. Persyaratan

-   Windows atau sistem operasi yang mendukung Apache dan PHP.
-   XAMPP dengan Apache, PHP, dan MySQL/MariaDB.
-   Browser modern.
-   phpMyAdmin untuk mengimpor database.

## 5. Instalasi Lokal

1.  Salin atau ekstrak folder aplikasi ke
    `C:/xampp/htdocs/uas_kemitraan_orangtua/`.
2.  Buka XAMPP Control Panel.
3.  Jalankan **Apache** dan **MySQL**.
4.  Buka `http://localhost/phpmyadmin/`.
5.  Buat database sesuai nama database yang digunakan pada file SQL
    proyek.
6.  Pilih database tersebut, lalu impor file SQL proyek (file
    `database.sql` atau file database yang disediakan bersama aplikasi).
7.  Buka `config/database.php`.
8.  Sesuaikan host, nama database, username, dan password MySQL dengan
    konfigurasi lokal. Pada instalasi XAMPP standar, username biasanya
    `root` dan password biasanya kosong, kecuali telah diubah.
9.  Pastikan modul Apache `mod_rewrite` aktif dan direktori aplikasi
    mengizinkan penggunaan `.htaccess` (`AllowOverride All`).
10. Buka aplikasi melalui:

`http://localhost/uas_kemitraan_orangtua/`

> Nama database dan nama file SQL harus mengikuti file yang benar-benar
> ada di paket aplikasi. Jangan mengganti nama database secara acak;
> samakan dengan konfigurasi koneksi.

## 6. Akun Pengujian Lokal

**Administrator** - Username: `admin` - Password: `password`

**Orang tua contoh** - NISN: `0098765432` - Nomor HP: `081234567890`

Akun di atas adalah akun demonstrasi lokal. Jangan gunakan kredensial
tersebut untuk aplikasi publik. Ganti password administrator dan data
contoh sebelum deployment.

## 7. Alur Penggunaan

### Admin

1.  Masuk melalui halaman login dengan mode Admin.
2.  Buka Dashboard untuk melihat ringkasan data siswa dan respons
    survei.
3.  Buka menu Data Siswa.
4.  Tambahkan, ubah, atau hapus data siswa.
5.  Gunakan kotak pencarian untuk memfilter NISN, nama, atau kelas.
6.  Periksa halaman berikutnya untuk menguji pagination apabila jumlah
    data melebihi 8.

### Orang tua

1.  Buka halaman login dan pilih mode Orang Tua.
2.  Masukkan NISN siswa dan nomor HP orang tua yang terdaftar.
3.  Buka menu Isi Survei.
4.  Berikan penilaian pada enam pernyataan dengan skala 1 sampai 4.
5.  Isi saran apabila tersedia, lalu kirim jawaban.
6.  Pastikan aplikasi menampilkan notifikasi bahwa jawaban berhasil
    disimpan.

## 8. Struktur Aplikasi

Aplikasi disusun secara modular. Secara umum, bagian-bagiannya meliputi:

-   `app/` --- komponen inti aplikasi, controller, dan model.
-   `config/` --- konfigurasi aplikasi dan koneksi database.
-   `assets/` --- file pendukung tampilan seperti CSS, JavaScript, dan
    gambar.
-   `index.php` --- titik masuk aplikasi.
-   `.htaccess` --- aturan routing Apache.
-   File SQL --- struktur tabel dan data awal database.

Nama dan lokasi file di atas perlu disesuaikan dengan struktur aktual
folder proyek yang diserahkan. Pertahankan struktur asli aplikasi;
jangan memindahkan file hanya agar sama dengan contoh README ini.

## 9. Pengujian

Skenario pengujian yang dilakukan: - Login administrator. - Login orang
tua. - Menambah data siswa. - Mengubah data siswa. - Menghapus data
siswa setelah konfirmasi. - Mencari siswa berdasarkan NISN, nama, atau
kelas. - Menguji pagination dengan jumlah data lebih dari 8. - Mengirim
survei orang tua dan memeriksa kenaikan jumlah respons pada dashboard.

Tambahkan screenshot aktual untuk setiap skenario pada dokumentasi PDF
dan/atau folder `screenshots/` di repository. Jangan menyatakan
pagination lintas halaman berhasil apabila belum diuji dengan lebih dari
8 data.

## 10. Dokumentasi dan Pengumpulan

Lengkapi sebelum pengumpulan: - Nama, NIM, dan kelas pada dokumentasi
PDF. - Screenshot aktual seluruh fungsi. - Screenshot pagination lebih
dari 8 data. - Link repository GitHub. - Link video demonstrasi YouTube
dengan durasi maksimal 10 menit. - Link demo hosting jika aplikasi
dipublikasikan.

## 11. Keamanan

-   Jangan mengunggah password database, token, atau rahasia lain ke
    repository publik.
-   Jangan mengunggah data pribadi siswa atau nomor HP orang tua yang
    sebenarnya.
-   Gunakan data dummy untuk demonstrasi publik.
-   Ganti password default administrator sebelum aplikasi
    dipublikasikan.
-   Pastikan file konfigurasi rahasia tidak ikut di-commit.

## 12. Identitas

Nama: Siti Azka Ikrima
NIM: 312510315
Kelas: I251C
Mata kuliah: Pemrograman Web
