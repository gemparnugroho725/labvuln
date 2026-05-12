# Secure Version Notes (How To Harden)

Dokumen ini menjelaskan perbaikan yang seharusnya dilakukan pada aplikasi web agar aman. Versi project ini **sudah mengarah ke praktik aman**, namun poin-poin berikut tetap relevan sebagai checklist hardening.

## SQL Injection
- Gunakan **prepared statements / parameterized query** (PDO atau mysqli prepared).
- Jangan pernah membuat query dengan string concatenation dari input user.
- Batasi error detail yang ditampilkan ke user (gunakan logging server-side).

## Command Injection
- Hindari menjalankan shell (mis. `shell_exec`, `system`, `exec`, backticks) dengan input mentah.
- Jika memang perlu menjalankan program:
  - Validasi input ketat (format IP/hostname).
  - Terapkan **allowlist** karakter/pola.
  - Panggil binary langsung tanpa shell (hindari `sh -c`).
  - Terapkan timeouts dan batas output.

## File Upload
- Validasi ekstensi **dan** MIME type (server-side).
- Batasi ukuran file, rate limit, dan jumlah file.
- Gunakan nama file acak (random filename) dan simpan metadata terpisah.
- Simpan upload di folder **non-executable** (contoh `.htaccess` pada Apache) dan idealnya di luar web root.

## Password Storage
- Simpan password dengan `password_hash()` (bcrypt/argon2 tergantung PHP).
- Verifikasi dengan `password_verify()`.
- Jangan simpan plaintext password di database.

## Session Hardening
- Set cookie flags:
  - `session.cookie_httponly=1`
  - `session.cookie_secure=1` (jika HTTPS)
  - `session.cookie_samesite=Lax` atau `Strict`
- Regenerate session id setelah login (`session_regenerate_id(true)`).
- Implement logout yang benar (`session_destroy()` + cookie invalidation).

