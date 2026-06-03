# MAPALA — Website UKM Mahasiswa Pencinta Alam

Website sistem informasi pendaftaran anggota UKM MAPALA berbasis PHP Native + Tailwind CSS + MySQL.

---

## Cara Instalasi

### 1. Persiapan
- XAMPP / Laragon / WAMP (PHP 7.4+, MySQL 5.7+)
- Browser modern

### 2. Setup Database
1. Buka **phpMyAdmin**
2. Import file `database.sql` yang ada di root folder proyek
3. Database `mapala_db` akan terbuat otomatis beserta tabel `users` dan akun admin default.

### 3. Setup Project
1. Copy folder `mapala/` ke direktori:
   - XAMPP: `C:/xampp/htdocs/mapala/`
   - Laragon: `C:/laragon/www/mapala/`
2. (Opsional) Edit `includes/db.php` jika username/password MySQL berbeda dari default.

### 4. Akses Website
- **Website Publik:** `http://localhost/mapala/`
- **Admin Panel:** `http://localhost/mapala/admin/login.php`

---

## Akun Default Admin
| Username | Password  |
|----------|-----------|
| admin    | password  |

> **Penting:** Ganti password admin setelah instalasi pertama!

---

## Struktur Folder
```
mapala/
├── admin/              # Panel admin (terproteksi)
│   ├── index.php       # Dashboard admin
│   ├── users.php       # CRUD data anggota
│   ├── login.php       # Login admin
│   ├── logout.php      # Proses logout
│   ├── auth.php        # Guard autentikasi
│   ├── admin_header.php
│   └── admin_footer.php
├── pages/              # Halaman publik
│   ├── tentang.php
│   └── pendaftaran.php
├── includes/           # File pendukung
│   ├── db.php          # Koneksi database
│   ├── header.php      # Navbar + head HTML
│   └── footer.php      # Footer HTML
├── database.sql        # Script setup database
├── index.php           # Halaman utama (Beranda)
└── README.md           # Panduan ini
```

---

## Fitur
- **Publik:** Beranda, Tentang, Formulir Pendaftaran
- **Admin:** Login, Dashboard statistik, CRUD anggota, filter & pencarian, ubah status (pending/diterima/ditolak)
- Responsif di desktop, tablet, dan mobile
- Tema "Hijau" khas UKM alam
- Keamanan: bcrypt password, prepared statements, session guard

---

## Tech Stack
| Layer    | Teknologi         |
|----------|-------------------|
| Backend  | PHP Native        |
| Frontend | Tailwind CSS CDN  |
| Database | MySQL             |
| Font     | Bebas Neue, Outfit (Google Fonts) |
