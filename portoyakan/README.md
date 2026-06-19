# Portfolio — Ahmad Fathi Yakan

Website portfolio pribadi bertema hitam-kuning minimalis elegan, dwibahasa (ID/EN), multi-page, dibangun dengan **PHP Native** (tanpa database, tanpa Composer).

## Teknologi
- PHP 8+ (native)
- CSS murni (reset + tokens + komponen + halaman)
- Vanilla JavaScript (IntersectionObserver, AJAX form)
- Google Fonts: Space Grotesk, Inter, JetBrains Mono

## Menjalankan secara lokal
```cmd
php -S localhost:8000
```
Lalu buka `http://localhost:8000/` di browser.

> Diperlukan PHP terpasang dan terdaftar di PATH. Cek: `php -v`.

## Struktur
```
index.php        Home
about.php        Profil / Tentang
projects.php     Daftar proyek
contact.php      Kontak + form
404.php          Halaman error
config.php       Bootstrap global (config + i18n)
includes/        header, navbar, footer, functions
lang/            id.php, en.php  (array string UI)
data/            profile.php, projects.php, experiences.php, messages.json (auto)
api/contact.php  Endpoint form (validasi + simpan + email)
assets/          css, js, img
```

## Mengganti konten
- **Teks UI / bahasa:** edit `lang/id.php` dan `lang/en.php`.
- **Bio, kontak, skills, pendidikan:** edit `data/profile.php`.
- **Proyek:** edit `data/projects.php`.
- **Pengalaman organisasi:** edit `data/experiences.php`.
- **Foto/avatar:** ganti `assets/img/avatar.svg` (atau ubah path di `data/profile.php`).
- **Thumbnail proyek:** ganti file di `assets/img/project-*.svg`.

## Dwibahasa
Toggle via navbar (ID/EN). Bahasa disimpan di cookie (30 hari) dan query `?lang=id|en`.
Default: `id`. Tambah string baru di kedua file `lang/` dengan key yang sama.

## Form kontak
Pesan disimpan ke `data/messages.json` (file auto-create; pastikan folder `data/` writable).
Pengiriman email via PHP `mail()` bersifat best-effort — jika host tidak mendukung, pesan tetap tersimpan ke JSON.

## Deploy
- Hosting yang mendukung PHP (cPanel/shared/VPS). Upload semua file ke `public_html`.
- Pastikan folder `data/` writable (chmod 775) agar `messages.json` bisa ditulis.
- (Opsional) `.htaccess` sudah mengatur `ErrorDocument 404`.

## Catatan
Tanpa database. Tanpa framework. Tanpa build step.
