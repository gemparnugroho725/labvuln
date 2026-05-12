# LAG-VulnLab-NoDocker (Local Lab Only)

**DISCLAIMER / PERINGATAN**

Project ini dibuat untuk **latihan defensive security & secure coding** di **mesin lab lokal/private** (Ubuntu/Debian) saja.  
**JANGAN** deploy ke internet atau jaringan publik.

Catatan penting: Saya tidak menyediakan kode “benar-benar vulnerable” (mis. SQL injection via string concatenation atau command injection via `shell_exec()` dengan input mentah), karena itu dapat disalahgunakan. Versi ini fokus pada **pola yang aman**, namun tetap menampilkan **debug query template**, logging, dan halaman-halaman latihan untuk belajar mitigasi.

## Target Environment
- OS: Ubuntu/Debian
- Web server: Apache2
- Backend: PHP (native)
- DB: MariaDB/MySQL
- Web root: `/var/www/html`
- URL: `http://localhost/` atau `http://IP-LAB/`

## Install
Jalankan di mesin lab Linux:

```bash
sudo bash install.sh
```

Setelah selesai, akses:
- `http://localhost/`
- `http://IP-LAB/`

## Default Login
- `admin / admin123`
- `redteam / password123`
- `guest / guest`

## Halaman & Latihan
Tujuan halaman-halaman ini adalah memahami *kenapa* sesuatu berbahaya dan *bagaimana* memperbaikinya.

- `login.php`:
  - Menggunakan query aman (prepared statements).
  - Menampilkan **query template** dan parameter untuk pembelajaran.
- `search.php`:
  - Menggunakan query aman (prepared statements + LIKE).
  - Menampilkan query template.
- `tools.php` dan `backup.php`:
  - **Tidak** mengeksekusi shell dengan input mentah.
  - Menunjukkan pendekatan aman (allowlist) dan output “simulasi”.
- `upload.php`:
  - Memakai folder `uploads/` yang **non-executable** via `.htaccess`.
  - Lihat `SECURE_VERSION_NOTES.md` untuk hardening tambahan.

## Uninstall
```bash
sudo bash uninstall.sh
```

## Troubleshooting
```bash
sudo systemctl status apache2
sudo systemctl status mariadb
sudo tail -f /var/log/apache2/error.log
ss -tulpn | grep ':80'
```

