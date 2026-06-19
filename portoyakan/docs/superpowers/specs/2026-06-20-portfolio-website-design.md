# Portfolio Website Design — Ahmad Fathi Yakan

**Tanggal:** 2026-06-20
**Stack:** Web Static + PHP Native (multi-page dinamis)
**Sumber data:** `cv.pdf` (CV Ahmad Fathi Yakan)
**Referensi visual:** template hitam-kuning (gambar upload user)

---

## 1. Tujuan & Sasaran

Membangun website portfolio pribadi untuk Ahmad Fathi Yakan (mahasiswa IT Telkom University Jakarta, fokus front-end & web design) dengan tema visual hitam-kuning minimalis elegan, dwibahasa (ID/EN), dan multi-page dinamis berbasis PHP Native.

**Kriteria sukses:**
- Desain mencerminkan persona: modern, bersih, profesional muda.
- Konten lengkap diambil dari CV (summary, pendidikan, project, skills, organisasi).
- Dapat dijalankan langsung dengan PHP built-in server, tanpa database.
- Responsif di mobile/tablet/desktop.
- Dapat diganti kontennya dengan mudah (placeholder → aset asli).

---

## 2. Sistem Visual

### 2.1 Palet Warna

| Token CSS | Hex | Penggunaan |
|---|---|---|
| `--bg` | `#0A0A0A` | Background utama (hitam pekat) |
| `--bg-alt` | `#141414` | Section alternatif |
| `--surface` | `#1C1C1C` | Card elevated |
| `--surface-hover` | `#242424` | Hover state card |
| `--border` | `#2A2A2A` | Border halus |
| `--accent` | `#FACC15` | Kuning aksen (CTA, highlight, link) |
| `--accent-hover` | `#E5BD10` | Hover kuning |
| `--accent-soft` | `rgba(250,204,21,0.12)` | Background kuning transparan (hover bg) |
| `--text` | `#F5F5F5` | Teks utama |
| `--muted` | `#A1A1AA` | Teks sekunder/meta |
| `--danger` | `#EF4444` | Error state form |
| `--success` | `#22C55E` | Success state form |

### 2.2 Tipografi

- **Display/Heading:** Space Grotesk (700, 500) — modern, geometric. Sizes: H1 3.5rem→clamp, H2 2rem, H3 1.5rem.
- **Body:** Inter (400, 500) — readability tinggi. Body 1rem/1.6.
- **Mono:** JetBrains Mono (400) — untuk kode, tag teknologi, label mono.

Di-load via Google Fonts di `<head>`, dengan `font-display: swap`. Fallback stack: `system-ui, -apple-system, Segoe UI, Roboto, sans-serif` (untuk body & heading), `ui-monospace, monospace` (untuk mono).

### 2.3 Spacing & Layout

- Max-width kontainer: 1200px, margin auto.
- Padding horizontal: 24px (mobile) → 48px (tablet) → 80px (desktop).
- Grid dasar: 12-kolom, gap 24px.
- Border radius: 8px (button), 12px (card), 16px (section besar).
- Banyak white-space; section padding vertikal 96-120px desktop.

### 2.4 Komponen Visual Kunci

- **Accent line/garis kuning tipis** (2px) sebagai pemisah section & underline nama.
- **Skill chip:** badge outline kuning `border: 1px solid var(--accent)`, padding 6px 14px, font mono 0.8rem.
- **Project card:** background `--surface`, hover lift `translateY(-4px)` + accent border reveal kiri.
- **Button primary:** bg kuning, text hitam, weight 600. Secondary: outline kuning, text kuning.
- **Decorative:** titik/grid halus sebagai background texture (opacity rendah), tidak berlebihan.

---

## 3. Arsitektur & Struktur File (Opsi A — Multi-page)

```
portoyakan/
├── index.php              # Home
├── about.php              # About / profil
├── projects.php           # Projects
├── contact.php            # Contact + form handler
├── 404.php                # Halaman error
├── config.php             # Konfigurasi global (site info, base URL)
├── lang/
│   ├── id.php             # Array $t bahasa Indonesia
│   └── en.php             # Array $t bahasa English
├── includes/
│   ├── header.php         # <head>, navbar, Open Graph, font preload
│   ├── footer.php         # Footer, <script> global
│   ├── navbar.php         # Navbar sticky + language toggle
│   └── functions.php      # Helper: i18n, escaping, active link, data profile
├── api/
│   └── contact.php        # Endpoint form submit (JSON in/out, simpan messages.json)
├── data/
│   ├── projects.php       # Array data project (dari CV)
│   ├── experiences.php    # Array organisasi (dari CV)
│   └── messages.json      # Penyimpanan pesan kontak (auto-create, writable)
├── assets/
│   ├── css/
│   │   ├── reset.css      # CSS reset modern
│   │   ├── base.css       # Variables, typography, layout utility
│   │   ├── components.css # Button, card, chip, navbar, footer
│   │   └── pages.css      # Style spesifik per halaman
│   ├── js/
│   │   ├── main.js        # Navbar scroll, mobile menu, smooth scroll, IntersectionObserver fade-in
│   │   ├── i18n.js        # Toggle bahasa (update URL ?lang=, set cookie)
│   │   └── contact.js     # Validasi form + submit ke api/contact.php
│   └── img/
│       ├── favicon.svg
│       ├── og-image.svg   # Open Graph image (geometris hitam-kuning)
│       ├── avatar.svg     # Placeholder avatar (inisial AFY atau ilustrasi)
│       └── project-*.svg  # Thumbnail placeholder per project
├── .htaccess              # ErrorDocument 404, pretty URL (opsional)
└── README.md              # Cara run, edit konten, deploy
```

### 3.1 Konvensi PHP

- Tiap halaman (`index.php`, dll.) meng-`require_once 'config.php'` + `includes/functions.php` + `lang/{lang}.php` di atas, lalu set `$page` (key) & `$t`, lalu `include 'includes/header.php'`, render body, `include 'includes/footer.php'`.
- Semua output teks user-controlled di-escape via `e()` helper (wrapper `htmlspecialchars`).
- Data project/experience di-`return` dari file array (mis. `data/projects.php` mengembalikan array asosiatif).

### 3.2 Sistem Dwibahasa (i18n)

- Bahasa ditentukan via: `?lang=en` query → simpan `$_COOKIE['lang']` (30 hari) → default `id`.
- Validasi: hanya `id`/`en`; nilai lain → fallback `id`.
- Semua string UI berasal dari array `$t` di `lang/id.php` & `lang/en.php`.
- Toggle di navbar: link ke URL yang sama dengan param `?lang=X` (server-side render ulang), no-JS friendly.
- Data konten panjang (bio, project description) juga disimpan dwibahasa di file data (key `id`/`en`).

---

## 4. Halaman & Konten (dari CV)

### 4.1 Home (`index.php`)

**Hero:**
- Eyebrow: "Front-End Developer & Web Designer" (mono, kuning, uppercase, letter-spacing).
- H1: "Ahmad Fathi Yakan" (Space Grotesk 700, besar, dengan accent line).
- Tagline (dari CV summary, versi pendek): mahasiswa IT Telkom University Jakarta dengan minat web design & front-end development.
- CTA: "Lihat Karya" (primary → /projects.php), "Hubungi Saya" (secondary → /contact.php).
- Avatar placeholder di samping/foto (geometris hitam-kuning, inisial AFY).

**Section "Tentang Singkat":** 2-3 kalimat bio + link "Selengkapnya →" ke about.

**Section "Highlight Skills":** grid skill chips (HTML & CSS, Laravel, UI Design, JavaScript, Responsive Web Design).

**Section "Featured Projects":** 2 kartu (GudangGo, Sistem Reservasi Restaurant) + "Lihat Semua →".

**Section "CTA bawah":** ajakan kontak dengan tombol.

### 4.2 About (`about.php`)

- **Bio lengkap:** summary dari CV (versi dwibahasa).
- **Pendidikan:** Telkom University Jakarta — Bachelor of Information Technology, 2023–Present, GPA 3.82.
- **Pengalaman Organisasi:**
  - Member — Google Developer on Campus Telkom University Jakarta (2023).
  - Operator (Event & Technical Support) — Google Developer Groups on Campus, April 2025 (workshop "Artificial Intelligence From Zero to Hero").
- **Soft Skills:** Problem Solving, Collaboration & Teamwork, Adaptability, Detail-Oriented.

### 4.3 Projects (`projects.php`)

Grid kartu:
1. **GudangGo — Warehouse Management System** (Sep 2025)
   - Front-end interface untuk sistem warehouse berbasis web, responsif & user-friendly.
   - Fitur: product management, stock tracking, order processing.
   - Kolaborasi backend (Laravel & MySQL) + testing.
   - Tech: HTML & CSS, Laravel.
2. **Sistem Reservasi Restaurant** (OOP Project, Sep 2025)
   - Aplikasi Java berbasis OOP, logika terstruktur & modular.
   - Testing & debugging untuk fungsionalitas.

Setiap kartu: judul, tanggal, deskripsi, tech chips, link placeholder "Detail" (bisa di-extend nanti).

### 4.4 Contact (`contact.php`)

- Info kontak: +62 852 1789 1697, afynimationdary@gmail.com, Kembangan, Jakarta Barat.
- Form: Nama, Email, Subjek, Pesan.
- Validasi client-side (`contact.js`) + server-side (`api/contact.php`).
- Handler: simpan ke `data/messages.json` (append, JSON validated), kirim email via `mail()` jika terkonfigurasi (fallback: skip dengan log).
- Feedback: pesan sukses/error inline (tidak pindah halaman, AJAX).

### 4.5 404 (`404.php`)

Halaman error bertema: pesan "Halaman tidak ditemukan", tombol kembali ke Home.

---

## 5. Komponen Lintas-Halaman

### 5.1 Navbar (`includes/navbar.php`)

- Sticky top, background `--bg` dengan border-bottom halus; saat scroll tambahkan backdrop blur + shadow halus (via `main.js` toggle class `is-scrolled`).
- Logo: "AFY" dengan dot kuning (`AFY.`) → link ke `/`.
- Menu: Home, About, Projects, Contact (active link di-highlight kuning + accent underline).
- Language toggle: "ID / EN" (current = kuning bold).
- Mobile: hamburger (animasi ke X), menu slide-down.

### 5.2 Footer (`includes/footer.php`)

- Kiri: © 2026 Ahmad Fathi Yakan.
- Tengah: quick links.
- Kanan: social links (Email, GitHub placeholder, dst.) — icon SVG inline.
- Background `--bg-alt`, border-top halus.

---

## 6. Interaksi & Animasi (CSS + vanilla JS, ringan)

- **Fade-in on scroll:** `IntersectionObserver` menambah class `.is-visible` ke elemen `.reveal` (opacity 0→1, translateY 16px→0), staggered via `--delay`.
- **Smooth scroll:** untuk anchor di halaman yang sama (CSS `scroll-behavior: smooth` + JS fallback).
- **Navbar scrolled state:** tambah class saat `window.scrollY > 10`.
- **Mobile menu toggle:** `aria-expanded`, close on link click, close on Escape.
- **Project card hover:** lift + accent border reveal (CSS transition).
- **Button hover:** bg shift + slight scale.
- **Form:** real-time validation feedback, submit loading state.
- **Reduced motion:** `@media (prefers-reduced-motion: reduce)` → nonaktifkan animasi.

Tidak ada library animasi eksternal (tanpa AOS/GSAP). Hanya CSS transitions + ~150 baris JS total.

---

## 7. Responsif & Breakpoints

Mobile-first. Breakpoint:
- **< 640px (mobile):** 1 kolom, hamburger menu, padding 24px, H1 clamp ke ~2.2rem.
- **640–1024px (tablet):** grid 2 kolom untuk cards/skills, padding 48px.
- **> 1024px (desktop):** grid 3-4 kolom, padding 80px, hero 2-kolom.

---

## 8. SEO & Aksesibilitas

- **Per-halaman:** `<title>`, `<meta description>`, canonical URL, Open Graph (`og:title`, `og:description`, `og:image`), Twitter card.
- **HTML semantik:** `<header>`, `<nav>`, `<main>`, `<section>`, `<article>`, `<footer>`, heading hierarchy benar (1 H1 per halaman).
- **Aksesibilitas:**
  - Kontras teks ≥ AA (kuning `#FACC15` di hitam = rasio tinggi, OK).
  - `:focus-visible` outline kuning di semua interactive.
  - `alt` di semua gambar, `aria-label` di icon-only link.
  - `lang` attribute di `<html>` diubah sesuai bahasa aktif.
  - Form: `<label>` terhubung, `aria-invalid`, error message terhubung via `aria-describedby`.

---

## 9. Data Konten (sumber: CV)

Akan dimodelkan sebagai struktur terstruktur dwibahasa di `lang/` & `data/`. Ringkasan field kunci:

- **profile:** name, role, tagline{id,en}, email, phone, location, summary{id,en}, gpa, education{id,en}, avatar (placeholder path).
- **skills:** [HTML & CSS, Laravel, UI Design, Basic JavaScript, Responsive Web Design].
- **soft_skills:** [Problem Solving, Collaboration & Teamwork, Adaptability, Detail-Oriented].
- **projects:** [{title, date, description{id,en}, bullets{id,en}[], tech[]}, ...] (2 item).
- **experiences:** [{role, org, period, bullets{id,en}[]}, ...] (2 item).

---

## 10. Catatan Implementasi

- **Run local:** `php -S localhost:8000` di root project, buka `http://localhost:8000/`.
- **Tanpa database:** semua data di file PHP array & `messages.json`. Tidak butuh Composer/DB.
- **Email:** `mail()` PHP — jika host tidak support, log & tetap simpan ke JSON (form tetap "berhasil" dari sisi UX dengan catatan di README).
- **Placeholder aset:** SVG generatif hitam-kuning (avatar inisial AFY, thumbnail project geometris). User ganti dengan foto asli nanti di `assets/img/`.
- **.htaccess:** `ErrorDocument 404 /404.php` + opsi pretty URL (non-essential).

---

## 11. Yang TIDAK Termasuk (Out of Scope — YAGNI)

- Tidak ada CMS/admin panel edit konten.
- Tidak ada database/MySQL.
- Tidak ada blog/news.
- Tidak ada integrasi pihak ketiga (Google Analytics, Disqus) — kecuali user minta.
- Tidak ada framework CSS/JS eksternal (Bootstrap/Tailwind/jQuery) — pure custom CSS + vanilla JS.
- Tidak ada animasi library berat (AOS/GSAP/Three.js).
- Tidak ada multi-role/auth.
