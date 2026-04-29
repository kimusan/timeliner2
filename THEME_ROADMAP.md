# timeliner2 Feature Roadmap

## Estimation Scale

- `S` = ~0.5-1.5 days
- `M` = ~2-5 days
- `L` = ~1-2 weeks

## Milestone 1: Live Design Experience (`M`)

Status: In progress (Customizer foundation added)

Scope:
- Add a `Timeliner Live Design` section in WP Customizer
- Expose high-impact visual options with live preview refresh:
  - Logo and header display mode
  - Header/body background images
  - Main color palette
  - Navigation overlay opacity and blur
- Keep options synchronized with existing `timeliner` option storage

Exit criteria:
- Non-technical users can adjust core branding and colors from Customizer
- Changes persist through existing options backend without migration

## Milestone 2: Performance Profiles (`M`)

Status: In progress (core profile actions added)

Scope:
- Add one-click profiles: `Balanced`, `Fast`, `Privacy First`
- Map profiles to existing toggles:
  - Google fonts, Modernizr, preloader
  - Conditional assets and feature assets
  - Privacy mode profile
- Add a profile application action and clear summary of impacted settings

Exit criteria:
- One-click profile apply updates settings consistently
- Diagnostics panel reflects profile state immediately

## Milestone 3: Block Pattern Pack (`M`)

Status: In progress (initial pattern set added)

Scope:
- Register theme-specific pattern category and starter patterns:
  - Hero intro
  - Timeline intro block
  - Author spotlight
  - Contact CTA
  - Newsletter CTA

Exit criteria:
- Patterns are available in block inserter and match theme style

## Milestone 4: Image Delivery Controls (`M`)

Status: In progress (core controls and runtime hooks added)

Scope:
- Add settings for lazy-loading behavior and image decoding/fetchpriority hints
- Optional placeholder strategy for major images
- Document compatible plugin/CDN setup recommendations

Exit criteria:
- Measurable LCP/CLS improvement on default pages

## Milestone 5: SEO & Schema Expansion (`M`)

Status: In progress (context-aware social meta + optional Article/Breadcrumb schema added)

Scope:
- Extend JSON-LD with optional `Article` and `BreadcrumbList`
- Improve fallback logic for title/description/image per page context
- Add validation tips in admin help text

Exit criteria:
- Richer structured data with no warnings in common schema validators

## Milestone 6: Accessibility Pack (`M`)

Status: In progress (focus states, reduced-motion handling, and form semantics updated)

Scope:
- Improve keyboard focus and contrast edge cases
- Add reduced-motion handling where animation exists
- Improve form semantics and labels for widgets/contact areas

Exit criteria:
- Better keyboard and screen-reader experience across templates

## Milestone 7: Timeline UX Enhancements (`M`)

Status: In progress (archive navigation mode + optional year filter controls added)

Scope:
- Optional filter controls (year/category/tag)
- Toggle between infinite loading and pagination modes
- Improve load-more accessibility messages

Exit criteria:
- Better navigation of large archives without regressions

## Milestone 8: Related Content (`S`)

Status: In progress (configurable related-posts section added for single posts)

Scope:
- Add configurable related posts section on singles
- Support taxonomy-based and random fallback modes

Exit criteria:
- Related posts can be enabled/disabled and styled consistently

## Milestone 9: Header Variants (`M`)

Status: In progress (header layout variants added: classic, split, compact)

Scope:
- Add 2-3 header layout variants while preserving current default
- Keep compatibility with top-menu-right widget area

Exit criteria:
- Header variant switch works without custom code

## Milestone 10: Maintenance Tools (`M`)

Status: In progress (export/import with preview mode, full reset, extended diagnostics, and copy report support added)

Scope:
- Add option export/import with change preview, full reset, and per-section reset
- Add a changelog/help/admin diagnostics section with environment and plugin context

Exit criteria:
- Safer upgrades and easier support workflows

## Milestone 11: Login Branding (`S`)

Status: In progress (customizer section, optional runtime hooks, and advanced size/spacing controls added)

Scope:
- Add theme-based customization hooks for WordPress login page branding
- Expose settings for logo, background, and key colors
- Keep customization optional and default-safe

Exit criteria:
- Login page can be branded from theme settings without code changes
