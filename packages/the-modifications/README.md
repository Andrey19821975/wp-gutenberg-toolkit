# The Modifications

A modular toolkit of fixes, enhancements and performance optimizations for block-theme sites. Each of its 60+ modules is a small, self-contained feature that can be turned on or off from **Settings → The Modifications**. Only the enabled modules are loaded.

## Modules

**Performance**
- Critical CSS generation and inlining
- Font loading with metric-compatible fallbacks (`size-adjust`, ascent/descent overrides) to remove layout shift
- Image optimizations: lazy-loading rules, `fetchpriority`, decoding hints, missing image sizes
- `content-visibility` for off-screen sections
- Deferred and lazy-loaded third-party scripts: Gravity Forms, Jetpack Boost, accessiBe, Juicer, Trustindex, with CookieYes-aware variants
- Inline SVG icons, separate core block assets, emoji and jQuery Migrate removal

**Block editor enhancements**
- Link and video popup on the Cover block, custom aspect ratios
- Manual post selection for the Query Loop
- Sticky header and sticky groups
- Navigation block: extra allowed blocks, ARIA attributes, submenu toggle fix, custom arrows
- "Not a page" marker and other editor UX tweaks

**Gravity Forms**
- Custom merge tags, conditional-logic FOUC fix, CAPTCHA label fix, Interactivity API compatibility, style removal

**Housekeeping**
- Disable comments, default patterns and theme.json defaults
- SVG uploads, 100 revisions, full JPEG quality, admin login styling, admin bar toggle

## Under the hood

- Module loader: every file in `includes/modules/` is a module, and settings decide which ones are `require`d.
- Settings page in React and TypeScript (`@wordpress/components`, `@wordpress/api-fetch`), saved to a single option.
- Front-end scripts are ES modules that use the `@the-shared/*` helpers (`documentReady`, `liveElement`, `userActivation`, …).
- Deprecated modules are kept in `includes/deprecated/` so existing sites keep working.
- Full history in [CHANGELOG.md](CHANGELOG.md).

## Requirements

- WordPress 6.7+
- PHP 8.2+
- The [The Shared](../the-shared) plugin for the front-end modules

## Development

```bash
npm install
npm run build   # production build
npm run start   # dev server with hot reload
```
