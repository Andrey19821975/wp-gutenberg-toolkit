# WP Gutenberg Toolkit

![PHP](https://img.shields.io/badge/PHP-8.0+-777BB4?logo=php&logoColor=white)
![WordPress](https://img.shields.io/badge/WordPress-Block_Editor-21759B?logo=wordpress&logoColor=white)
![TypeScript](https://img.shields.io/badge/TypeScript-3178C6?logo=typescript&logoColor=white)
![React](https://img.shields.io/badge/React-61DAFB?logo=react&logoColor=black)
![License](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)

WordPress plugins I built and use in production on block-theme client sites: editor tooling, media migration and performance utilities.

Each package is a standalone plugin with its own README.

## Packages

| Plugin | Description | Stack |
| --- | --- | --- |
| [**The Theme Configurator**](packages/the-theme-configurator) | Visual editor for `theme.json` design tokens: palette, semantic colors, color schemes as section style variations. Commits changes to GitLab. | PHP · TypeScript · React · `@wordpress/data` · REST API |
| [**The To AVIF**](packages/the-to-avif) | WEBP → AVIF media migration: content URL replacement, orphan cleanup, oversized originals, broken `-scaled` metadata. | PHP · AJAX batch processing |
| [**The Slider**](packages/the-slider) | Fully editable slider and carousel blocks on Embla Carousel, with breakpoints, autoplay, auto scroll and fade. | Block API · Script Modules · TypeScript · React |
| [**The Modifications**](packages/the-modifications) | 60+ toggleable modules: Critical CSS, font loading without layout shift, lazy third-party scripts, Cover/Query Loop/Navigation enhancements, Gravity Forms fixes. | PHP · TypeScript · React |
| [**The Shared**](packages/the-shared) | Shared ES modules for the Script Modules API: `documentReady`, `liveElement`, `viewElement`, lazy script loading on interaction or visibility. Required by The Slider and The Modifications. | TypeScript · Script Modules |

More packages are on the way.

## Conventions

The code follows the [WordPress Coding Standards](https://developer.wordpress.org/coding-standards/):

- Prefixed functions, classes and hooks; logic attached through actions and filters
- `sanitize_*` on input, `esc_*` on output, nonces and `current_user_can()` on every action
- `$wpdb->prepare()` for raw queries, `wp_remote_*` for HTTP
- Editor UIs built with `@wordpress/scripts`, `@wordpress/components` and TypeScript

## Getting started

```bash
git clone https://github.com/Andrey19821975/wp-gutenberg-toolkit.git
```

Copy the package you need into `wp-content/plugins/`. If the package has a `package.json`, run `npm install && npm run build` first. Then activate it.

## Author

**Andrii Grebenshchikov**, WordPress Developer (Gutenberg / WooCommerce)
[GitHub](https://github.com/Andrey19821975)

## License

[GPL-2.0-or-later](https://www.gnu.org/licenses/gpl-2.0.html), the same as WordPress.
