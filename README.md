# Health Clinic — PHP Admin Dashboard

Aplikasi web manajemen klinik berbasis **PHP Native** dengan autentikasi berbasis `$_SESSION` dan dashboard admin interaktif.

- **Peran Saya:** Solo Developer — mengerjakan secara mandiri mulai dari perancangan UI halaman login & dashboard admin, alur autentikasi PHP Session, hingga fitur pencarian dan navigasi panel interaktif.

## Fitur Utama
- **Autentikasi Session (`login.php`, `logout.php`)**: Proteksi halaman dashboard (`index.php`), validasi login server-side & client-side, serta tombol *Autofill* akun demo untuk pengujian cepat.
- **Dashboard Interaktif**: Navigasi sidebar untuk panel *Dashboard*, *Patients*, *Appointments*, *Doctors*, *Medicines*, *Reports*, dan *Settings*.
- **Pencarian Real-Time & Notifikasi**: Filter langsung pada daftar aktivitas maupun tabel data, serta dropdown panel notifikasi & pesan.

## Akun Demo
- **Username:** `clinic`
- **Password:** `clinic123`

## Tech Stack
- PHP 8+ (Native Sessions)
- HTML5, CSS3, Vanilla JavaScript
- Font Awesome & Google Fonts (Poppins)

## Menjalankan di Lokal
Pastikan PHP sudah terpasang, lalu jalankan:
```powershell
php -S localhost:8001
```
Kemudian buka `http://localhost:8001/` di browser.
