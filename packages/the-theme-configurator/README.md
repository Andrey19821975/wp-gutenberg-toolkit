# The Theme Configurator

A React settings screen for managing a block theme's design tokens visually. It writes the result straight back to `theme.json` and to the theme's style variation files, and can commit the changed files to GitLab.

## Why

Editing a palette, color schemes and text styles by hand across `theme.json` and dozens of JSON files is slow and easy to get wrong. The configurator gives designers and developers one UI for it and keeps the theme files as the source of truth, so the changes stay in version control.

## Features

| Tab | What it does |
| --- | --- |
| **Palette** | Base color palette (`settings.color.palette`). |
| **Logical & Functional Colors** | Semantic color tokens built on top of the palette. |
| **Color Schemes** | Generates section style variations (`styles/sections/*.json`) and matching button variations (`styles/blocks/*.json`). |
| **GitLab** | Commits every file changed on save to a configured GitLab project and branch. |

Planned: Text Styles, Blocks, Gradients and Spacings tabs.

## How it works

- The admin page is under **Appearance → Configurator**. It is built with `@wordpress/components` and the `@wordpress/data` store, in TypeScript.
- On save, a REST endpoint (`the-theme-configurator/v1/update-theme-settings`) merges the theme config with the user's Global Styles via `WP_Theme_JSON`, then writes `theme.json` and the variation files.
- All endpoints require `edit_theme_options`.
- The GitLab Personal Access Token is stored server-side in an option and is never sent back to the browser. The UI only sees whether a token is saved.

## Requirements

- WordPress block theme with a writable `theme.json`
- PHP 8.0+
- Node.js for building the editor UI

## Development

```bash
npm install
npm run build   # production build
npm run start   # dev server with hot reload
```

Copy the folder to `wp-content/plugins/`, run the build, and activate **The Theme Configurator**.
