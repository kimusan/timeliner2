# timeliner2

Modernized version of the original Timeliner WordPress theme, maintained by Kim Schulz.

## Credits

- Current maintainer: Kim Schulz `<kim@schulz.dk>`
- Project URI: <https://github.com/kimusan/timeliner2>
- Based on the original Timeliner theme by DJMiMi

## Goals

This fork keeps the visual design of Timeliner while modernizing internals for current and upcoming WordPress versions (tested toward WordPress 6.9+ and prepared for 7.x compatibility work).

## What Has Been Modernized

- Native WordPress settings page (no legacy options framework dependency)
- Tabbed settings UI with logical groups
- Live design controls in WordPress Customizer (`Appearance -> Customize -> Timeliner Live Design`)
- Extended Customizer typography controls for title/headline/body size and color
- WordPress media picker for image fields
- WordPress color picker for color fields
- Image previews in settings UI
- Theme foundations via `theme.json`
- Improved security/sanitization in options and AJAX handlers
- Accessibility baseline improvements (visible keyboard focus, reduced-motion handling, better form semantics)
- Better resilience around optional legacy components
- Additional widget area in top menu (right side)
- Bundled `Timeliner Live Search` widget with AJAX-powered instant results
- Translation catalogs for:
  - English (default)
  - Danish (`da_DK`)
  - German (`de_DE`)
  - Spanish (`es_ES`)

## Requirements

- WordPress 6.0+
- PHP 7.4+ (PHP 8.x recommended)

## Installation

1. Copy or clone this theme into:
   - `wp-content/themes/timeliner`
2. Activate the theme in:
   - `Appearance -> Themes`
3. Configure options in:
   - `Appearance -> Timeliner Settings`

## Upgrading From the Old Timeliner Theme

If your site already uses the older Timeliner version, switching to this fork should work with minimal setup because existing option keys are preserved.

You may still want to review:

- Header/logo settings
- Contact page details and map embed URL
- Social links
- Footer controls
- Performance toggles
- Open Graph / X Card metadata controls
- Top menu right widget area content

## Settings Overview

`Appearance -> Timeliner Settings` now includes tabs:

- Branding
- Appearance
- Typography
- SEO
- Schema
- Integrations
- Contact
- Social
- Footer
- Timeline
- Images
- Performance
- Maintenance

### New Contact and Social Options

You can now manage:

- Contact phone
- Public contact email
- Contact address
- Location label
- Map embed URL (for the contact page)
- Social links (Facebook, X, LinkedIn, Instagram, YouTube, GitHub, Mastodon, ActivityPub, Bluesky)
- Contact page block toggles (contact info, social links, map)
- Footer text and optional footer social links
- Performance toggles (disable Google Fonts, Modernizr, preloader)
- Query-aware conditional loading for gallery/slider assets based on currently queried content
- Performance diagnostics panel in theme settings (asset toggles + local mirror health)
- One-click performance profiles: `Balanced`, `Fast`, `Privacy First`
- Timeliner block pattern category with starter content patterns
- Image delivery controls for loading, decoding, fetchpriority, and eager-above-fold count
- Privacy mode profiles:
  - `Strict`: blocks third-party requests (Google Fonts, legacy CDN shims, map embeds)
  - `Local Mirror`: uses locally mirrored copies of supported external assets
- SEO social metadata defaults (Open Graph + X card + fallback image)
- Context-aware social metadata fallback logic for home, archive, search, singular, and 404 contexts
- JSON-LD schema controls (Organization/Person + WebSite, SearchAction, sameAs, optional Article + BreadcrumbList)
- Schema validation guidance in settings to streamline Rich Results and Schema.org checks
- Timeline archive navigation mode setting (`Load More Button` or `Numbered Pagination`)
- Optional timeline year filter control for archive views
- Configurable related-posts section on single posts (same-category first with random fallback)
- Maintenance tab with settings export/import and per-section reset actions
- Import preview mode showing changed keys before applying settings
- Full "Reset All To Defaults" maintenance action with confirmation
- Maintenance system report/changelog panel for support diagnostics
- Extended diagnostics (WP debug state, memory limits, active plugin slugs)
- Maintenance report copy-to-clipboard button in admin
- Header layout variants (`Classic`, `Split Navigation`, `Compact Centered`) with default-preserving behavior
- Optional WordPress login-page branding controls (logo, background image/color, form/button/link colors, logo size, form width, and top spacing)

## Contact Page Enhancements

`Page Contact` template now supports optional output blocks (when configured):

- Contact information block
- Social links block
- Embedded map block

## Translation Workflow

Translation files are in `languages/`:

- `default.po` / `default.mo`
- `da_DK.po` / `da_DK.mo`
- `de_DE.po` / `de_DE.mo`
- `es_ES.po` / `es_ES.mo`

## Quality Checks

- GitHub Actions workflow: `.github/workflows/quality.yml`
- Automated checks on push/PR:
  - PHP lint across all `.php` files
  - PO catalog validation via `msgfmt --check`

When adding or changing translatable strings:

1. Update all `.po` files
2. Compile `.mo` files
3. Commit both source (`.po`) and compiled (`.mo`) files

## Development Notes

- Keep output escaped (`esc_html`, `esc_attr`, `esc_url`)
- Keep option sanitization aligned with field type
- Prefer native WordPress APIs for admin UI and media handling
- Keep backward compatibility for stored option keys where possible

## Roadmap

- Milestone roadmap with effort estimates: `THEME_ROADMAP.md`

## License

GPL-2.1 (see `style.css` / theme header)
