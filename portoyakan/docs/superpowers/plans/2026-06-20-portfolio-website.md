# Portfolio Website Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Build a multi-page, bilingual (ID/EN) personal portfolio website for Ahmad Fathi Yakan using PHP Native, with a black-yellow minimalist-elegant theme and data sourced from his CV.

**Architecture:** Multi-page PHP (index/about/projects/contact/404) sharing includes (header/navbar/footer) and an i18n layer (`lang/id.php`, `lang/en.php` via `$t` array). All content lives in PHP array files (no database). Vanilla CSS + JS only.

**Tech Stack:** PHP 8+ (native, no Composer), custom CSS (reset/base/components/pages), vanilla JavaScript (IntersectionObserver, mobile menu, form AJAX), Google Fonts (Space Grotesk, Inter, JetBrains Mono).

---

## File Structure

```
portoyakan/
├── index.php              # Home page
├── about.php              # About / profile
├── projects.php           # Projects grid
├── contact.php            # Contact info + form
├── 404.php                # Error page
├── config.php             # Global config (site info, base path, lang bootstrap)
├── lang/
│   ├── id.php             # $t array (Indonesian)
│   └── en.php             # $t array (English)
├── includes/
│   ├── header.php         # <head>, navbar, OG tags
│   ├── footer.php         # Footer + global <script>
│   ├── navbar.php         # Sticky navbar + lang toggle
│   └── functions.php      # Helpers: e(), t(), active(), get_projects(), etc.
├── api/
│   └── contact.php        # POST endpoint: validate + save messages.json
├── data/
│   ├── profile.php        # Profile data (name, contact, summary{id,en})
│   ├── projects.php       # Project list (id, title, date, desc{id,en}, tech[])
│   └── experiences.php    # Org experience list
├── assets/
│   ├── css/
│   │   ├── reset.css
│   │   ├── base.css       # Variables (:root), typography, container, utilities
│   │   ├── components.css # Buttons, cards, chips, navbar, footer, forms
│   │   └── pages.css      # Page-specific styles
│   ├── js/
│   │   ├── main.js        # Navbar scroll, mobile menu, reveal observer
│   │   ├── i18n.js        # Lang toggle (cookie + redirect)
│   │   └── contact.js     # Form validation + AJAX submit
│   └── img/
│       ├── favicon.svg
│       ├── og-image.svg
│       ├── avatar.svg
│       ├── project-gudanggo.svg
│       └── project-reservasi.svg
├── data/messages.json     # Auto-created on first submission (writable dir)
├── .htaccess              # ErrorDocument 404
└── README.md              # Run + edit + deploy instructions
```

**File responsibilities:**
- `config.php`: defines `SITE_NAME`, `BASE_URL`, current `$lang`, requires functions + lang files. Single entry bootstrap.
- `includes/functions.php`: pure helper functions only (no I/O except reading data arrays). Testable.
- `lang/*.php`: returns/defines `$t` associative array. UI strings only.
- `data/*.php`: `return [...]` arrays. Content separated from presentation.
- `assets/css/*`: split by concern (reset / tokens+typography / components / pages). Smaller files = easier edits.
- `assets/js/*`: one concern each. No bundler; plain `<script>` tags.

---

## Task 1: Project scaffold + config bootstrap

**Files:**
- Create: `config.php`
- Create: `includes/functions.php` (initial helpers)
- Create: `lang/id.php`, `lang/en.php` (initial)
- Create: directory structure

- [ ] **Step 1: Create directory structure**

Run (Windows cmd):
```cmd
cd /d "C:\Users\sangh\OneDrive\Documents\Project\portoyakan"
mkdir lang includes api data assets\css assets\js assets\img
```

- [ ] **Step 2: Write `includes/functions.php`**

```php
<?php
// Helper functions. No side effects, no I/O (except data array reads).

if (!defined('SITE_NAME')) {
    http_response_code(500);
    exit('Config not loaded.');
}

/** HTML-escape a value for output. */
function e($value): string {
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Translate a key. Supports dot notation: t('nav.home').
 * Falls back to the key itself if missing (makes missing strings obvious).
 */
function t(string $key, array $vars = []): string {
    global $t;
    $value = $t;
    foreach (explode('.', $key) as $segment) {
        if (!is_array($value) || !array_key_exists($segment, $value)) {
            return $key;
        }
        $value = $value[$segment];
    }
    $str = is_string($value) ? $value : $key;
    foreach ($vars as $k => $v) {
        $str = str_replace('{' . $k . '}', (string) $v, $str);
    }
    return $str;
}

/** Resolve current language ('id' or 'en'). Query > cookie > default. */
function resolve_lang(): string {
    $allowed = ['id', 'en'];
    if (isset($_GET['lang']) && in_array($_GET['lang'], $allowed, true)) {
        setcookie('lang', $_GET['lang'], [
            'expires' => time() + 60 * 60 * 24 * 30,
            'path' => '/',
            'httponly' => true,
            'samesite' => 'Lax',
        ]);
        return $_GET['lang'];
    }
    if (isset($_COOKIE['lang']) && in_array($_COOKIE['lang'], $allowed, true)) {
        return $_COOKIE['lang'];
    }
    return 'id';
}

/** Other-language code for the toggle link. */
function other_lang(): string {
    global $lang;
    return $lang === 'id' ? 'en' : 'id';
}

/** Return 'active' if $page matches current $page (for nav highlighting). */
function active(string $page): string {
    global $page;
    return ($page === $page) && $page === $GLOBALS['page'] ? 'active' : '';
}

/** Build a URL preserving the current language param. */
function url(string $path = ''): string {
    global $lang;
    $base = defined('BASE_URL') ? BASE_URL : '/';
    return rtrim($base, '/') . '/' . ltrim($path, '/');
}

/** Build a language-switch URL for the current page. */
function lang_switch_url(string $to): string {
    $script = basename($_SERVER['SCRIPT_NAME']);
    $qs = '';
    if (!empty($_GET)) {
        $copy = $_GET;
        unset($copy['lang']);
        if (!empty($copy)) {
            $qs = '&' . http_build_query($copy);
        }
    }
    return $script . '?lang=' . $to . $qs;
}

/** Load a data array file (data/*.php returns array). */
function load_data(string $name): array {
    $path = __DIR__ . '/../data/' . $name . '.php';
    if (!is_file($path)) {
        return [];
    }
    $data = require $path;
    return is_array($data) ? $data : [];
}

/** Localize a {id,en} field given current language. */
function loc(array $field): string {
    global $lang;
    return $field[$lang] ?? $field['en'] ?? $field['id'] ?? '';
}
```

- [ ] **Step 3: Write `config.php`**

```php
<?php
// Global bootstrap. Required at the top of every page.

declare(strict_types=1);

define('SITE_NAME', 'Ahmad Fathi Yakan');
define('SITE_AUTHOR', 'Ahmad Fathi Yakan');
define('BASE_URL', ''); // empty = relative to domain root; set if in subdir

// Errors: show during dev, suppress output in prod-like.
ini_set('display_errors', '1');
error_reporting(E_ALL);

require_once __DIR__ . '/includes/functions.php';

$lang = resolve_lang();

$t = require __DIR__ . '/lang/' . $lang . '.php';
if (!is_array($t)) {
    $t = [];
}

// Default page key (override in each page file before including header).
$page = $page ?? 'home';
```

- [ ] **Step 4: Write minimal `lang/id.php`**

```php
<?php
return [
    'site' => [
        'name' => 'Ahmad Fathi Yakan',
        'role' => 'Front-End Developer & Web Designer',
    ],
    'nav' => [
        'home' => 'Beranda',
        'about' => 'Tentang',
        'projects' => 'Proyek',
        'contact' => 'Kontak',
        'menu' => 'Menu',
    ],
    'lang' => ['toggle' => 'EN'],
];
```

- [ ] **Step 5: Write minimal `lang/en.php`**

```php
<?php
return [
    'site' => [
        'name' => 'Ahmad Fathi Yakan',
        'role' => 'Front-End Developer & Web Designer',
    ],
    'nav' => [
        'home' => 'Home',
        'about' => 'About',
        'projects' => 'Projects',
        'contact' => 'Contact',
        'menu' => 'Menu',
    ],
    'lang' => ['toggle' => 'ID'],
];
```

- [ ] **Step 6: Verify PHP runs and i18n resolves**

Run:
```cmd
cd /d "C:\Users\sangh\OneDrive\Documents\Project\portoyakan"
php -r "require 'config.php'; echo t('nav.home');"
```
Expected: prints `Beranda`.

Then:
```cmd
php -r "require 'config.php';" 2>&1 | findstr /i "Fatal Parse"
```
Expected: no output (no fatal/parse errors).

- [ ] **Step 7: Commit**

This project is not a git repo yet. Initialize and commit:
```cmd
cd /d "C:\Users\sangh\OneDrive\Documents\Project\portoyakan"
git init
echo data\messages.json> .gitignore
git add config.php includes\functions.php lang\id.php lang\en.php docs .gitignore cv.pdf
git commit -m "feat: scaffold config bootstrap and i18n helpers"
```

---

## Task 2: Data layer (profile, projects, experiences)

**Files:**
- Create: `data/profile.php`
- Create: `data/projects.php`
- Create: `data/experiences.php`

- [ ] **Step 1: Write `data/profile.php`**

```php
<?php
return [
    'name' => 'Ahmad Fathi Yakan',
    'initials' => 'AFY',
    'role' => 'Front-End Developer & Web Designer',
    'email' => 'afynimationdary@gmail.com',
    'phone' => '+62 852 1789 1697',
    'phone_raw' => '6285217891697',
    'location' => 'Kembangan, Jakarta Barat',
    'avatar' => 'assets/img/avatar.svg',
    'gpa' => '3.82',
    'tagline' => [
        'id' => 'Mahasiswa Teknik Informatika Telkom University Jakarta dengan minat pada web design dan pengembangan front-end.',
        'en' => 'Information Technology student at Telkom University Jakarta with a strong interest in web design and front-end development.',
    ],
    'summary' => [
        'id' => 'Mahasiswa Teknologi Informasi di Telkom University Jakarta dengan minat kuat pada web design dan pengembangan front-end. Terampil membuat antarmuka website yang ramah pengguna dan menarik secara visual, memahami prinsip UI/UX dan desain responsif. Akrab dengan teknologi dan tools web modern, serta berpengalaman membangun proyek web sederhana. Mudah beradaptasi, teliti, dan mampu bekerja kolaboratif di lingkungan kreatif maupun teknis.',
        'en' => 'Undergraduate Information Technology student at Telkom University Jakarta with a strong interest in web design and front-end development. Skilled in creating user-friendly and visually appealing website interfaces, with an understanding of UI/UX principles and responsive design. Familiar with modern web technologies and tools, and experienced in building simple web projects. Adaptable, detail-oriented, and able to work collaboratively in creative and technical environments.',
    ],
    'education' => [
        'school' => 'Telkom University Jakarta',
        'degree' => [
            'id' => 'Sarjana Teknologi Informasi',
            'en' => 'Bachelor of Information Technology',
        ],
        'period' => '2023 – Present',
    ],
    'skills' => ['HTML & CSS', 'Laravel', 'UI Design', 'Basic JavaScript', 'Responsive Web Design'],
    'soft_skills' => [
        ['id' => 'Problem Solving', 'en' => 'Problem Solving'],
        ['id' => 'Kolaborasi & Kerja Tim', 'en' => 'Collaboration & Teamwork'],
        ['id' => 'Adaptabilitas', 'en' => 'Adaptability'],
        ['id' => 'Detail-Oriented', 'en' => 'Detail-Oriented'],
    ],
];
```

- [ ] **Step 2: Write `data/projects.php`**

```php
<?php
return [
    [
        'id' => 'gudanggo',
        'title' => 'GudangGo',
        'subtitle' => ['id' => 'Warehouse Management System', 'en' => 'Warehouse Management System'],
        'date' => 'Sep 2025',
        'icon' => 'assets/img/project-gudanggo.svg',
        'links' => [],
        'description' => [
            'id' => 'Mengembangkan antarmuka front-end untuk sistem manajemen gudang berbasis web dengan fokus pada desain responsif dan ramah pengguna.',
            'en' => 'Developed the front-end interface of a web-based warehouse system with a focus on responsive and user-friendly design.',
        ],
        'bullets' => [
            'id' => [
                'Menerapkan fitur manajemen produk, pelacakan stok, dan pemrosesan pesanan.',
                'Berkolaborasi dengan backend (Laravel & MySQL) dan melakukan pengujian sistem.',
            ],
            'en' => [
                'Implemented features for product management, stock tracking, and order processing.',
                'Collaborated with backend (Laravel & MySQL) and tested the system to ensure smooth functionality.',
            ],
        ],
        'tech' => ['HTML & CSS', 'Laravel', 'MySQL'],
    ],
    [
        'id' => 'sistem-reservasi-restaurant',
        'title' => 'Sistem Reservasi Restaurant',
        'subtitle' => ['id' => 'Object Oriented Programming Project', 'en' => 'Object Oriented Programming Project'],
        'date' => 'Sep 2025',
        'icon' => 'assets/img/project-reservasi.svg',
        'links' => [],
        'description' => [
            'id' => 'Membangun aplikasi berbasis Java menggunakan konsep pemrograman berorientasi objek.',
            'en' => 'Built a Java-based application using object-oriented programming concepts.',
        ],
        'bullets' => [
            'id' => [
                'Menerapkan fitur inti dengan logika terstruktur dan modular.',
                'Menguji dan men-debug aplikasi untuk memastikan fungsionalitas yang tepat.',
            ],
            'en' => [
                'Implemented core features with structured and modular logic.',
                'Tested and debugged the application to ensure proper functionality.',
            ],
        ],
        'tech' => ['Java', 'OOP'],
    ],
];
```

- [ ] **Step 3: Write `data/experiences.php`**

```php
<?php
return [
    [
        'role' => [
            'id' => 'Operator (Event & Technical Support – Community Service Program)',
            'en' => 'Operator (Event & Technical Support – Community Service Program)',
        ],
        'org' => 'Google Developer Groups on Campus Telkom University Jakarta',
        'period' => 'April 2025',
        'bullets' => [
            'id' => [
                'Mengoperasikan peralatan teknis dan mendukung pengaturan sistem selama workshop "Artificial Intelligence From Zero to Hero".',
                'Membantu mengelola alur presentasi dan memastikan eksekusi teknis acara berjalan lancar.',
                'Menangani isu teknis di lokasi dan memberikan dukungan troubleshooting segera.',
                'Berkolaborasi dengan tim untuk memastikan acara berjalan efisien tanpa gangguan.',
            ],
            'en' => [
                'Operated technical equipment and supported system setup during the workshop "Artificial Intelligence From Zero to Hero".',
                'Assisted in managing presentation flow and ensuring smooth technical execution of the event.',
                'Handled on-site technical issues and provided immediate troubleshooting support.',
                'Collaborated with team members to ensure the event ran efficiently and without disruptions.',
            ],
        ],
    ],
    [
        'role' => ['id' => 'Member', 'en' => 'Member'],
        'org' => 'Google Developer on Campus Telkom University Jakarta',
        'period' => '2023',
        'bullets' => [
            'id' => [
                'Aktif berpartisipasi dalam workshop, sesi coding, dan proyek kolaboratif di bidang web, mobile, dan cloud development.',
                'Terlibat dalam kegiatan peer-learning untuk memperkuat keterampilan teknis dan problem-solving.',
                'Berkolaborasi dengan tim lintas-fungsi untuk mengeksplorasi teknologi Google dan membangun solusi inovatif.',
            ],
            'en' => [
                'Actively participated in workshops, coding sessions, and collaborative projects on web, mobile, and cloud development.',
                'Engaged in peer-learning activities to strengthen technical and problem-solving skills.',
                'Collaborated with cross-functional student teams to explore Google technologies and build innovative solutions.',
            ],
        ],
    ],
];
```

- [ ] **Step 4: Verify data loads and localizes**

Run:
```cmd
php -r "require 'config.php'; \$p=load_data('profile'); echo loc(\$p['tagline']);"
```
Expected: prints the Indonesian tagline.

Run:
```cmd
php -r "require 'config.php'; \$proj=load_data('projects'); echo count(\$proj);"
```
Expected: prints `2`.

- [ ] **Step 5: Commit**

```cmd
git add data\profile.php data\projects.php data\experiences.php
git commit -m "feat: add profile, projects, and experiences data"
```

---

## Task 3: CSS foundation — reset, tokens, typography

**Files:**
- Create: `assets/css/reset.css`
- Create: `assets/css/base.css`

- [ ] **Step 1: Write `assets/css/reset.css`**

```css
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { -webkit-text-size-adjust: 100%; text-size-adjust: 100%; }
body { min-height: 100vh; line-height: 1.6; -webkit-font-smoothing: antialiased; }
img, picture, svg, video { display: block; max-width: 100%; height: auto; }
input, button, textarea, select { font: inherit; color: inherit; }
button { background: none; border: none; cursor: pointer; }
a { color: inherit; text-decoration: none; }
ul, ol { list-style: none; }
table { border-collapse: collapse; }
:focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; border-radius: 2px; }
```

- [ ] **Step 2: Write `assets/css/base.css`**

```css
:root {
  /* Palette */
  --bg: #0A0A0A;
  --bg-alt: #141414;
  --surface: #1C1C1C;
  --surface-hover: #242424;
  --border: #2A2A2A;
  --accent: #FACC15;
  --accent-hover: #E5BD10;
  --accent-soft: rgba(250, 204, 21, 0.12);
  --text: #F5F5F5;
  --muted: #A1A1AA;
  --danger: #EF4444;
  --success: #22C55E;

  /* Typography */
  --font-display: 'Space Grotesk', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
  --font-body: 'Inter', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
  --font-mono: 'JetBrains Mono', ui-monospace, 'Cascadia Code', Consolas, monospace;

  /* Layout */
  --container: 1200px;
  --radius-btn: 8px;
  --radius-card: 12px;
  --radius-section: 16px;
  --transition: 0.25s ease;
}

html {
  scroll-behavior: smooth;
  scroll-padding-top: 90px;
}

body {
  font-family: var(--font-body);
  background-color: var(--bg);
  color: var(--text);
  font-size: 1rem;
}

/* Subtle grid texture background */
body::before {
  content: '';
  position: fixed;
  inset: 0;
  z-index: -1;
  background-image:
    linear-gradient(rgba(250, 204, 21, 0.025) 1px, transparent 1px),
    linear-gradient(90deg, rgba(250, 204, 21, 0.025) 1px, transparent 1px);
  background-size: 60px 60px;
  pointer-events: none;
}

.container {
  width: 100%;
  max-width: var(--container);
  margin-inline: auto;
  padding-inline: 24px;
}

h1, h2, h3, h4 {
  font-family: var(--font-display);
  line-height: 1.15;
  font-weight: 700;
  letter-spacing: -0.02em;
}

h1 { font-size: clamp(2.4rem, 6vw, 4rem); }
h2 { font-size: clamp(1.8rem, 4vw, 2.5rem); }
h3 { font-size: clamp(1.25rem, 2.5vw, 1.5rem); }

a { color: var(--accent); transition: color var(--transition); }
a:hover { color: var(--accent-hover); }

/* Accent underline used under headings / name */
.accent-line {
  display: inline-block;
  width: 48px;
  height: 3px;
  background: var(--accent);
  border-radius: 2px;
}

.eyebrow {
  font-family: var(--font-mono);
  font-size: 0.8rem;
  text-transform: uppercase;
  letter-spacing: 0.15em;
  color: var(--accent);
}

.section { padding-block: clamp(64px, 10vw, 120px); }
.section-alt { background-color: var(--bg-alt); }
.section-head { margin-bottom: 48px; }
.section-head .eyebrow { display: block; margin-bottom: 12px; }

.text-muted { color: var(--muted); }
.mono { font-family: var(--font-mono); }

/* Reveal-on-scroll (driven by main.js) */
.reveal { opacity: 0; transform: translateY(16px); transition: opacity 0.6s ease, transform 0.6s ease; }
.reveal.is-visible { opacity: 1; transform: none; }
.reveal[style*="--delay"] { transition-delay: var(--delay); }

@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after { animation-duration: 0.001ms !important; transition-duration: 0.001ms !important; scroll-behavior: auto !important; }
  .reveal { opacity: 1; transform: none; }
}

/* Responsive container padding */
@media (min-width: 768px) { .container { padding-inline: 48px; } }
@media (min-width: 1024px) { .container { padding-inline: 80px; } }
```

- [ ] **Step 3: Commit**

```cmd
git add assets\css\reset.css assets\css\base.css
git commit -m "feat: add CSS reset, tokens, and typography base"
```

---

## Task 4: CSS components — buttons, chips, cards, navbar, footer, forms

**Files:**
- Create: `assets/css/components.css`

- [ ] **Step 1: Write `assets/css/components.css`**

```css
/* ===== Buttons ===== */
.btn {
  display: inline-flex;
  align-items: center;
  gap: 8px;
  padding: 12px 22px;
  border-radius: var(--radius-btn);
  font-family: var(--font-body);
  font-weight: 600;
  font-size: 0.95rem;
  transition: background var(--transition), color var(--transition), transform var(--transition), border-color var(--transition);
  border: 1px solid transparent;
}
.btn-primary { background: var(--accent); color: #0A0A0A; }
.btn-primary:hover { background: var(--accent-hover); color: #0A0A0A; transform: translateY(-2px); }
.btn-secondary { background: transparent; color: var(--accent); border-color: var(--accent); }
.btn-secondary:hover { background: var(--accent-soft); transform: translateY(-2px); }

/* ===== Skill / tech chips ===== */
.chip {
  display: inline-block;
  padding: 6px 14px;
  border: 1px solid var(--accent);
  border-radius: 999px;
  font-family: var(--font-mono);
  font-size: 0.8rem;
  color: var(--accent);
  transition: background var(--transition), transform var(--transition);
}
.chip:hover { background: var(--accent-soft); transform: translateY(-2px); }
.chip-list { display: flex; flex-wrap: wrap; gap: 10px; }

/* ===== Cards ===== */
.card {
  background: var(--surface);
  border: 1px solid var(--border);
  border-radius: var(--radius-card);
  padding: 28px;
  transition: transform var(--transition), border-color var(--transition), background var(--transition);
}
.card:hover { transform: translateY(-4px); border-color: var(--accent); background: var(--surface-hover); }
.card-icon { width: 48px; height: 48px; margin-bottom: 16px; }
.card h3 { margin-bottom: 8px; }
.card .meta { font-family: var(--font-mono); font-size: 0.8rem; color: var(--muted); margin-bottom: 12px; }

/* ===== Grids ===== */
.grid { display: grid; gap: 24px; }
.grid-2 { grid-template-columns: 1fr; }
.grid-3 { grid-template-columns: 1fr; }
@media (min-width: 768px) { .grid-2 { grid-template-columns: repeat(2, 1fr); } .grid-3 { grid-template-columns: repeat(2, 1fr); } }
@media (min-width: 1024px) { .grid-3 { grid-template-columns: repeat(3, 1fr); } }

/* ===== Navbar ===== */
.navbar {
  position: sticky;
  top: 0;
  z-index: 100;
  background: rgba(10, 10, 10, 0.85);
  border-bottom: 1px solid transparent;
  transition: border-color var(--transition), background var(--transition);
}
.navbar.is-scrolled { border-bottom-color: var(--border); background: rgba(10, 10, 10, 0.95); backdrop-filter: blur(8px); }
.navbar .container { display: flex; align-items: center; justify-content: space-between; height: 72px; }
.nav-logo { font-family: var(--font-display); font-weight: 700; font-size: 1.25rem; letter-spacing: -0.02em; }
.nav-logo .dot { color: var(--accent); }
.nav-menu { display: flex; align-items: center; gap: 28px; }
.nav-menu a { color: var(--muted); font-weight: 500; font-size: 0.95rem; position: relative; transition: color var(--transition); }
.nav-menu a::after { content: ''; position: absolute; left: 0; bottom: -6px; width: 0; height: 2px; background: var(--accent); transition: width var(--transition); }
.nav-menu a:hover, .nav-menu a.active { color: var(--text); }
.nav-menu a.active::after { width: 100%; }
.lang-toggle { font-family: var(--font-mono); font-size: 0.8rem; color: var(--muted); border: 1px solid var(--border); border-radius: 999px; padding: 5px 12px; transition: all var(--transition); }
.lang-toggle:hover { color: var(--accent); border-color: var(--accent); }

.nav-toggle { display: none; flex-direction: column; gap: 5px; padding: 8px; }
.nav-toggle span { width: 24px; height: 2px; background: var(--text); transition: transform var(--transition), opacity var(--transition); }
.nav-toggle[aria-expanded="true"] span:nth-child(1) { transform: translateY(7px) rotate(45deg); }
.nav-toggle[aria-expanded="true"] span:nth-child(2) { opacity: 0; }
.nav-toggle[aria-expanded="true"] span:nth-child(3) { transform: translateY(-7px) rotate(-45deg); }

@media (max-width: 767px) {
  .nav-toggle { display: flex; }
  .nav-menu {
    position: absolute; top: 72px; left: 0; right: 0;
    flex-direction: column; align-items: flex-start; gap: 0;
    background: var(--bg-alt); border-bottom: 1px solid var(--border);
    padding: 0; max-height: 0; overflow: hidden; transition: max-height var(--transition);
  }
  .nav-menu.open { max-height: 320px; padding: 12px 24px; }
  .nav-menu a { width: 100%; padding: 12px 0; }
  .nav-menu a::after { display: none; }
}

/* ===== Footer ===== */
.footer { background: var(--bg-alt); border-top: 1px solid var(--border); padding-block: 40px; }
.footer .container { display: flex; flex-wrap: wrap; gap: 16px; align-items: center; justify-content: space-between; }
.footer p { color: var(--muted); font-size: 0.9rem; }
.footer-links { display: flex; gap: 20px; align-items: center; }
.footer-links a { color: var(--muted); font-size: 0.9rem; }
.footer-links a:hover { color: var(--accent); }
.footer-social { display: flex; gap: 12px; }
.footer-social a { width: 36px; height: 36px; display: grid; place-items: center; border: 1px solid var(--border); border-radius: 50%; color: var(--muted); transition: all var(--transition); }
.footer-social a:hover { color: var(--accent); border-color: var(--accent); transform: translateY(-2px); }

/* ===== Forms ===== */
.form { display: grid; gap: 18px; max-width: 560px; }
.field { display: grid; gap: 6px; }
.field label { font-size: 0.9rem; font-weight: 500; color: var(--text); }
.field label .req { color: var(--accent); }
.input, .textarea {
  background: var(--bg-alt); border: 1px solid var(--border); border-radius: var(--radius-btn);
  padding: 12px 14px; color: var(--text); font-family: var(--font-body); transition: border-color var(--transition);
  width: 100%;
}
.input:focus, .textarea:focus { outline: none; border-color: var(--accent); }
.textarea { resize: vertical; min-height: 140px; }
.field .error { color: var(--danger); font-size: 0.8rem; min-height: 1em; }
.field.invalid .input, .field.invalid .textarea { border-color: var(--danger); }
.form-status { font-size: 0.9rem; min-height: 1.2em; }
.form-status.ok { color: var(--success); }
.form-status.err { color: var(--danger); }
.btn[disabled] { opacity: 0.6; cursor: not-allowed; transform: none; }
```

- [ ] **Step 2: Commit**

```cmd
git add assets\css\components.css
git commit -m "feat: add button, chip, card, navbar, footer, and form components"
```

---

## Task 5: Shared includes — header, navbar, footer

**Files:**
- Create: `includes/header.php`
- Create: `includes/navbar.php`
- Create: `includes/footer.php`

- [ ] **Step 1: Write `includes/navbar.php`**

```php
<?php
$profile = load_data('profile');
$navItems = [
    'home' => ['href' => 'index.php', 'label' => t('nav.home')],
    'about' => ['href' => 'about.php', 'label' => t('nav.about')],
    'projects' => ['href' => 'projects.php', 'label' => t('nav.projects')],
    'contact' => ['href' => 'contact.php', 'label' => t('nav.contact')],
];
?>
<header class="navbar" id="navbar">
  <div class="container">
    <a href="index.php" class="nav-logo" aria-label="<?= e(t('site.name')) ?>"><?= e($profile['initials']) ?><span class="dot">.</span></a>

    <button class="nav-toggle" id="navToggle" aria-label="<?= e(t('nav.menu')) ?>" aria-expanded="false" aria-controls="navMenu">
      <span></span><span></span><span></span>
    </button>

    <nav class="nav-menu" id="navMenu" aria-label="Primary">
      <?php foreach ($navItems as $key => $item): ?>
        <a href="<?= e($item['href']) ?>" class="<?= $key === $page ? 'active' : '' ?>"><?= e($item['label']) ?></a>
      <?php endforeach; ?>
      <a class="lang-toggle" href="<?= e(lang_switch_url(other_lang())) ?>" hreflang="<?= e(other_lang()) ?>"><?= e(t('lang.toggle')) ?></a>
    </nav>
  </div>
</header>
```

- [ ] **Step 2: Write `includes/header.php`**

```php
<?php
/** Expects $page, $t, $lang, and optional $pageTitle / $pageDescription set by the page. */
$profile = load_data('profile');
$pageTitle = $pageTitle ?? t('site.name');
$pageDescription = $pageDescription ?? loc($profile['summary']);
$canonical = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="<?= e($lang) ?>">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= e($pageTitle) ?></title>
  <meta name="description" content="<?= e($pageDescription) ?>">
  <meta name="author" content="<?= e(SITE_AUTHOR) ?>">
  <link rel="canonical" href="<?= e(url($canonical)) ?>">
  <link rel="icon" type="image/svg+xml" href="assets/img/favicon.svg">

  <!-- Open Graph -->
  <meta property="og:type" content="website">
  <meta property="og:title" content="<?= e($pageTitle) ?>">
  <meta property="og:description" content="<?= e($pageDescription) ?>">
  <meta property="og:image" content="<?= e(url('assets/img/og-image.svg')) ?>">
  <meta name="twitter:card" content="summary_large_image">

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&family=JetBrains+Mono:wght@400&display=swap" rel="stylesheet">

  <!-- Styles -->
  <link rel="stylesheet" href="assets/css/reset.css">
  <link rel="stylesheet" href="assets/css/base.css">
  <link rel="stylesheet" href="assets/css/components.css">
  <link rel="stylesheet" href="assets/css/pages.css">
</head>
<body>
<?php require __DIR__ . '/navbar.php'; ?>
<main>
```

- [ ] **Step 3: Write `includes/footer.php`**

```php
<?php
$profile = load_data('profile');
$year = date('Y');
?>
</main>

<footer class="footer">
  <div class="container">
    <p>&copy; <?= e($year) ?> <?= e(t('site.name')) ?>.</p>
    <nav class="footer-links" aria-label="Footer">
      <a href="index.php"><?= e(t('nav.home')) ?></a>
      <a href="about.php"><?= e(t('nav.about')) ?></a>
      <a href="projects.php"><?= e(t('nav.projects')) ?></a>
      <a href="contact.php"><?= e(t('nav.contact')) ?></a>
    </nav>
    <div class="footer-social">
      <a href="mailto:<?= e($profile['email']) ?>" aria-label="Email">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
      </a>
      <a href="https://wa.me/<?= e($profile['phone_raw']) ?>" target="_blank" rel="noopener" aria-label="WhatsApp">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 11.5a8.38 8.38 0 0 1-9 8.5 8.5 8.5 0 0 1-3.9-.9L3 21l1.9-5.1A8.38 8.38 0 0 1 3.5 11a8.5 8.5 0 0 1 8.5-9 8.38 8.38 0 0 1 9 9z"/></svg>
      </a>
      <a href="https://github.com" target="_blank" rel="noopener" aria-label="GitHub">
        <svg width="18" height="18" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 .5A11.5 11.5 0 0 0 .5 12 11.5 11.5 0 0 0 8.36 22.9c.6.11.82-.26.82-.58v-2c-3.34.73-4.04-1.6-4.04-1.6-.55-1.4-1.34-1.77-1.34-1.77-1.1-.75.08-.74.08-.74 1.2.09 1.84 1.24 1.84 1.24 1.07 1.84 2.8 1.3 3.49 1 .1-.78.42-1.3.76-1.6-2.67-.3-5.47-1.34-5.47-5.96 0-1.32.47-2.4 1.24-3.24-.13-.3-.54-1.52.12-3.18 0 0 1.01-.32 3.3 1.23a11.5 11.5 0 0 1 6 0c2.29-1.55 3.3-1.23 3.3-1.23.66 1.66.25 2.88.12 3.18.77.84 1.24 1.92 1.24 3.24 0 4.63-2.8 5.65-5.48 5.95.43.37.81 1.1.81 2.22v3.29c0 .32.22.7.83.58A11.5 11.5 0 0 0 23.5 12 11.5 11.5 0 0 0 12 .5z"/></svg>
      </a>
    </div>
  </div>
</footer>

<script src="assets/js/main.js" defer></script>
```

- [ ] **Step 4: Verify includes parse without error**

Run:
```cmd
php -l includes\header.php
php -l includes\navbar.php
php -l includes\footer.php
php -l includes\functions.php
```
Expected: each prints `No syntax errors detected`.

- [ ] **Step 5: Commit**

```cmd
git add includes\header.php includes\navbar.php includes\footer.php
git commit -m "feat: add header, navbar, and footer includes"
```

---

## Task 6: Expand language files (full UI strings)

**Files:**
- Modify: `lang/id.php`
- Modify: `lang/en.php`

- [ ] **Step 1: Overwrite `lang/id.php`**

```php
<?php
return [
    'site' => [
        'name' => 'Ahmad Fathi Yakan',
        'role' => 'Front-End Developer & Web Designer',
    ],
    'nav' => [
        'home' => 'Beranda',
        'about' => 'Tentang',
        'projects' => 'Proyek',
        'contact' => 'Kontak',
        'menu' => 'Menu',
    ],
    'lang' => ['toggle' => 'EN'],

    'home' => [
        'hero_eyebrow' => 'Mahasiswa Teknik Informatika • Telkom University Jakarta',
        'hero_cta_work' => 'Lihat Karya',
        'hero_cta_contact' => 'Hubungi Saya',
        'about_short_title' => 'Tentang Saya',
        'about_short_more' => 'Selengkapnya',
        'skills_title' => 'Keahlian',
        'skills_subtitle' => 'Teknologi & tools yang saya kuasai',
        'featured_title' => 'Proyek Unggulan',
        'featured_more' => 'Lihat Semua Proyek',
        'cta_title' => 'Punya proyek atau ide kolaborasi?',
        'cta_text' => 'Saya terbuka untuk peluang magang, proyek front-end, dan kolaborasi kreatif.',
        'cta_button' => 'Mulai Percakapan',
    ],

    'about' => [
        'title' => 'Tentang Saya',
        'bio_title' => 'Profil',
        'education_title' => 'Pendidikan',
        'education_period' => '2023 – Sekarang',
        'education_gpa' => 'IPK: {gpa}',
        'experience_title' => 'Pengalaman Organisasi',
        'soft_title' => 'Soft Skills',
    ],

    'projects' => [
        'title' => 'Proyek',
        'subtitle' => 'Karya dan eksperimen yang saya bangun',
        'empty' => 'Belum ada proyek.',
    ],

    'contact' => [
        'title' => 'Kontak',
        'subtitle' => 'Mari terhubung. Saya senang mendengar dari Anda.',
        'info_title' => 'Informasi Kontak',
        'form_name' => 'Nama',
        'form_email' => 'Email',
        'form_subject' => 'Subjek',
        'form_message' => 'Pesan',
        'form_submit' => 'Kirim Pesan',
        'form_sending' => 'Mengirim...',
        'success' => 'Pesan terkirim! Terima kasih sudah menghubungi.',
        'error' => 'Maaf, terjadi kesalahan. Coba lagi atau email langsung.',
    ],

    'error' => [
        '404_title' => '404',
        '404_text' => 'Halaman yang Anda cari tidak ditemukan.',
        '404_back' => 'Kembali ke Beranda',
    ],

    'footer' => [
        'rights' => 'Hak cipta dilindungi.',
    ],
];
```

- [ ] **Step 2: Overwrite `lang/en.php`**

```php
<?php
return [
    'site' => [
        'name' => 'Ahmad Fathi Yakan',
        'role' => 'Front-End Developer & Web Designer',
    ],
    'nav' => [
        'home' => 'Home',
        'about' => 'About',
        'projects' => 'Projects',
        'contact' => 'Contact',
        'menu' => 'Menu',
    ],
    'lang' => ['toggle' => 'ID'],

    'home' => [
        'hero_eyebrow' => 'IT Student • Telkom University Jakarta',
        'hero_cta_work' => 'View My Work',
        'hero_cta_contact' => 'Get in Touch',
        'about_short_title' => 'About Me',
        'about_short_more' => 'Read more',
        'skills_title' => 'Skills',
        'skills_subtitle' => 'Technologies & tools I work with',
        'featured_title' => 'Featured Projects',
        'featured_more' => 'View All Projects',
        'cta_title' => 'Have a project or idea to collaborate on?',
        'cta_text' => 'I am open to internships, front-end projects, and creative collaborations.',
        'cta_button' => 'Start a Conversation',
    ],

    'about' => [
        'title' => 'About Me',
        'bio_title' => 'Profile',
        'education_title' => 'Education',
        'education_period' => '2023 – Present',
        'education_gpa' => 'GPA: {gpa}',
        'experience_title' => 'Organization Experience',
        'soft_title' => 'Soft Skills',
    ],

    'projects' => [
        'title' => 'Projects',
        'subtitle' => 'Work and experiments I have built',
        'empty' => 'No projects yet.',
    ],

    'contact' => [
        'title' => 'Contact',
        'subtitle' => "Let's connect. I would love to hear from you.",
        'info_title' => 'Contact Information',
        'form_name' => 'Name',
        'form_email' => 'Email',
        'form_subject' => 'Subject',
        'form_message' => 'Message',
        'form_submit' => 'Send Message',
        'form_sending' => 'Sending...',
        'success' => 'Message sent! Thanks for reaching out.',
        'error' => 'Sorry, something went wrong. Please try again or email directly.',
    ],

    'error' => [
        '404_title' => '404',
        '404_text' => 'The page you are looking for could not be found.',
        '404_back' => 'Back to Home',
    ],

    'footer' => [
        'rights' => 'All rights reserved.',
    ],
];
```

- [ ] **Step 3: Verify both lang files parse and a sample key works in each**

Run:
```cmd
php -l lang\id.php
php -l lang\en.php
php -r "require 'config.php'; echo t('home.hero_cta_work'); echo \"\n\";"
```
Expected: `No syntax errors detected` twice, then `Lihat Karya`.

- [ ] **Step 4: Commit**

```cmd
git add lang\id.php lang\en.php
git commit -m "feat: add full bilingual UI strings (ID/EN)"
```

---

## Task 7: Home page

**Files:**
- Create: `index.php`
- Modify: `assets/css/pages.css` (create with home styles)

- [ ] **Step 1: Write `index.php`**

```php
<?php
require_once __DIR__ . '/config.php';
$page = 'home';
$profile = load_data('profile');
$projects = load_data('projects');
$pageTitle = t('site.name') . ' — ' . t('site.role');
$pageDescription = loc($profile['tagline']);
require __DIR__ . '/includes/header.php';
?>

<!-- Hero -->
<section class="section hero">
  <div class="container hero-grid">
    <div class="hero-text reveal">
      <span class="eyebrow"><?= e(t('home.hero_eyebrow')) ?></span>
      <h1 class="hero-name"><?= e($profile['name']) ?><span class="accent-line"></span></h1>
      <p class="hero-tagline text-muted"><?= e(loc($profile['tagline'])) ?></p>
      <div class="hero-cta">
        <a href="projects.php" class="btn btn-primary"><?= e(t('home.hero_cta_work')) ?></a>
        <a href="contact.php" class="btn btn-secondary"><?= e(t('home.hero_cta_contact')) ?></a>
      </div>
    </div>
    <div class="hero-avatar reveal" style="--delay:0.1s">
      <img src="<?= e($profile['avatar']) ?>" alt="<?= e(t('site.name')) ?>" width="320" height="320">
    </div>
  </div>
</section>

<!-- About short -->
<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">01 / <?= e(t('home.about_short_title')) ?></span>
      <h2><?= e(t('home.about_short_title')) ?></h2>
    </div>
    <p class="about-short reveal text-muted"><?= e(loc($profile['summary'])) ?></p>
    <p class="reveal" style="margin-top:20px"><a href="about.php" class="btn btn-secondary"><?= e(t('home.about_short_more')) ?> →</a></p>
  </div>
</section>

<!-- Skills -->
<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">02 / <?= e(t('home.skills_title')) ?></span>
      <h2><?= e(t('home.skills_title')) ?></h2>
      <p class="text-muted"><?= e(t('home.skills_subtitle')) ?></p>
    </div>
    <div class="chip-list reveal">
      <?php foreach ($profile['skills'] as $skill): ?>
        <span class="chip"><?= e($skill) ?></span>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Featured projects -->
<section class="section section-alt">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow">03 / <?= e(t('home.featured_title')) ?></span>
      <h2><?= e(t('home.featured_title')) ?></h2>
    </div>
    <div class="grid grid-2">
      <?php foreach (array_slice($projects, 0, 2) as $i => $p): ?>
        <article class="card reveal" style="--delay:<?= $i * 0.08 ?>s">
          <img src="<?= e($p['icon']) ?>" alt="" class="card-icon" aria-hidden="true">
          <h3><?= e($p['title']) ?></h3>
          <p class="meta"><?= e(loc($p['subtitle'])) ?> • <?= e($p['date']) ?></p>
          <p class="text-muted"><?= e(loc($p['description'])) ?></p>
        </article>
      <?php endforeach; ?>
    </div>
    <p class="reveal" style="margin-top:28px"><a href="projects.php" class="btn btn-secondary"><?= e(t('home.featured_more')) ?> →</a></p>
  </div>
</section>

<!-- CTA -->
<section class="section">
  <div class="container">
    <div class="cta-box reveal">
      <h2><?= e(t('home.cta_title')) ?></h2>
      <p class="text-muted" style="margin-top:8px"><?= e(t('home.cta_text')) ?></p>
      <p style="margin-top:24px"><a href="contact.php" class="btn btn-primary"><?= e(t('home.cta_button')) ?></a></p>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
```

- [ ] **Step 2: Create `assets/css/pages.css` with home + shared page styles**

```css
/* ===== Hero ===== */
.hero-grid { display: grid; gap: 32px; align-items: center; }
.hero-text { max-width: 640px; }
.hero-text .eyebrow { display: block; margin-bottom: 16px; }
.hero-name { font-size: clamp(2.4rem, 7vw, 4.5rem); }
.hero-name .accent-line { display: block; margin-top: 18px; width: 72px; }
.hero-tagline { font-size: clamp(1.05rem, 2vw, 1.25rem); margin-top: 20px; max-width: 52ch; }
.hero-cta { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 32px; }
.hero-avatar img { border-radius: var(--radius-section); border: 1px solid var(--border); width: 100%; max-width: 360px; margin-inline: auto; }
.about-short { max-width: 70ch; font-size: 1.05rem; }

@media (min-width: 1024px) {
  .hero-grid { grid-template-columns: 1.4fr 1fr; }
  .hero-avatar { display: grid; place-items: center; }
}

/* ===== CTA box ===== */
.cta-box { background: var(--surface); border: 1px solid var(--border); border-left: 3px solid var(--accent); border-radius: var(--radius-section); padding: clamp(32px, 5vw, 56px); }

/* ===== About ===== */
.about-grid { display: grid; gap: 32px; }
.about-block h3 { margin-bottom: 12px; }
.about-block .accent-line { display: block; margin-bottom: 16px; }
.edu-item { background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-card); padding: 24px; }
.edu-item .school { font-family: var(--font-display); font-weight: 700; font-size: 1.15rem; }
.edu-item .degree { color: var(--text); margin-top: 4px; }
.edu-item .meta { font-family: var(--font-mono); font-size: 0.8rem; color: var(--muted); margin-top: 8px; }
.timeline { display: grid; gap: 20px; }
.exp-item { border-left: 2px solid var(--border); padding-left: 20px; position: relative; }
.exp-item::before { content: ''; position: absolute; left: -6px; top: 6px; width: 10px; height: 10px; border-radius: 50%; background: var(--accent); }
.exp-item .role { font-weight: 600; }
.exp-item .org { color: var(--accent); margin-top: 2px; }
.exp-item .period { font-family: var(--font-mono); font-size: 0.8rem; color: var(--muted); margin-top: 2px; }
.exp-item ul { margin-top: 12px; display: grid; gap: 6px; }
.exp-item li { color: var(--muted); padding-left: 18px; position: relative; }
.exp-item li::before { content: '▸'; position: absolute; left: 0; color: var(--accent); }

@media (min-width: 768px) { .about-grid { grid-template-columns: 1.3fr 1fr; } }

/* ===== Projects ===== */
.project-card .card-top { display: flex; align-items: center; gap: 16px; }
.project-card .card-top img { width: 48px; height: 48px; }
.project-card ul { margin-top: 14px; display: grid; gap: 8px; }
.project-card li { color: var(--muted); padding-left: 18px; position: relative; }
.project-card li::before { content: '▸'; position: absolute; left: 0; color: var(--accent); }
.project-card .chip-list { margin-top: 18px; }

/* ===== Contact ===== */
.contact-grid { display: grid; gap: 40px; }
.contact-info { display: grid; gap: 16px; align-content: start; }
.contact-item { display: flex; gap: 14px; align-items: flex-start; background: var(--surface); border: 1px solid var(--border); border-radius: var(--radius-card); padding: 16px; }
.contact-item svg { color: var(--accent); flex-shrink: 0; margin-top: 2px; }
.contact-item .label { font-family: var(--font-mono); font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.1em; color: var(--muted); }
.contact-item .value { margin-top: 2px; word-break: break-word; }
@media (min-width: 1024px) { .contact-grid { grid-template-columns: 1fr 1.2fr; } }

/* ===== 404 ===== */
.error-wrap { min-height: 60vh; display: grid; place-items: center; text-align: center; }
.error-wrap .code { font-family: var(--font-display); font-size: clamp(5rem, 18vw, 10rem); font-weight: 700; color: var(--accent); line-height: 1; }
.error-wrap p { color: var(--muted); margin-top: 12px; }
.error-wrap .btn { margin-top: 28px; }
```

- [ ] **Step 3: Verify home renders**

Run server in background then fetch:
```cmd
php -S localhost:8000
```
(in a separate terminal) then in project dir:
```cmd
curl -s http://localhost:8000/index.php | findstr /i "Ahmad Fathi"
```
Expected: prints one or more lines containing `Ahmad Fathi`.

Lint:
```cmd
php -l index.php
```
Expected: `No syntax errors detected`.

- [ ] **Step 4: Commit**

```cmd
git add index.php assets\css\pages.css
git commit -m "feat: build home page with hero, about, skills, featured, CTA"
```

---

## Task 8: About page

**Files:**
- Create: `about.php`

- [ ] **Step 1: Write `about.php`**

```php
<?php
require_once __DIR__ . '/config.php';
$page = 'about';
$profile = load_data('profile');
$experiences = load_data('experiences');
$pageTitle = t('about.title') . ' — ' . t('site.name');
$pageDescription = loc($profile['summary']);
require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e(t('about.title')) ?></span>
      <h1><?= e($profile['name']) ?></h1>
      <span class="accent-line"></span>
    </div>

    <div class="about-grid">
      <!-- Left: bio + education + soft skills -->
      <div class="about-block reveal">
        <h2><?= e(t('about.bio_title')) ?></h2>
        <p class="text-muted" style="margin-bottom:32px"><?= e(loc($profile['summary'])) ?></p>

        <h3><?= e(t('about.education_title')) ?></h3>
        <div class="edu-item" style="margin-bottom:32px">
          <div class="school"><?= e($profile['education']['school']) ?></div>
          <div class="degree"><?= e(loc($profile['education']['degree'])) ?></div>
          <div class="meta"><?= e(t('about.education_period')) ?> • <?= e(t('about.education_gpa', ['gpa' => $profile['gpa']])) ?></div>
        </div>

        <h3><?= e(t('about.soft_title')) ?></h3>
        <div class="chip-list">
          <?php foreach ($profile['soft_skills'] as $s): ?>
            <span class="chip"><?= e(loc($s)) ?></span>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Right: organization experience timeline -->
      <div class="about-block reveal" style="--delay:0.1s">
        <h3><?= e(t('about.experience_title')) ?></h3>
        <span class="accent-line" style="margin-bottom:24px"></span>
        <div class="timeline">
          <?php foreach ($experiences as $exp): ?>
            <div class="exp-item">
              <div class="role"><?= e(loc($exp['role'])) ?></div>
              <div class="org"><?= e($exp['org']) ?></div>
              <div class="period"><?= e($exp['period']) ?></div>
              <ul>
                <?php foreach (loc_arr($exp['bullets']) as $b): ?>
                  <li><?= e($b) ?></li>
                <?php endforeach; ?>
              </ul>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </div>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
```

- [ ] **Step 2: Add `loc_arr()` helper to `includes/functions.php`**

Append before the final closing of file (or anywhere among helpers). Add:

```php
/** Localize a {id,en} array-of-strings field given current language. */
function loc_arr(array $field): array {
    global $lang;
    $list = $field[$lang] ?? $field['en'] ?? $field['id'] ?? [];
    return is_array($list) ? $list : [];
}
```

- [ ] **Step 3: Lint and render-check**

```cmd
php -l about.php
php -l includes\functions.php
curl -s http://localhost:8000/about.php | findstr /i "Telkom"
```
Expected: `No syntax errors detected` twice; a line containing `Telkom`.

- [ ] **Step 4: Commit**

```cmd
git add about.php includes\functions.php
git commit -m "feat: build about page with bio, education, experience timeline"
```

---

## Task 9: Projects page

**Files:**
- Create: `projects.php`

- [ ] **Step 1: Write `projects.php`**

```php
<?php
require_once __DIR__ . '/config.php';
$page = 'projects';
$projects = load_data('projects');
$profile = load_data('profile');
$pageTitle = t('projects.title') . ' — ' . t('site.name');
$pageDescription = t('projects.subtitle');
require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e(t('projects.title')) ?></span>
      <h1><?= e(t('projects.title')) ?></h1>
      <span class="accent-line"></span>
      <p class="text-muted" style="margin-top:8px"><?= e(t('projects.subtitle')) ?></p>
    </div>

    <?php if (empty($projects)): ?>
      <p class="text-muted reveal"><?= e(t('projects.empty')) ?></p>
    <?php else: ?>
      <div class="grid grid-2">
        <?php foreach ($projects as $i => $p): ?>
          <article class="card project-card reveal" style="--delay:<?= $i * 0.08 ?>s">
            <div class="card-top">
              <img src="<?= e($p['icon']) ?>" alt="" aria-hidden="true">
              <div>
                <h3><?= e($p['title']) ?></h3>
                <p class="meta"><?= e(loc($p['subtitle'])) ?> • <?= e($p['date']) ?></p>
              </div>
            </div>
            <p class="text-muted" style="margin-top:14px"><?= e(loc($p['description'])) ?></p>
            <ul>
              <?php foreach (loc_arr($p['bullets']) as $b): ?>
                <li><?= e($b) ?></li>
              <?php endforeach; ?>
            </ul>
            <div class="chip-list">
              <?php foreach ($p['tech'] as $tech): ?>
                <span class="chip"><?= e($tech) ?></span>
              <?php endforeach; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>
```

- [ ] **Step 2: Lint and render-check**

```cmd
php -l projects.php
curl -s http://localhost:8000/projects.php | findstr /i "GudangGo"
```
Expected: `No syntax errors detected`; a line containing `GudangGo`.

- [ ] **Step 3: Commit**

```cmd
git add projects.php
git commit -m "feat: build projects page with grid of project cards"
```

---

## Task 10: Contact page (form UI)

**Files:**
- Create: `contact.php`

- [ ] **Step 1: Write `contact.php`**

```php
<?php
require_once __DIR__ . '/config.php';
$page = 'contact';
$profile = load_data('profile');
$pageTitle = t('contact.title') . ' — ' . t('site.name');
$pageDescription = t('contact.subtitle');
require __DIR__ . '/includes/header.php';
?>

<section class="section">
  <div class="container">
    <div class="section-head reveal">
      <span class="eyebrow"><?= e(t('contact.title')) ?></span>
      <h1><?= e(t('contact.title')) ?></h1>
      <span class="accent-line"></span>
      <p class="text-muted" style="margin-top:8px"><?= e(t('contact.subtitle')) ?></p>
    </div>

    <div class="contact-grid">
      <!-- Contact info -->
      <aside class="contact-info reveal">
        <h2 class="mono" style="font-size:1rem;color:var(--muted);text-transform:uppercase;letter-spacing:0.1em"><?= e(t('contact.info_title')) ?></h2>

        <div class="contact-item">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-10 6L2 7"/></svg>
          <div>
            <div class="label">Email</div>
            <div class="value"><a href="mailto:<?= e($profile['email']) ?>"><?= e($profile['email']) ?></a></div>
          </div>
        </div>

        <div class="contact-item">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
          <div>
            <div class="label">Phone</div>
            <div class="value"><a href="https://wa.me/<?= e($profile['phone_raw']) ?>" target="_blank" rel="noopener"><?= e($profile['phone']) ?></a></div>
          </div>
        </div>

        <div class="contact-item">
          <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
          <div>
            <div class="label">Location</div>
            <div class="value"><?= e($profile['location']) ?></div>
          </div>
        </div>
      </aside>

      <!-- Form -->
      <div class="reveal" style="--delay:0.1s">
        <form class="form" id="contactForm" novalidate>
          <div class="field">
            <label for="name"><?= e(t('contact.form_name')) ?> <span class="req">*</span></label>
            <input class="input" type="text" id="name" name="name" required maxlength="100" autocomplete="name">
            <span class="error" id="err-name" aria-live="polite"></span>
          </div>
          <div class="field">
            <label for="email"><?= e(t('contact.form_email')) ?> <span class="req">*</span></label>
            <input class="input" type="email" id="email" name="email" required maxlength="120" autocomplete="email">
            <span class="error" id="err-email" aria-live="polite"></span>
          </div>
          <div class="field">
            <label for="subject"><?= e(t('contact.form_subject')) ?> <span class="req">*</span></label>
            <input class="input" type="text" id="subject" name="subject" required maxlength="150">
            <span class="error" id="err-subject" aria-live="polite"></span>
          </div>
          <div class="field">
            <label for="message"><?= e(t('contact.form_message')) ?> <span class="req">*</span></label>
            <textarea class="textarea" id="message" name="message" required maxlength="2000"></textarea>
            <span class="error" id="err-message" aria-live="polite"></span>
          </div>
          <button class="btn btn-primary" type="submit" id="submitBtn"><?= e(t('contact.form_submit')) ?></button>
          <p class="form-status" id="formStatus" role="status" aria-live="polite"></p>
        </form>
      </div>
    </div>
  </div>
</section>

<script src="assets/js/contact.js" defer></script>
<?php require __DIR__ . '/includes/footer.php'; ?>
```

- [ ] **Step 2: Lint and render-check**

```cmd
php -l contact.php
curl -s http://localhost:8000/contact.php | findstr /i "contactForm"
```
Expected: `No syntax errors detected`; a line containing `contactForm`.

- [ ] **Step 3: Commit**

```cmd
git add contact.php
git commit -m "feat: build contact page with info and AJAX form"
```

---

## Task 11: Contact form API handler

**Files:**
- Create: `api/contact.php`

- [ ] **Step 1: Write `api/contact.php`**

```php
<?php
// Contact form endpoint. Accepts JSON or form-encoded POST, returns JSON.
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'method_not_allowed']);
    exit;
}

// Read body (JSON preferred, fall back to form-encoded).
$raw = file_get_contents('php://input');
$input = json_decode($raw, true);
if (!is_array($input)) {
    $input = $_POST;
}

function clean(string $v): string {
    return trim($v);
}

$name = clean((string)($input['name'] ?? ''));
$email = clean((string)($input['email'] ?? ''));
$subject = clean((string)($input['subject'] ?? ''));
$message = clean((string)($input['message'] ?? ''));

$errors = [];
if ($name === '' || mb_strlen($name) > 100) { $errors['name'] = 'invalid'; }
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 120) { $errors['email'] = 'invalid'; }
if ($subject === '' || mb_strlen($subject) > 150) { $errors['subject'] = 'invalid'; }
if ($message === '' || mb_strlen($message) > 2000) { $errors['message'] = 'invalid'; }

if ($errors) {
    http_response_code(422);
    echo json_encode(['ok' => false, 'errors' => $errors]);
    exit;
}

// Persist to data/messages.json (best-effort).
$record = [
    'name' => $name,
    'email' => $email,
    'subject' => $subject,
    'message' => $message,
    'ip' => $_SERVER['REMOTE_ADDR'] ?? '',
    'ua' => $_SERVER['HTTP_USER_AGENT'] ?? '',
    'time' => date('c'),
];

$dir = __DIR__ . '/../data';
$file = $dir . '/messages.json';
$all = [];
if (is_file($file)) {
    $decoded = json_decode((string)file_get_contents($file), true);
    if (is_array($decoded)) { $all = $decoded; }
}
$all[] = $record;

$saved = false;
if (is_dir($dir) || @mkdir($dir, 0775, true)) {
    $saved = (bool)file_put_contents($file, json_encode($all, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE), LOCK_EX);
}

// Attempt email (non-fatal if it fails).
$to = 'afynimationdary@gmail.com';
$mailSubject = '[Portfolio] ' . $subject;
$mailBody = "Name: $name\nEmail: $email\nSubject: $subject\n\n$message\n";
$headers = "From: Portfolio <no-reply@" . ($_SERVER['HTTP_HOST'] ?? 'localhost') . ">\r\n";
$headers .= "Reply-To: $name <$email>\r\n";
$headers .= "Content-Type: text/plain; charset=utf-8\r\n";
if ($saved) {
    @mail($to, $mailSubject, $mailBody, $headers); // best-effort; ignore failure
}

if (!$saved) {
    http_response_code(500);
    echo json_encode(['ok' => false, 'error' => 'persist_failed']);
    exit;
}

echo json_encode(['ok' => true]);
```

- [ ] **Step 2: Test the endpoint with curl (valid + invalid)**

```cmd
curl -s -X POST http://localhost:8000/api/contact.php -H "Content-Type: application/json" -d "{\"name\":\"\",\"email\":\"bad\",\"subject\":\"\",\"message\":\"\"}"
```
Expected: JSON with `"ok":false` and `"errors"` object, HTTP 422.

```cmd
curl -s -X POST http://localhost:8000/api/contact.php -H "Content-Type: application/json" -d "{\"name\":\"Test User\",\"email\":\"test@example.com\",\"subject\":\"Hello\",\"message\":\"This is a test message.\"}"
```
Expected: JSON `{"ok":true}`, HTTP 200. Then verify file written:
```cmd
type data\messages.json
```
Expected: JSON array containing the test record.

Clean up the test record by deleting `data\messages.json` afterward (it's gitignored):
```cmd
del data\messages.json
```

- [ ] **Step 3: Commit**

```cmd
git add api\contact.php
git commit -m "feat: add contact form API handler with validation, JSON storage, and email"
```

---

## Task 12: JavaScript — main, i18n, contact

**Files:**
- Create: `assets/js/main.js`
- Create: `assets/js/i18n.js`
- Create: `assets/js/contact.js`

- [ ] **Step 1: Write `assets/js/main.js`**

```javascript
// Navbar scrolled state, mobile menu toggle, reveal-on-scroll observer.
(function () {
  'use strict';

  // Navbar shadow on scroll
  var navbar = document.getElementById('navbar');
  function onScroll() {
    if (!navbar) return;
    if (window.scrollY > 10) { navbar.classList.add('is-scrolled'); }
    else { navbar.classList.remove('is-scrolled'); }
  }
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();

  // Mobile menu
  var toggle = document.getElementById('navToggle');
  var menu = document.getElementById('navMenu');
  if (toggle && menu) {
    toggle.addEventListener('click', function () {
      var open = toggle.getAttribute('aria-expanded') === 'true';
      toggle.setAttribute('aria-expanded', String(!open));
      menu.classList.toggle('open', !open);
    });
    menu.querySelectorAll('a').forEach(function (a) {
      a.addEventListener('click', function () {
        toggle.setAttribute('aria-expanded', 'false');
        menu.classList.remove('open');
      });
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        toggle.setAttribute('aria-expanded', 'false');
        menu.classList.remove('open');
      }
    });
  }

  // Reveal on scroll
  var reveals = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window && reveals.length) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('is-visible');
          io.unobserve(entry.target);
        }
      });
    }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
    reveals.forEach(function (el) { io.observe(el); });
  } else {
    reveals.forEach(function (el) { el.classList.add('is-visible'); });
  }
})();
```

- [ ] **Step 2: Write `assets/js/i18n.js`**

Note: language switching is primarily server-side (links with `?lang=`). This script only stores a hint so future JS-only navigation could preserve it. It is intentionally minimal and is loaded only where needed; the footer already loads `main.js`. We include `i18n.js` for completeness but it is optional — wire it in `footer.php` only if desired. For now, keep it as a no-op-safe file:

```javascript
// i18n enhancement hook. Server-side (?lang=) handles the actual switch.
// This script keeps client-side state in sync (e.g., for future SPA-like nav)
// and is safe to load on any page.
(function () {
  'use strict';
  var params = new URLSearchParams(window.location.search);
  var lang = params.get('lang');
  if (lang === 'id' || lang === 'en') {
    document.cookie = 'lang=' + lang + ';path=/;max-age=2592000;SameSite=Lax';
  }
})();
```

- [ ] **Step 3: Write `assets/js/contact.js`**

```javascript
(function () {
  'use strict';

  var form = document.getElementById('contactForm');
  if (!form) return;

  var btn = document.getElementById('submitBtn');
  var status = document.getElementById('formStatus');

  // Localized strings are injected via data attributes on the form element fallback.
  var STR = {
    sending: btn ? btn.dataset.sending || 'Sending...' : 'Sending...',
    submit: btn ? btn.dataset.label || 'Send Message' : 'Send Message',
    success: status ? status.dataset.success || 'Message sent!' : 'Message sent!',
    error: status ? status.dataset.error || 'Something went wrong.' : 'Something went wrong.'
  };

  function setError(field, msg) {
    var errEl = document.getElementById('err-' + field);
    var wrap = form.querySelector('[name="' + field + '"]');
    if (errEl) { errEl.textContent = msg || ''; }
    if (wrap && wrap.parentElement) {
      if (msg) { wrap.parentElement.classList.add('invalid'); }
      else { wrap.parentElement.classList.remove('invalid'); }
    }
  }

  function clearErrors() {
    ['name', 'email', 'subject', 'message'].forEach(function (f) { setError(f, ''); });
  }

  function validate() {
    var ok = true;
    clearErrors();
    var name = form.name.value.trim();
    var email = form.email.value.trim();
    var subject = form.subject.value.trim();
    var message = form.message.value.trim();
    var emailRe = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    if (!name) { setError('name', '!'); ok = false; }
    if (!email || !emailRe.test(email)) { setError('email', '!'); ok = false; }
    if (!subject) { setError('subject', '!'); ok = false; }
    if (!message) { setError('message', '!'); ok = false; }
    return ok;
  }

  // Live clearing of error on input
  ['name', 'email', 'subject', 'message'].forEach(function (f) {
    var el = form[f];
    if (el) { el.addEventListener('input', function () { setError(f, ''); }); }
  });

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    status.textContent = '';
    status.className = 'form-status';
    if (!validate()) {
      status.textContent = STR.error;
      status.className = 'form-status err';
      return;
    }

    btn.disabled = true;
    btn.dataset.orig = btn.textContent;
    btn.textContent = STR.sending;

    var payload = {
      name: form.name.value.trim(),
      email: form.email.value.trim(),
      subject: form.subject.value.trim(),
      message: form.message.value.trim()
    };

    fetch('api/contact.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(payload)
    })
      .then(function (r) { return r.json().then(function (body) { return { ok: r.ok, body: body }; }); })
      .then(function (res) {
        if (res.ok && res.body && res.body.ok === true) {
          form.reset();
          status.textContent = STR.success;
          status.className = 'form-status ok';
        } else {
          if (res.body && res.body.errors) {
            Object.keys(res.body.errors).forEach(function (f) { setError(f, '!'); });
          }
          status.textContent = STR.error;
          status.className = 'form-status err';
        }
      })
      .catch(function () {
        status.textContent = STR.error;
        status.className = 'form-status err';
      })
      .finally(function () {
        btn.disabled = false;
        btn.textContent = STR.submit;
      });
  });
})();
```

- [ ] **Step 4: Wire localized data attributes into the contact form button/status**

Edit `contact.php`: replace the submit button and status lines so JS picks up the localized strings:

Replace:
```php
          <button class="btn btn-primary" type="submit" id="submitBtn"><?= e(t('contact.form_submit')) ?></button>
          <p class="form-status" id="formStatus" role="status" aria-live="polite"></p>
```
With:
```php
          <button class="btn btn-primary" type="submit" id="submitBtn"
                  data-label="<?= e(t('contact.form_submit')) ?>"
                  data-sending="<?= e(t('contact.form_sending')) ?>"><?= e(t('contact.form_submit')) ?></button>
          <p class="form-status" id="formStatus" role="status" aria-live="polite"
             data-success="<?= e(t('contact.success')) ?>"
             data-error="<?= e(t('contact.error')) ?>"></p>
```

- [ ] **Step 5: Load `i18n.js` in footer (before `main.js`)**

Edit `includes/footer.php`. Replace:
```php
<script src="assets/js/main.js" defer></script>
```
With:
```php
<script src="assets/js/i18n.js" defer></script>
<script src="assets/js/main.js" defer></script>
```

- [ ] **Step 6: Verify JS files have no syntax errors (node)**

```cmd
node --check assets\js\main.js
node --check assets\js\i18n.js
node --check assets\js\contact.js
```
Expected: no output (success). If `node` is unavailable, skip — JS will be validated by browser at runtime.

- [ ] **Step 7: Commit**

```cmd
git add assets\js\main.js assets\js\i18n.js assets\js\contact.js contact.php includes\footer.php
git commit -m "feat: add main, i18n, and contact JS; wire localized strings"
```

---

## Task 13: 404 page + .htaccess

**Files:**
- Create: `404.php`
- Create: `.htaccess`

- [ ] **Step 1: Write `404.php`**

```php
<?php
require_once __DIR__ . '/config.php';
$page = '404';
http_response_code(404);
$pageTitle = '404 — ' . t('site.name');
$pageDescription = t('error.404_text');
require __DIR__ . '/includes/header.php';
?>
<section class="section">
  <div class="container">
    <div class="error-wrap reveal">
      <div class="code"><?= e(t('error.404_title')) ?></div>
      <p><?= e(t('error.404_text')) ?></p>
      <a href="index.php" class="btn btn-primary"><?= e(t('error.404_back')) ?></a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
```

- [ ] **Step 2: Write `.htaccess`**

```apache
ErrorDocument 404 /404.php

# Optional pretty URLs (works if mod_rewrite enabled; non-essential for local dev)
<IfModule mod_rewrite.c>
  RewriteEngine On
  # No aggressive rewrites — keep URLs as index.php etc. for simplicity & portability.
</IfModule>
```

- [ ] **Step 3: Lint 404**

```cmd
php -l 404.php
curl -s http://localhost:8000/404.php | findstr /i "404"
```
Expected: `No syntax errors detected`; line containing `404`.

- [ ] **Step 4: Commit**

```cmd
git add 404.php .htaccess
git commit -m "feat: add 404 error page and .htaccess"
```

---

## Task 14: SVG assets (favicon, og-image, avatar, project icons)

**Files:**
- Create: `assets/img/favicon.svg`
- Create: `assets/img/og-image.svg`
- Create: `assets/img/avatar.svg`
- Create: `assets/img/project-gudanggo.svg`
- Create: `assets/img/project-reservasi.svg`

- [ ] **Step 1: Write `assets/img/favicon.svg`**

```svg
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 64 64">
  <rect width="64" height="64" rx="12" fill="#0A0A0A"/>
  <text x="32" y="42" font-family="'Space Grotesk', Arial, sans-serif" font-size="30" font-weight="700" text-anchor="middle" fill="#FACC15">A</text>
  <circle cx="50" cy="46" r="4" fill="#FACC15"/>
</svg>
```

- [ ] **Step 2: Write `assets/img/avatar.svg`** (geometric AFY placeholder, 400×400)

```svg
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 400 400" width="400" height="400" role="img" aria-label="Ahmad Fathi Yakan">
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0" stop-color="#1C1C1C"/>
      <stop offset="1" stop-color="#0A0A0A"/>
    </linearGradient>
    <pattern id="grid" width="40" height="40" patternUnits="userSpaceOnUse">
      <path d="M40 0H0V40" fill="none" stroke="#FACC15" stroke-opacity="0.08" stroke-width="1"/>
    </pattern>
  </defs>
  <rect width="400" height="400" fill="url(#g)"/>
  <rect width="400" height="400" fill="url(#grid)"/>
  <circle cx="200" cy="200" r="120" fill="none" stroke="#FACC15" stroke-width="2" stroke-opacity="0.5"/>
  <circle cx="200" cy="200" r="90" fill="#FACC15" fill-opacity="0.06"/>
  <text x="200" y="225" font-family="'Space Grotesk', Arial, sans-serif" font-size="84" font-weight="700" text-anchor="middle" fill="#FACC15">AFY</text>
  <rect x="0" y="380" width="400" height="3" fill="#FACC15"/>
</svg>
```

- [ ] **Step 3: Write `assets/img/og-image.svg`** (1200×630)

```svg
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 630" width="1200" height="630" role="img" aria-label="Ahmad Fathi Yakan — Portfolio">
  <rect width="1200" height="630" fill="#0A0A0A"/>
  <rect x="60" y="60" width="1080" height="510" fill="none" stroke="#2A2A2A" stroke-width="1"/>
  <text x="80" y="180" font-family="'JetBrains Mono', monospace" font-size="24" fill="#FACC15" letter-spacing="4">PORTFOLIO</text>
  <text x="80" y="320" font-family="'Space Grotesk', Arial, sans-serif" font-size="92" font-weight="700" fill="#F5F5F5">Ahmad Fathi</text>
  <text x="80" y="410" font-family="'Space Grotesk', Arial, sans-serif" font-size="92" font-weight="700" fill="#FACC15">Yakan.</text>
  <text x="80" y="480" font-family="'Inter', Arial, sans-serif" font-size="28" fill="#A1A1AA">Front-End Developer &amp; Web Designer</text>
  <rect x="80" y="520" width="80" height="4" fill="#FACC15"/>
</svg>
```

- [ ] **Step 4: Write `assets/img/project-gudanggo.svg`** (warehouse/box icon)

```svg
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" width="80" height="80" role="img" aria-label="GudangGo">
  <rect width="80" height="80" rx="14" fill="#141414"/>
  <path d="M16 34 L40 18 L64 34 V62 H16 Z" fill="none" stroke="#FACC15" stroke-width="2.5" stroke-linejoin="round"/>
  <rect x="33" y="44" width="14" height="18" fill="#FACC15" fill-opacity="0.18" stroke="#FACC15" stroke-width="2"/>
  <line x1="16" y1="34" x2="64" y2="34" stroke="#FACC15" stroke-width="2"/>
</svg>
```

- [ ] **Step 5: Write `assets/img/project-reservasi.svg`** (calendar/booking icon)**

```svg
<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 80 80" width="80" height="80" role="img" aria-label="Restaurant Reservation">
  <rect width="80" height="80" rx="14" fill="#141414"/>
  <rect x="18" y="22" width="44" height="40" rx="6" fill="none" stroke="#FACC15" stroke-width="2.5"/>
  <line x1="18" y1="34" x2="62" y2="34" stroke="#FACC15" stroke-width="2"/>
  <line x1="29" y1="18" x2="29" y2="26" stroke="#FACC15" stroke-width="2.5" stroke-linecap="round"/>
  <line x1="51" y1="18" x2="51" y2="26" stroke="#FACC15" stroke-width="2.5" stroke-linecap="round"/>
  <circle cx="40" cy="48" r="4" fill="#FACC15"/>
</svg>
```

- [ ] **Step 6: Verify SVGs are well-formed XML**

```cmd
for %f in (assets\img\favicon.svg assets\img\avatar.svg assets\img\og-image.svg assets\img\project-gudanggo.svg assets\img\project-reservasi.svg) do @python -c "import xml.dom.minidom,sys; xml.dom.minidom.parse('%f'); print('OK %f')"
```
Expected: prints `OK` for each file. (If python unavailable, visually check at `http://localhost:8000/assets/img/favicon.svg`.)

- [ ] **Step 7: Commit**

```cmd
git add assets\img\favicon.svg assets\img\avatar.svg assets\img\og-image.svg assets\img\project-gudanggo.svg assets\img\project-reservasi.svg
git commit -m "feat: add SVG assets (favicon, avatar, og-image, project icons)"
```

---

## Task 15: README

**Files:**
- Create: `README.md`

- [ ] **Step 1: Write `README.md`**

````markdown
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
````

- [ ] **Step 2: Commit**

```cmd
git add README.md
git commit -m "docs: add README with run, edit, and deploy instructions"
```

---

## Task 16: Final verification (full smoke test)

- [ ] **Step 1: Ensure server running**

```cmd
php -S localhost:8000
```
(Keep running in a terminal.)

- [ ] **Step 2: Lint every PHP file**

```cmd
for %f in (config.php index.php about.php projects.php contact.php 404.php api\contact.php includes\functions.php includes\header.php includes\navbar.php includes\footer.php lang\id.php lang\en.php data\profile.php data\projects.php data\experiences.php) do @php -l "%f"
```
Expected: `No syntax errors detected` for every file.

- [ ] **Step 3: Smoke-test each page (HTTP 200 + key content)**

```cmd
curl -s -o nul -w "home %%{http_code}\n" http://localhost:8000/index.php
curl -s -o nul -w "about %%{http_code}\n" http://localhost:8000/about.php
curl -s -o nul -w "projects %%{http_code}\n" http://localhost:8000/projects.php
curl -s -o nul -w "contact %%{http_code}\n" http://localhost:8000/contact.php
curl -s -o nul -w "404 %%{http_code}\n" http://localhost:8000/404.php
curl -s -o nul -w "css %%{http_code}\n" http://localhost:8000/assets/css/base.css
curl -s -o nul -w "js %%{http_code}\n" http://localhost:8000/assets/js/main.js
curl -s -o nul -w "svg %%{http_code}\n" http://localhost:8000/assets/img/avatar.svg
```
Expected: every line shows `200`.

- [ ] **Step 4: Verify bilingual switching**

```cmd
curl -s "http://localhost:8000/index.php?lang=en" | findstr /i "View My Work"
curl -s "http://localhost:8000/index.php?lang=id" | findstr /i "Lihat Karya"
```
Expected: English shows `View My Work`; Indonesian shows `Lihat Karya`.

- [ ] **Step 5: Verify form endpoint end-to-end**

```cmd
curl -s -X POST http://localhost:8000/api/contact.php -H "Content-Type: application/json" -d "{\"name\":\"Smoke Test\",\"email\":\"smoke@test.com\",\"subject\":\"Final check\",\"message\":\"end to end test\"}"
```
Expected: `{"ok":true}`. Verify storage:
```cmd
type data\messages.json
```
Then remove test artifact:
```cmd
del data\messages.json
```

- [ ] **Step 6: Manual browser check (visual)**

Open `http://localhost:8000/` in a browser. Confirm:
- Black background with subtle grid, yellow accents.
- Navbar sticky, links highlight on hover, lang toggle works (reloads in other language).
- Hero shows name, tagline, two CTAs, avatar.
- Sections reveal on scroll.
- Mobile view (resize <768px): hamburger menu opens/closes.
- Projects page shows 2 cards with tech chips.
- Contact form: submit empty → shows error styling; valid submit → success message + record in `messages.json`.

- [ ] **Step 7: Commit any final fixes**

```cmd
git add -A
git commit -m "chore: final smoke test pass" --allow-empty
```

---

## Self-Review Notes

**Spec coverage:** Every spec section maps to tasks:
- Visual system (palette, fonts, layout) → Task 3 (base.css).
- Components (btn, chip, card, navbar, footer, form) → Task 4.
- 5 pages + 404 → Tasks 7–10, 13.
- i18n (ID/EN, `?lang=`, cookie) → Tasks 1, 6.
- Data from CV (profile, projects, experiences) → Task 2.
- Contact form (validate + JSON + mail) → Tasks 10, 11.
- Animations (reveal, mobile menu, navbar scroll, reduced-motion) → Task 12 + base.css.
- Responsive breakpoints → base.css + components.css media queries.
- SEO/OG/a11y → Task 5 header, semantic HTML throughout.
- No-DB, no-framework, placeholder assets → honored throughout.

**Consistency check:** `t()` dot keys used in pages match keys defined in `lang/*.php` (home.hero_*, about.*, projects.*, contact.*, error.404_*). Data fields read in pages (`profile['tagline']`, `p['subtitle']`, `exp['bullets']`) match structure in `data/*.php`. Helpers `loc()` and `loc_arr()` both defined in functions.php. `loc_arr()` added in Task 8 (used by about + projects).

**No placeholders:** every step contains real code/commands. No "TODO".
