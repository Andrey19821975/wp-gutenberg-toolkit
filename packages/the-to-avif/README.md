# The To AVIF

Admin toolkit for migrating a WordPress media library from **WEBP to AVIF** and cleaning up the uploads folder afterwards.

## Why

After switching image formats, a site usually ends up with leftover WEBP files, broken `-scaled` references, oversized originals and post content that still points at old URLs. This plugin finds and fixes all of that from the admin, in small AJAX batches that are safe for large libraries.

## Tools

All tools live under **Tools** in wp-admin.

| Tool | What it does |
| --- | --- |
| **WEBP Media Library** | Lists attachments that are still registered as WEBP. |
| **WEBP Orphan Thumbnails** | Finds WEBP files in `uploads/` that no attachment references, and deletes them. |
| **WEBP to AVIF Content** | Previews and replaces WEBP URLs with AVIF in post content across all public post types. |
| **Large Image Resize** | Finds originals above a max side length and resizes them, then regenerates sub-sizes. |
| **Lost Upload Images** | Finds image files in `uploads/` that are not registered in the Media Library. |
| **AVIF -scaled Fix** | Repairs attachments whose metadata points at a missing `-scaled.avif` file. |

## Under the hood

- Batch processing over `admin-ajax.php` with progress UI, so long jobs never hit PHP timeouts.
- Nonce and `current_user_can()` checks on every action. Input is sanitized and output escaped.
- Deletions use `wp_delete_file()` on resolved real paths, restricted to the uploads directory.
- Expensive scans are cached in transients and can be re-run on demand.

## Requirements

- WordPress with AVIF support (6.5+)
- PHP 8.0+

## Install

Copy the folder to `wp-content/plugins/` and activate **The To AVIF**. No build step is needed.

> ⚠️ The cleanup tools delete files. Back up `uploads/` and the database before running them on production.
