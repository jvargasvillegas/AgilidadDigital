# CLAUDE.md — Agilidad Digital Website

> **SEO Knowledge Base:** All SEO decisions, current title/meta/H1 values, technical implementation details, and rules for future changes are documented in [`SEO.md`](SEO.md). Read it before proposing any SEO-related change.

## Project Overview

Official website for **Agilidad Digital**, a boutique digital transformation consultancy targeting PyMEs in LATAM and the USA. Services focus on cloud strategy, process automation, AI integration, systems integration, and enterprise software development.

- **Languages:** Spanish (primary) + English (full bilingual)
- **Type:** PHP — server-side includes, session-based i18n, contact form processing
- **Template base:** Porto Multipurpose HTML Template — reference only at `template/`
- **Status:** Released and live

---

## Project Structure

```
AgilidadDigital/
├── index.php               ← Homepage
├── nosotros.php            ← About
├── metodologia.php         ← Methodology
├── como-te-ayudamos.php    ← How we help
├── servicios.php           ← Services catalog
├── contacto.php            ← Contact + form processing
│
├── includes/
│   ├── header.php          ← Shared header, nav, language switcher
│   ├── footer.php          ← Shared footer
│   └── lang.php            ← Language detection + lang_switch_url() helper
│
├── lang/
│   ├── es.php              ← Spanish $t[] array
│   └── en.php              ← English $t[] array (use double-quoted strings for apostrophes)
│
├── css/
│   └── custom.css          ← Brand overrides — primary #0088CC
├── js/
│   └── custom.js           ← Site-specific JS
│
├── vendor/                 ← Porto vendor libs (Bootstrap 5, jQuery, OWL, etc.)
├── theme-css/              ← Porto CSS (theme.css, skins/, demos/)
├── theme-js/               ← Porto JS (theme.js, plugins.min.js, etc.)
│
├── favicon.ico
└── template/               ← Porto source — REFERENCE ONLY, never edit
```

> **Rule:** Never modify anything inside `template/`. All customization goes in `css/custom.css`, `js/custom.js`, the PHP page files, or `includes/`.

---

## Bilingual i18n Architecture

### How it works

1. `includes/lang.php` is `require_once`'d at the top of every page
2. It reads `?lang=es` or `?lang=en` from the URL and persists in `$_SESSION['lang']`
3. It loads `lang/es.php` or `lang/en.php` into `$t[]`
4. It defines `lang_switch_url($targetLang)` — appends `?lang=` to current URL
5. Every page also sets `$activePage`, `$pageTitle`, `$pageDesc` before requiring `includes/header.php`

### Inline bilingual pattern

```php
<?php if ($lang === 'en'): ?>
<p>English text here.</p>
<?php else: ?>
<p>Texto en español aquí.</p>
<?php endif; ?>
```

### lang/en.php — critical note

Always use **double-quoted PHP strings** for any value containing an apostrophe:

```php
// ✓ correct
'nav_contact' => "Let's Talk",

// ✗ wrong — Python escapes \\' before writing, leaving bare ' in PHP
'nav_contact' => 'Let\'s Talk',
```

### Language switcher

Located in `includes/header.php` top bar. Inactive button uses `color: #777; border: 1px solid #ccc;` — **do not revert to white** (white-on-white is invisible on the light header).

---

## Page Boilerplate

Every page starts with:

```php
<?php
require_once 'includes/lang.php';
$activePage = 'home';          // matches key in $pages array in header.php
$pageTitle  = $t['index_title'];
$pageDesc   = $t['index_meta_desc'];
require 'includes/header.php';
?>
```

And ends with:

```php
<?php require 'includes/footer.php'; ?>
```

---

## Asset Path Convention (Deployed)

Assets are flattened to root-relative paths. **Do not use `template/HTML/` prefixes.**

| Asset type | Path |
|---|---|
| Bootstrap, jQuery, plugins | `vendor/...` |
| Porto core CSS | `theme-css/theme.css`, `theme-css/theme-elements.css`, etc. |
| Porto demo CSS | `theme-css/demos/demo-digital-agency-2.css` |
| Porto skin CSS | `theme-css/skins/skin-digital-agency-2.css`, `theme-css/skins/default.css` |
| Porto JS | `theme-js/theme.js`, `theme-js/theme.init.js` |
| Vendor plugins bundle | `vendor/plugins/js/plugins.min.js` |
| Brand CSS | `css/custom.css` (loaded last — overrides everything) |
| Brand JS | `js/custom.js` |

### CSS Load Order (matters for specificity)

1. `vendor/bootstrap/css/bootstrap.min.css`
2. `vendor/fontawesome-free/css/all.min.css`
3. Animate, Simple Line Icons, OWL, Magnific Popup vendor CSS
4. `theme-css/theme.css` + `theme-elements.css` + `theme-blog.css` + `theme-shop.css`
5. `theme-css/demos/demo-digital-agency-2.css`
6. `theme-css/skins/skin-digital-agency-2.css`
7. `theme-css/skins/default.css` ← Porto overrides `--secondary` to salmon `#e36159` here
8. `css/custom.css` ← **our overrides, loaded last**

---

## Brand Guidelines

| Property | Value |
|---|---|
| Agency name | Agilidad Digital |
| Tagline | "Tu aliado en cloud, automatización e inteligencia artificial" |
| Primary color | `#0088CC` (blue) |
| Dark | `#292929` / `bg-color-dark` |
| Grey | `#e0e1e5` / `bg-color-grey` |
| Font | Poppins (headings, body) + Lora (italic accents via `.alternative-font`) |
| Phone | +(506) 8845 7225 |
| LinkedIn | https://www.linkedin.com/in/jonathan-vargas-villegas/ |

---

## Known CSS Fixes in custom.css

These fixes exist in `css/custom.css` — do not remove them:

### Footer background color
```css
#footer { background-color: #292929 !important; border-top: 3px solid #0088CC; }
```
**Why:** Porto `default.css` (loaded last before ours) overrides `--secondary` to salmon `#e36159` and applies it to `#footer` with `!important`. Our rule must also use `!important`.

### White stripe under page headers
```css
.page-header.page-header-classic::after { display: none; }
```
**Why:** Porto's `.page-header-classic::after` pseudo-element renders a 5px white bar below section headers.

---

## Porto Class Reference

### Service / Feature Boxes

**Safe pattern** (no overflow bleeding):
```html
<div class="featured-box featured-box-no-borders featured-box-effect-4">
  <div class="box-content">
    <div style="width:54px;height:54px;border-radius:50%;background:#0088CC;display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
      <i class="fas fa-cloud" style="color:#fff;font-size:1.4rem;"></i>
    </div>
    <h4>Title</h4>
    <p>Description</p>
  </div>
</div>
```

**Avoid** `icon-featured` class with `featured-boxes-flat` — causes icon overflow bleeding outside card bounds.

### Appear Animations (scroll-triggered)

```html
<div class="appear-animation"
     data-appear-animation="fadeInUpShorter"
     data-appear-animation-delay="200">
```

Common values: `fadeInUpShorter`, `fadeInRightShorter`, `fadeInLeftShorter`, `maskUp`, `zoomIn`, `fadeIn`

Use `data-plugin-options="{'forceAnimation': true}"` to trigger on page load.

### Counters

```html
<strong data-to="120" data-append="+"
        data-plugin-counter
        data-plugin-options="{'decimalPlaces': 0, 'duration': 1.5}">0</strong>
```

### OWL Carousel

```html
<div class="owl-carousel owl-theme"
     data-plugin-options="{'items': 1, 'margin': 0, 'loop': true, 'nav': false, 'dots': true, 'autoplay': true, 'autoplayTimeout': 5000}">
```

### Angled Sections

```html
<section class="section section-angled bg-dark">
  <div class="section-angled-layer-bottom section-angled-layer-increase-angle bg-light"></div>
  <div class="section-angled-content h-100"><!-- content --></div>
</section>
```

---

## Contact Form (contacto.php)

Full PHP processing with:
- CSRF token (`$_SESSION['csrf_token']` generated on GET, validated on POST)
- Honeypot field (`website` input — must be empty)
- `mail()` delivery to configured address
- PRG (Post-Redirect-Get) on success to prevent form resubmission
- Bilingual validation error messages via `$t[]`

File permissions on server must be `644`.

---

## File Writing Notes

When writing or editing PHP files with Spanish characters (ñ, á, é, í, ó, ú, ¿, ¡):

- **Edit tool** fails to match strings containing tabs + Spanish chars — use Python3 instead
- Always write with `encoding='utf-8'`
- For `lang/en.php`, use double-quoted PHP strings for values with apostrophes

```python
with open('path/to/file.php', 'w', encoding='utf-8') as f:
    f.write(content)
```

---

## Homepage Messaging (index.php)

The homepage is **problem-led, not capability-led**:
1. Hero — partnership + cloud/AI framing
2. Pain points — 6 universal SMB operational problems
3. Bridge — "do any of these sound familiar?"
4. Services — 6 cards (diagnosis, integration, automation, BI, custom software, cloud strategy)
5. Methodology — agile approach + long-term partner positioning
6. Stats — counters
7. Testimonials — OWL carousel
8. Contact CTA

**Positioning:** Cloud = practical operational enabler, not technology pitch. AI = applied where it adds real value, not forced.

---

## Page Section Map

| Page | Key Sections |
|---|---|
| `index.php` | Hero, Pain Points, Services (6 cards), Methodology (4 steps + pillars), Stats, Testimonials, CTA |
| `nosotros.php` | Page header, About story, Team/values, Stats |
| `metodologia.php` | Page header, 4-step process detail, Principles |
| `como-te-ayudamos.php` | Page header, Problem→Solution blocks, Use cases |
| `servicios.php` | Page header, Full services grid (all services with detail) |
| `contacto.php` | Page header, Contact form, Contact info |
