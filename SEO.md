# SEO.md — Agilidad Digital Website
## Knowledge Base: Technical SEO Implementation

> **For any AI or developer working on this project:**
> This file documents a complete, deliberate SEO implementation. Every title, meta description, H1, and technical tag was evaluated and written with specific strategic intent. **Do not modify SEO elements without reading this file first.** Improvised changes can undo months of careful alignment work.

---

## 1. SEO Philosophy Applied

This site follows three core principles:

1. **Title → H1 → body alignment.** Google rewards coherence between the `<title>` tag, the H1, and the body content. All three must use the same keyword vocabulary on each page.

2. **Audience-first keywords.** Every title and meta description names the target audience explicitly: **PyMEs** (Spanish) / **SMBs** (English). This is intentional and must not be removed.

3. **Brand name last in titles.** The pattern is `[keyword descriptor] | Agilidad Digital`, not `Agilidad Digital — [descriptor]`. The old format was reversed and wasted the most visible characters in Google results.

---

## 2. Technical SEO Infrastructure

### robots.txt
File: `robots.txt` (root)

```
User-agent: *
Allow: /
Sitemap: https://agilidaddigital.com/sitemap.xml
```

### sitemap.xml
File: `sitemap.xml` (root)

- 11 URLs total: homepage (1) + 5 pages × 2 languages
- Each `<url>` block includes `xhtml:link` alternates for ES and EN
- Homepage has a single entry at `https://agilidaddigital.com/` (no `?lang=` param)
- All other pages listed with both `?lang=es` and `?lang=en` variants
- Priorities: Home `1.0`, Services `0.9`, core pages `0.8`, Contact `0.7`

### Canonical tags
Generated dynamically in `includes/header.php`:

```php
$baseUrl      = 'https://agilidaddigital.com/';
$currentFile  = basename($_SERVER['PHP_SELF']);
$canonicalUrl = ($currentFile === 'index.php') ? $baseUrl : $baseUrl . $currentFile;
```

- Homepage canonical: `https://agilidaddigital.com/`
- All other pages: `https://agilidaddigital.com/{filename}.php`
- Canonical does **not** include `?lang=` parameter (Spanish is the canonical version)

### hreflang tags
Absolute URLs, generated dynamically in `includes/header.php`:

```php
$hrefEs = $canonicalUrl . '?lang=es';
$hrefEn = $canonicalUrl . '?lang=en';
```

```html
<link rel="alternate" hreflang="es"        href="<?= htmlspecialchars($hrefEs) ?>">
<link rel="alternate" hreflang="en"        href="<?= htmlspecialchars($hrefEn) ?>">
<link rel="alternate" hreflang="x-default" href="<?= htmlspecialchars($hrefEs) ?>">
```

> **Important:** Before this implementation, hreflang used relative `?lang=` URLs. These were invalid for international SEO. They now use full absolute URLs including the page filename.

### Open Graph tags
In `includes/header.php`, all dynamic:

```html
<meta property="og:title"       content="<?= $pageTitle ?? 'Agilidad Digital' ?>">
<meta property="og:description" content="<?= $pageDesc ?? '' ?>">
<meta property="og:type"        content="website">
<meta property="og:url"         content="<?= htmlspecialchars($canonicalUrl) ?>">
```

`og:title`, `og:description`, and `og:url` are automatically correct for every page because they pull from the same `$pageTitle`, `$pageDesc`, and `$canonicalUrl` variables. Updating a page's translation keys automatically updates its OG tags.

**Still pending:** `og:image`, `og:locale`, `og:locale:alternate` — not yet implemented.

### JSON-LD Structured Data
In `includes/header.php`, shared across all pages:

```html
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Organization",
    "name": "Agilidad Digital",
    "url": "https://agilidaddigital.com/",
    "description": "Firma boutique de consultoría tecnológica para PyMEs enfocada en procesos, integración, nube, automatización e inteligencia artificial aplicada."
}
</script>
```

Only confirmed data is included. Do not add `contactPoint`, `sameAs`, `logo`, or `address` until those details are officially confirmed.

---

## 3. Per-Page SEO State (Current, as of March 2026)

All SEO values live in `lang/es.php` and `lang/en.php`. The keys and their current values are:

### index.php — Homepage

| Key | ES Value | EN Value |
|---|---|---|
| `index_title` | Cloud, automatización e IA para PyMEs \| Agilidad Digital | Cloud, Automation & AI for SMBs \| Agilidad Digital |
| `index_meta_desc` | Consultoría tecnológica para PyMEs en LATAM. Cloud, integración de sistemas, automatización e IA aplicada con criterio y resultados concretos. | Boutique tech consultancy for SMBs in LATAM. Cloud strategy, systems integration, process automation, and practical AI, applied with judgment and real results. |

**H1:**
- ES: `Cloud, automatización e IA para una PyME más fuerte`
- EN: `Cloud, automation and AI for a stronger SMB`

**Alignment rationale:** Title, H1, and body all use cloud / automatización / IA / PyME. The H1 preserves the emotional anchor ("más fuerte / stronger") while the title is keyword-forward for search.

---

### nosotros.php — About

| Key | ES Value | EN Value |
|---|---|---|
| `about_title` | Quiénes Somos \| Firma boutique de consultoría tecnológica para PyMEs | About Us \| Boutique Technology Consulting Firm for SMBs |
| `about_meta_desc` | Firma boutique de consultoría tecnológica para PyMEs en LATAM. Especialistas en cloud, integración de sistemas, automatización y software a medida. | Boutique technology consulting firm for SMBs in LATAM. Specialists in cloud, systems integration, automation and custom software. |

**H1:**
- ES: `Quiénes Somos y Cómo Trabajamos`
- EN: `Who We Are and How We Work`

**Alignment rationale:** The page is not a team bio page — it communicates specialties, philosophy, and partner approach. The meta description was rewritten to reflect the actual content (cloud, integration, automation) rather than the previous "meet the team and vision" which was inaccurate.

**Bug fixed:** The PHP file previously referenced `$t['nosotros_title']` and `$t['nosotros_meta_desc']` — keys that did not exist, rendering the title and description empty. Corrected to `$t['about_title']` and `$t['about_meta_desc']`.

---

### metodologia.php — Methodology

| Key | ES Value | EN Value |
|---|---|---|
| `meto_page_title` | Metodología de consultoría tecnológica para PyMEs \| Agilidad Digital | Technology Consulting Methodology for SMBs \| Agilidad Digital |
| `meto_page_meta` | Metodología ágil, transparente y orientada a resultados. Trabajamos como aliados tecnológicos de largo plazo para PyMEs que quieren operar mejor. | Agile, transparent and results-driven methodology. We work as long-term technology partners for SMBs that want to operate with clarity and continuity. |

**H1:**
- ES: `Nuestra metodología de trabajo`
- EN: `Our work methodology`

**Alignment rationale:** The previous meta description described a generic 4-step process indistinguishable from any consultancy. Rewritten to surface the actual differentiators: long-term partnership, transparency, results-orientation, PyME audience.

---

### como-te-ayudamos.php — How We Help

| Key | ES Value | EN Value |
|---|---|---|
| `how_title` | Cómo ayudamos a PyMEs con cloud, integración y automatización \| Agilidad Digital | How We Help SMBs: Cloud, Integration & Automation \| Agilidad Digital |
| `how_meta_desc` | Ayudamos a PyMEs a ordenar procesos, integrar sistemas, automatizar operaciones y fortalecer su base tecnológica con cloud e IA aplicada. | We help SMBs organize processes, integrate systems, automate operations and strengthen their tech foundation with cloud and applied AI. |

**H1:**
- ES: `Cómo ayudamos a tu PyME`
- EN: `How We Help Your SMB`

**Bug fixed (critical):** The PHP file referenced `$t['how_page_title']` and `$t['how_page_meta']` — keys that did not exist. The actual keys are `how_title` and `how_meta_desc`. This meant the page was rendering with the generic fallback title `Agilidad Digital` and an empty meta description. Corrected in `como-te-ayudamos.php` lines 4–5.

---

### servicios.php — Services

| Key | ES Value | EN Value |
|---|---|---|
| `svc_title` | Servicios de cloud, automatización e IA para PyMEs \| Agilidad Digital | Cloud, Automation & AI Services for SMBs \| Agilidad Digital |
| `svc_meta_desc` | Diagnóstico digital, integración de sistemas, automatización, cloud y software a medida. Servicios tecnológicos para PyMEs que quieren operar mejor. | Digital diagnosis, systems integration, automation, cloud strategy, and custom software. Technology services for SMBs that want to operate better. |

**H1:**
- ES: `Servicios tecnológicos para PyMEs`
- EN: `Technology Services for SMBs`

**Alignment rationale:** The previous title was `Agilidad Digital — Servicios` (29 chars, no keywords). The previous meta description was `Portafolio de servicios de transformación digital de Agilidad Digital.` (70 chars, completely generic). Both were replaced with specific, keyword-rich text that reflects the actual service catalog.

---

### contacto.php — Contact

| Key | ES Value | EN Value |
|---|---|---|
| `contact_title` | Contacto \| Consultoría tecnológica para PyMEs — Agilidad Digital | Contact \| Technology Consulting for SMBs — Agilidad Digital |
| `contact_meta_desc` | ¿Tu empresa necesita apoyo en cloud, integración de sistemas o automatización? Cuéntanos tu reto y conversemos sin compromiso. | Does your company need support with cloud, systems integration or automation? Tell us about your challenge and let's talk. |

**H1:**
- ES: `Hablemos de tu proyecto`
- EN: `Let's Talk About Your Project`

**Alignment rationale:** The contact page has a conversion purpose more than an organic ranking purpose. The meta description preserves the open, non-aggressive tone of the original ("Conversemos") while adding the keywords a prospective client might search for (cloud, integración, automatización). The H1 was changed from the noun "Contacto" to an action phrase that mirrors the page's H2 ("Conversemos").

---

## 4. Translation Key Reference (SEO Keys Only)

All SEO strings are in `lang/es.php` and `lang/en.php`. The complete list of SEO-relevant keys:

```
index_title          index_meta_desc
about_title          about_meta_desc
meto_page_title      meto_page_meta
how_title            how_meta_desc
svc_title            svc_meta_desc
contact_title        contact_meta_desc
```

> **Warning:** Key names are not consistent across pages (some use `_title`, some `_page_title`; some use `_meta_desc`, some `_page_meta`). Do not "normalize" them without also updating every PHP file that references them, or you will recreate the empty-title bug that affected nosotros.php and como-te-ayudamos.php.

---

## 5. Rules for Future Changes

### Do not change without re-reading this file:
- Any `<title>` or `meta description` value in `lang/es.php` or `lang/en.php`
- The canonical URL logic in `includes/header.php`
- The hreflang tags in `includes/header.php`
- The JSON-LD block in `includes/header.php`
- `robots.txt` or `sitemap.xml`

### Before proposing a new title or meta description:
1. Check that the proposed text reflects the **actual content** of the page, not a generic description
2. Verify character count: titles 50–65 chars, meta descriptions 130–160 chars
3. Confirm the keyword vocabulary matches what is in the body and H1 of the page
4. Keep **PyMEs** (ES) / **SMBs** (EN) in titles — this is the defined audience signal
5. Keep **brand name last** in titles using the `| Agilidad Digital` pattern

### Before proposing a new H1:
1. The H1 must be coherent with the `<title>` — they should share at least one keyword
2. The H1 should name either the audience (PyMEs/SMBs) or the service category, or both
3. Do not revert to single-word H1s ("Servicios", "Metodología", "Contacto") — these were replaced for good reason

### Language URL structure:
- The site uses **query-string language switching** (`?lang=es`, `?lang=en`)
- This is intentional and consistent with the current architecture
- Do not propose path-based alternatives (`/en/`, `/es/`) without a full migration plan — it would require updating every internal link, the sitemap, hreflang, and canonical tags across the entire site

---

## 6. Known Gaps (Not Yet Implemented)

These items were identified during the SEO audit but not yet implemented:

| Item | Priority | Notes |
|---|---|---|
| `og:image` | P2 | Needs a real brand image asset first |
| `og:locale` / `og:locale:alternate` | P2 | Worth adding once og:image is in place |
| `meta keywords` per-page | P3 | Currently a single static string across all pages — low impact |
| H2 "Cuatro etapas. Un compromiso." → add "tecnológico de largo plazo" | P3 | metodologia.php — small copy addition |
| Lead paragraph EN in nosotros.php | P4 | Uses outdated "digital agency / agile software" language, inconsistent with current brand voice |
| JSON-LD `contactPoint` | P3 | Add once email/phone confirmed as permanent |
| BreadcrumbList JSON-LD schema | P3 | Would reinforce site structure for Google |
