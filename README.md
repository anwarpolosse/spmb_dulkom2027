# SPMB Digital SMK Ma'arif NU 2 Karanglewas — 2027/2028

Aplikasi PHP + MySQL untuk portal publik, pendaftaran online, cek status, dan dashboard admin.

## Kebutuhan
- PHP 8.0+ (disarankan PHP 8.1/8.2)
- MySQL 5.7+ atau MariaDB 10.4+
- Ekstensi PDO MySQL, Fileinfo, dan session aktif
- Apache/Nginx; `.htaccess` hanya berlaku untuk Apache

## Instalasi lokal (XAMPP)
1. Ekstrak folder `spmb_smkmaarif_2027` ke `htdocs`.
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka phpMyAdmin, impor file `schema.sql`.
4. Periksa `config.php`; sesuaikan `$DB_NAME`, `$DB_USER`, dan `$DB_PASS` jika diperlukan.
5. Pastikan folder `uploads` dapat ditulisi oleh PHP.
6. Buka `http://localhost/spmb_smkmaarif_2027/`.
7. Buat akun admin satu kali melalui `http://localhost/spmb_smkmaarif_2027/admin-setup.php`.
8. Setelah akun admin berhasil dibuat, **hapus `admin-setup.php` dari server**.
9. Login melalui `admin-login.php`.

## Fitur
- Landing page responsif bergaya Gen Z.
- Form pendaftaran dengan validasi dasar dan upload dokumen opsional.
- Nomor pendaftaran otomatis.
- Cek status menggunakan nomor pendaftaran + NISN.
- Dashboard admin, pencarian/filter, verifikasi status dan catatan.
- Ekspor data pendaftar ke CSV yang dapat dibuka di Excel.
- CSRF token, prepared statements, password hashing, validasi MIME dan batas upload.

## Konfigurasi sebelum dipublikasikan
- Ganti nomor WhatsApp contoh `6281234567890` di tabel `settings` (key `whatsapp`) dengan nomor resmi panitia.
- Lengkapi jadwal, persyaratan, jalur seleksi, kuota, biaya, dan kebijakan pendaftaran sesuai keputusan sekolah.
- Perbarui teks pengumuman dan akun media sosial.
- Gunakan HTTPS, password admin kuat, backup database, dan batasi akses admin.
- Sesuaikan kebijakan privasi serta masa retensi data. NIK dan dokumen pribadi harus diakses hanya oleh petugas berwenang.
- Uji alur pendaftaran, upload, status, dan ekspor sebelum digunakan secara resmi.

## Catatan
Ini adalah paket aplikasi dasar siap dipasang dan dikembangkan. Belum terintegrasi dengan WhatsApp API, email/SMS gateway, payment gateway, atau layanan tanda tangan digital. PDF bukti pendaftaran belum otomatis dibuat; pengguna dapat mencetak halaman sukses melalui fitur cetak browser.
