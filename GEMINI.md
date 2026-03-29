# GEMINI.md — Agilidad Digital Website

> **Operational Mandate:** This file serves as the primary guidance for Gemini CLI when working on the Agilidad Digital project. It inherits the core rules from `CLAUDE.md` and `SEO.md` while optimizing for Gemini's advanced search and analysis capabilities.

## 🚀 Gemini Optimized Workflow

### 1. Research & Contextual Awareness
- **Deep Search:** Utilize `grep_search` to trace variable usage across the entire project before making changes.
- **SEO Alignment:** Always verify changes against `SEO.md`. Use Google Search to research current LATAM/USA PyME tech trends to ensure copy remains relevant and competitive.
- **Dependency Check:** Before adding new libraries, verify if they are already present in `vendor/` or if a lightweight Vanilla JS/CSS alternative is more appropriate.

### 2. Implementation Standards
- **Bilingual Consistency:** Every new feature or content piece **must** have its corresponding translation in both `lang/es.php` and `lang/en.php`.
- **PHP Safety:** Use `require_once` for configuration/logic and `require` for layout pieces (header/footer).
- **Encoding:** All files must be saved in **UTF-8** to preserve Spanish characters.
- **Asset Paths:** Always use root-relative paths (e.g., `/css/custom.css`) to ensure compatibility across nested directories if applicable.

---

## 🛠 Project Architecture (Refined)

### Internationalization (i18n)
- **Logic:** `includes/lang.php` manages the `$_SESSION['lang']` and loads the `$t` translation array.
- **Convention:** Use `$t['key_name']` for all UI strings.
- **Double Quotes:** In `lang/en.php`, use double quotes for strings with apostrophes: `'key' => "Don't forget"`.

### UI & Styling (Porto Template)
- **Primary Color:** `#0088CC` (Blue).
- **Overrides:** `css/custom.css` is the **source of truth** for brand styling. Never modify `theme-css/` files.
- **Porto Classes:** Favor `appear-animation` for engagement and `featured-box` for service cards.

---

## 🔍 SEO & Performance Guidelines

### Technical SEO (Per `SEO.md`)
- **Pattern:** `[Keyword] | Agilidad Digital`.
- **Audience:** Explicitly target **PyMEs** (ES) / **SMBs** (EN).
- **Metadata:** Ensure `$pageTitle` and `$pageDesc` are set before requiring the header.
- **Hreflang:** Absolute URLs are mandatory for international SEO (managed in `includes/header.php`).

### Performance
- **Images:** Use WebP format where possible.
- **Critical CSS:** Keep `custom.css` lean.
- **JS:** Prefer Vanilla JS over jQuery for new small features to reduce execution overhead, though jQuery is available via the template.

---

## 📝 Change Management

1.  **Plan:** Define the scope and verify translations.
2.  **Act:** Surgical edits using `replace` or `write_file`.
3.  **Validate:** 
    - Check ES and EN versions of the page.
    - Validate form submissions (if applicable).
    - Run `grep` to ensure no hardcoded strings remain.
    - Verify Meta tags and Canonical URLs.

---

## 🤖 Gemini Capabilities Utilization

- **Trend Analysis:** Use Google Search to refine blog post titles and meta descriptions for better CTR.
- **Translation Quality:** Gemini will provide natural, context-aware translations, moving beyond literal word-for-word conversion to maintain the brand's professional boutique voice.
- **Refactoring:** Identify redundant CSS/JS and propose clean, modular improvements.
