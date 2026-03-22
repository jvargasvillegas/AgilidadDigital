# Agilidad Digital — Website

Official website for **Agilidad Digital**, a boutique digital transformation consultancy specializing in cloud strategy, process automation, AI integration, and IT consulting for PyMEs in LATAM and the USA.

## Stack

- **PHP** (no framework — server-side includes and i18n logic)
- [Porto Multipurpose HTML Template](https://themeforest.net/item/porto-responsive-html5-template/4106987) (reference only in `template/`)
- Bootstrap 5
- FontAwesome Free v5
- Google Fonts — Poppins + Lora
- jQuery + Porto plugin bundle (OWL Carousel, Magnific Popup, etc.)

## Project Structure

```
AgilidadDigital/
├── index.php               ← Homepage (landing page)
├── nosotros.php            ← About page
├── metodologia.php         ← Methodology page
├── como-te-ayudamos.php    ← How we help you page
├── servicios.php           ← Services catalog page
├── contacto.php            ← Contact page (with PHP form processing)
│
├── includes/
│   ├── header.php          ← Shared bilingual header + nav
│   ├── footer.php          ← Shared bilingual footer
│   └── lang.php            ← Language detection, session, lang_switch_url()
│
├── lang/
│   ├── es.php              ← Spanish translations array
│   └── en.php              ← English translations array
│
├── css/
│   └── custom.css          ← Brand overrides (primary: #0088CC)
├── js/
│   └── custom.js           ← Site-specific scripts
│
├── vendor/                 ← Porto vendor libraries (Bootstrap, jQuery, etc.)
├── theme-css/              ← Porto core CSS (theme.css, skins, demos)
├── theme-js/               ← Porto core JS (theme.js, plugins)
│
├── favicon.ico
└── template/               ← Porto source — REFERENCE ONLY, do not edit
```

## Bilingual Architecture

The site is fully bilingual (Spanish / English). Language detection happens in `includes/lang.php`:

1. A `?lang=es` or `?lang=en` query parameter sets `$_SESSION['lang']`
2. The session persists across all pages
3. Each page loads `$t[]` translation array from `lang/es.php` or `lang/en.php`
4. Inline bilingual blocks use `<?php if ($lang === 'en'): ?> ... <?php else: ?> ... <?php endif; ?>`
5. The language switcher (ES | EN buttons) lives in the shared header

## Pages

| File | Title (ES) | Status |
|---|---|---|
| `index.php` | Inicio | ✅ Live |
| `nosotros.php` | Quiénes Somos | ✅ Live |
| `metodologia.php` | Metodología | ✅ Live |
| `como-te-ayudamos.php` | Cómo te Ayudamos | ✅ Live |
| `servicios.php` | Servicios | ✅ Live |
| `contacto.php` | Contacto | ✅ Live |

## Contact Form

`contacto.php` processes form submissions server-side:
- CSRF token validation
- Honeypot field for spam filtering
- PHP `mail()` for delivery
- PRG (Post-Redirect-Get) pattern to prevent duplicate submissions

## Development

Requires a local PHP server (not plain file:// open):

```bash
# From the project root
php -S localhost:8000
```

Then open [http://localhost:8000](http://localhost:8000).

For live reload, use VS Code **Live Server** with PHP support, or MAMP/XAMPP.

## Customization

- **Brand color:** `css/custom.css` → `--primary: #0088CC`
- **Copy (Spanish):** `lang/es.php`
- **Copy (English):** `lang/en.php`
- **Shared layout:** `includes/header.php` and `includes/footer.php`
- **Page content:** each `*.php` file in the root

## Deployment

All vendor assets are already flattened to root-relative paths (`vendor/`, `theme-css/`, `theme-js/`). Upload the full project directory to your PHP host as-is.

Files to set to `644` permissions after upload: all `.php` files.

> For Claude AI context and detailed technical notes, see [CLAUDE.md](CLAUDE.md).
> For the complete SEO implementation — titles, meta descriptions, H1s, canonical, hreflang, sitemap, and rules for future changes — see [SEO.md](SEO.md).
