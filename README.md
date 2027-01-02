# SiteTheme (Global Base Theme)

A clean, brand-neutral WordPress parent theme built to pair with the companion **SiteCore** plugin (`wp-content/plugins/sitecore`).

## Architecture Rule
- **SiteTheme (theme)** owns markup, layout, design tokens, and front-end assets.
- **SiteCore (plugin)** owns settings, custom post types, taxonomies, and meta boxes.
- Both work independently without fatal errors.

## Features
- Thin `functions.php` loading `inc/{helpers,setup,enqueue,header-footer,template-tags,template-functions}.php`
- `theme.json` (v3) synced with `assets/css/tokens.css`
- Cache-busted CSS/JS via `filemtime()`, deferred scripts, zero external CDNs
- Accessible custom header (sticky option, top bar, CTA, mobile drawer) and footer (menu, contact, social, copyright `{year}`/`{site}` tokens, back-to-top)
- Seamless per-area switch between **Custom** and **Elementor** header/footer templates (auto-fallback if Elementor is inactive or template is unpublished)
- Templates: `front-page`, `index`, `page`, `page-fullwidth`, `page-canvas`, `page-nosidebar`, `homepage`, `single`, `single-cpt-services`, `archive`, `search`, `404`

## Starting a New Client Project
1. Install and activate `sitetheme` and `sitecore`.
2. Configure **SiteCore** settings (Branding, Contact, Social, Header & Footer).
3. Enable only the Content Types needed for the project.
4. Create a **child theme** (`sitetheme-<client>`) for all client styles, tokens, and template overrides. Never edit `sitetheme` per client.

## Requirements
- WordPress 6.3+ (tested up to 7.2)
- PHP 8.1+
