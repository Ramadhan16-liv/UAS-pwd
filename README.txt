SAMARINDAFEST - FINAL PROJECT PEMROGRAMAN WEB DASAR

TEKNOLOGI
- HTML5, CSS3 (file CSS awal dipertahankan), JavaScript
- PHP Native dengan MySQLi
- Database: samarindafest

CARA MENJALANKAN DI XAMPP
1. Ekstrak folder samarindafest ke C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka http://localhost/phpmyadmin
4. Pilih menu Import, lalu impor file database/samarindafest.sql.
   File SQL membuat database dan mengisi 3 contoh konser.
5. Periksa config/koneksi.php. Default XAMPP: user root dan password kosong.
6. Buka http://localhost/samarindafest/buat_admin.php
7. Buat akun admin dengan email sendiri dan password minimal 8 karakter.
8. Setelah akun berhasil dibuat, HAPUS file buat_admin.php demi keamanan.
9. Visitor: http://localhost/samarindafest/
10. Admin: http://localhost/samarindafest/admin/login.php

FITUR VISITOR
- Beranda
- Jadwal konser dari database
- Form pemesanan tiket; harga dihitung ulang oleh PHP
- Form kontak yang menyimpan pesan ke database
- Tidak perlu login

FITUR ADMIN
- Login/logout menggunakan session dan password_verify
- Dashboard ringkasan data
- CRUD konser (tambah, tampil, ubah, hapus)
- Mengaktifkan/nonaktifkan konser
- Melihat pemesanan dan mengubah status
- Melihat pesan visitor dan menandai pesan sudah dibaca

STRUKTUR
config/       koneksi database
includes/     fungsi umum, header, footer
assets/css/   CSS awal
assets/js/    JavaScript kalkulasi estimasi
database/     file SQL
admin/        halaman khusus administrator

CATATAN
- Password admin disimpan dalam bentuk hash, bukan plaintext.
- Query input menggunakan prepared statements.
- Halaman admin memeriksa session.
- Penghapusan konser dibatasi oleh relasi database: konser yang sudah memiliki pemesanan tidak dapat dihapus agar riwayat pesanan tetap aman.
- Data pemesanan berstatus "menunggu" sampai admin mengubah statusnya.
