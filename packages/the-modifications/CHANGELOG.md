# Changelog for The Modifications plugin

## 2.13.8 (2026-12-21)
* Fixed the clickable cover (add-link-to-cover): a video popup or link sometimes did not open. The cover reacted only when the mouse button was released within 200 ms and waited 300 ms before following the link, and a second click during that pause cancelled it, so slow clicks (touchpads, touch screens) and double clicks did nothing. Every ordinary click now follows the link at once. A click is ignored only when the user is selecting text (the pointer was dragged or a selection exists) and for the second click of a double click. A middle click still opens the link in a new tab (now on `auxclick`).

## 2.13.7 (2026-12-16)
* Updated inline-svg module. Now if the icon is wrapped in a link and it has an ALT, it's transferred to the link's aria-label.
* Fixed inline-svg module. There was an issue that it only inlined from cache, now it's the same on a cold run.

## 2.13.6 (2026-12-03)
* Fixed the toggling-the-admin-bar script failing with `TypeError: Cannot read properties of null (reading 'querySelector')` when the admin bar is printed after the script (for example, when Jetpack Boost Critical CSS moves it to the footer). The script now waits for `DOMContentLoaded` if the bar is not in the DOM yet and skips missing elements.

## 2.13.5 (2026-11-27)
* Updated: removed `webpackMode: "eager"` from the deprecated modules.

## 2.13.4 (2026-11-26)
* Fixed the editor losing block settings after saving, for example the link of the cover block (add-link-to-cover). The editor scripts that add block attributes with the `blocks.registerBlockType` filter were loaded as separate chunks and sometimes ran after the blocks were registered. They are now part of the main bundle (`webpackMode: "eager"`): add-link-to-cover, add-custom-aspect-ratio-to-cover, max-width-setting, min-width-setting, image-optimisations and set-minimum-version-3-for-all-blocks.

## 2.13.3 (2026-11-14)
* Updated jetpack-boost-styles-optimisation — the Critical CSS patch now holds up on block themes. Every `clamp()`-based custom property declared on `:root` is captured and restored: the generator drops declarations with bare math expressions, so `--heading-*--line-height` and `--letter-spacing` were missing and their consumers fell back to `normal` (blocks shifted by up to 24 px). The section-style prune also scans file-based templates, template parts and registered patterns, so styles used only by theme pattern files are no longer stripped from global styles. When CookieYes is active, its chevron rule (`font-style: normal`) is printed in a critical `<style>` ahead of the CookieYes script, so the italic Inter face is no longer downloaded for the `<i>` chevrons.
* Updated fonts-load — added metric-compatible fallbacks for web fonts registered by script: `@font-face` scales a local Arial-based fallback with `size-adjust` and `ascent/descent/line-gap-override` and prepends it to the family inside its preset variable, so the line box already matches the web font and text does not reflow when the real face arrives. Agdasima joins the registry with per-weight ratios measured on uppercase samples (60 % of Arial against 70 % on mixed case), which removes the 110 px headline reflow on mobile.
* Updated image-optimisations — featured images of cards outside the queried post are now lazy-loaded: core omits `loading` for the first three media elements of the main query, so listing pages fetched their thumbnails eagerly, and one of them is a 1.8 MB original without intermediate sizes that pushed the hero response and LCP. Eager images now also get `decoding="sync"` instead of `async`, because Chrome defers async decoding past layout and delays the paint of an LCP candidate.
* Updated gravity-forms-load-optimization and jetpack-boost-scripts-optimisation — fixed the Turnstile `TypeError: Cannot read properties of undefined (reading 'ready')`. The Turnstile handles are excluded from Boost's render-blocking JS and every script printed inside `#theme-gf-scripts-template` is marked `data-jetpack-boost="ignore"`, so Boost leaves the template intact and the lazy-load chain keeps its order.

## 2.13.2 (2026-11-01)
* Updated gravity-forms-load-optimization — fixed the loading Zero Spam scripts.

## 2.13.1 (2026-11-01)
* Updated jetpack-boost-styles-optimisation -fluid font sizes are now taken into account.

## 2.13.0 (2026-10-31)
* Added new module jetpack-boost-scripts-optimisation.

## 2.12.1 (2026-10-21)
* Updated gravity-forms-load-optimization — compatible with Jetpack Boost. The `render-blocking-js` module of Jetpack Boost moved Gravity Forms scripts out of the `#theme-gf-scripts-template` and deferred them, so the `theme-gf-scripts-end` trigger ran before `gform.tools` was defined and the submit button stayed `type="button"`. Gravity Forms handles are now excluded from Boost's render-blocking (via `jetpack_boost_render_blocking_js_exclude_handles` / `jetpack_boost_render_blocking_js_exclude_scripts`), and the inline trigger polls for `window.gform.tools` readiness before firing, so the lazy-load chain works with Jetpack Boost enabled and is a no-op without it.

## 2.12.0 (2026-10-21)
* Added new module jetpack-boost-styles-optimisation.

## 2.11.6 (2026-10-21)
* Updated sticky-header, reduced reflow.

## 2.11.5 (2026-10-19)
* Removed console log.

## 2.11.3 (2026-10-13)
* Updated fix-navigation-submenu-toggle — fixed the legacy mobile menu.

## 2.11.2 (2026-10-13)
* Updated gravity-forms-load-optimization — fixed the loading order upload scripts.

## 2.11.1 (2026-10-12)
* Updated gravity-forms-load-optimization — fixed the loading of all dependencies. Previously, one form could override another.

## 2.11.0 (2026-10-12)
* Added module gravity-forms-disabled-confirmation-anchor.

## 2.10.2 (2026-10-08)
* Updated change-link-to-span-for-empty-menu-links — now when an empty link is clicked, the click is passed to the submenu toggle button.

## 2.10.1 (2026-09-24)
* Added remove-empty-cover-paragraphs module: strips empty cover placeholder paragraphs. When an editor leaves a core/cover empty, Gutenberg saves a placeholder `<p></p>` inside `.wp-block-cover__inner-container`, which screen readers announce as blank lines. The module only removes the paragraph when the inner container holds nothing but empty `<p>` elements — any other content (text, elements, `&nbsp;`) short-circuits the removal, so third-party blocks/shortcodes are never touched.

## 2.10.0 (2026-09-21)
* Updated GF optimizations. Now we also capture scripts embedded in the form HTML.
* Updated TrustIndex optimizations. We now support the new version, which embeds JS and loads CSS via a link in the widget HTML.

## 2.9.0 (2026-09-16)
* Added fix-search-webkit-placeholder module: Safari/WebKit does not match `:placeholder-shown` when the placeholder attribute is empty, so the core/search float-label stayed raised on empty fields. The module replaces an empty placeholder with a single space in the rendered core/search block.

## 2.8.4 (2026-09-15)
* Rewritten and improved fix-navigation-submenu-toggle module. Now it only activates inside `.wp-block-navigation__overlay-container`, so desktop submenus and mega-menus keep full core keyboard navigation (Tab, Enter, Escape, focus management). Added ESC support inside the overlay: collapses the nearest open submenu and returns focus to its toggle. Added `add-aria-controls-to-navigation` module: adds `aria-controls` to every submenu toggle button and `id` to its corresponding submenu container across the whole navigation block in one pass.

## 2.8.3 (2026-09-03)
* Fixed the font preloading and class names for fonts with quotation marks.

## 2.8.2 (2026-09-03)
* Fixed sticky-header.  userActivation was triggering immediately because originalHash is always a string.

## 2.8.1 (2026-08-28)
* Added fix-navigation-submenu-toggle module: works around a WordPress core bug (Navigation block / Interactivity API) where submenu toggle buttons report `aria-expanded="true"` — and stay visually expanded — as soon as the navigation overlay opens, regardless of whether that particular submenu was actually clicked.

## 2.8.0 (2026-08-27)
* Fixed sticky-header: height is now recalculated only before the first sticky activation and when the header returns to the top, to avoid layout oscillation during scroll.
* Fixed sticky-header: ResizeObserver is disconnected after the first sticky event to freeze height during scrolling.
* Fixed sticky-header: delayed recalculation by 1s when returning to the top, so CSS transitions finish before the new height is applied.

## 2.7.0 (2026-08-17)
* Deprecated change-skip-link.php.
* Deprecated disable-technical-menu-items.php.
* Deprecated enable-avif-polyfill.php.
* Deprecated max-width-setting.php.
* Deprecated min-width-setting.php.
* Deprecated optimization-detective-settings.php.
* Deprecated set-larger-image-upload-size.php.
* Deprecated set-minimum-version-3-for-all-blocks.php.
* Deprecated transparent-png-to-webp.php.

## 2.6.0 (2026-08-12)
* Added gravity-forms-fix-conditional-logic-fouc module.

## 2.6.0 (2026-08-12)
* Added gravity-forms-fix-conditional-logic-fouc module.

## 2.5.1 (2026-08-05)
* Updated replace-sub-menu-arrow-in-the-navigation-block.

## 2.5.0 (2026-07-27)
* Added add-custom-aspect-ratio-to-cover module: adds a real, selectable "Custom" option to the core/cover block's Aspect ratio control (previously only fixed presets/"Original" were available), backed by two new width/height number fields, mirroring core/image's own aspect-ratio + dimensions tool.

## 2.4.0 (2026-07-26)
* Added add-link-to-cover module: adds a Link setting to core/cover. The link is rendered inside the block as accessible (screen-reader) text with an automatic label (video/popup/image/heading-aware, or a custom one), and a click-forwarding script makes the whole cover clickable without wrapping its inner content. Covers linking to a video also get a video-play icon on the cover itself.

## 2.3.3 (2026-07-21)
* Fixed add-not-a-page, rewritten using modern techniques, so it no longer causes the meta box panel to appear.

## 2.3.2 (2026-07-14)
* Fixed restore-variation-styles-for-navigation, replace classes more precisely — only on the LI element itself.

## 2.3.1 (2026-07-09)
* Fixed https://core.trac.wordpress.org/ticket/65287 in WP 7.1

## 2.3.0 (2026-07-02)
* Added optimization for loading accessibe, juicer, and trustindex based on CookieYes permissions.

## 2.2.4 (2026-06-27)
* Updated disable-comments, allowed add comment for admin.

## 2.2.3 (2026-05-18)
* Updated image-optimisations. Fixed auto value in sizes attribute.

## 2.2.2 (2026-05-18)
* Updated restore-variation-styles-for-navigation. Fixed mega menu.
* Updated image-optimisations. Added auto value in sizes attribute, and improved the addition of lazy load.

## 2.2.1 (2026-05-14)
* Updated restore-variation-styles-for-navigation. Added mega menu.

## 2.2.0 (2026-06-04)
* Added change-link-to-span-for-empty-menu-links module.

## 2.1.3 (2026-05-07)
* Updated restore-variation-styles-for-navigation.
* Fixed gform optimisation, fixed incompatibility with interactivity fix.

## 2.1.2 (2026-04-29)
* Updated YouTube video popup, added support youtu.be links.

## 2.1.1 (2026-04-27)
* Fixed smooth-scroll. Fetchpriority was lowered again, preload was added in its place so that the script does not participate in the request chain.

## 2.1.0 (2026-04-21)
* Added restore-variation-styles-for-navigation.
* Added gravity-forms-remove-accepted-text.

## 2.0.7 (2026-04-13)
* Fixed smooth-scroll. Now the smooth-scroll logic will be used in groups and the coordinates will be recalculated taking into account the internal sticks of the blocks.
* Updated smooth-scroll. We try to load the script as quickly as possible, we set fetchpriority=high.

## 2.0.6 (2026-04-09)
* Updated set-minimum-version-3-for-all-blocks now the version is changed for blocks registered in JS.
* Fixed smooth-scroll. Now we take into account that an element can have a stick class, but in fact not be a stick.

## 2.0.5 (2026-04-08)
* Updated tm scripts to @the-shared.
* Fixed thumbnails were not created if their size was close to the loaded one.

## 2.0.4 (2026-04-07)
* Updated login styles.

## 2.0.3 (2026-04-06)
* Fixed smooth-scroll. we are trying to take into account the internal block sticks on the page during the initial scrolling.

## 2.0.2 (2026-03-19)
* Fixed smooth-scroll, it depends on sticky-header, and it is called only when the user interacts, now if you need a scroll, the header does not wait for the user.

## 2.0.1 (2026-03-17)
* Added button for update all critical CSS.
* Fixed critical css escape selectors.
* Fixed fonts being displayed outside the head.

## 2.0.0 (2026-03-12)
* Critical change, the plugin now depends on the The_Shared plugin.
* Critical change, moved and renamed the class for deferred script loading.
* Updated set-missing-image-sizes improved size addition, and added debugging attribute.
* Updated images and videos have been removed from the test iframe upload.
* Updated criticalCSS now minifies styles.
* Updated font preloading, we are trying to improve the definition, but so far it has not worked out very well.
* Updated visibleCSS now, after the section appears in the visible part of the screen, sets the property to visible.
* Fixed the removal of the the_modifications_fixed_video_autoplay hook, because it was not deleted and the script was duplicated.

## 1.14.2 (2026-03-02)
* Updated sticky enqueue scripts.

## 1.14.1 (2026-03-02)
* Fixed jquery load for juicer-optimisation.

## 1.14.0 (2026-02-27)
* Added Gravity Forms fix Captcha empty label.

## 1.13.17 (2026-02-27)
* Updated smooth scroll, now content-visibility is disabled when scrolling.

## 1.13.16 (2026-02-26)
* Updated trustindex optimisation, now it is loaded only after user interaction and entering the visible part of the screen.

## 1.13.15 (2026-02-26)
* Updated preload cookieyes, now it is preloaded in <head>, in header only preconect.

## 1.13.14 (2026-02-25)
* Updated image optimisations. Enabled for logo block.

## 1.13.13 (2026-02-25)
* Updated image optimisations.

## 1.13.13 (2026-02-25)
* Updated image optimisations.

## 1.13.12 (2026-02-19)
* Updated shortcodes in sync patterns, added a check that there may be a shortcode to interrupt the execution of the function as early as possible.

## 1.13.11 (2026-02-19)
* Fixed Juicer load optimization.

## 1.13.10 (2026-02-09)
* Updated login styled. Added default button and link colors. And set logo height.

## 1.13.9 (2026-01-27)
* Fix: Load the header sticky script without waiting for user action if they are not at the top of the page.

## 1.13.8 (2026-01-02)
* Critical CSS, now use PostCSS to get a more correct CSS.

## 1.13.7 (2025-12-31)
* Updated video popup. Now we add a link to the video embed attribute to the link.
* Added theme-gallery in preserved selectors critical CSS.

## 1.13.6 (2025-12-24)
* Excluded trustindex styles from CSS optimization.
* Sticky Header is now enabled by user action.
* Image optimization: Remove the car if specified size, and bring the height to the number to avoid type errors.

## 1.13.5 (2025-12-05)
* Now HTTP preload headers are sent only for GET requests.
* Updated critical-css, added several preserved selectors.
* Removed console logs.

## 1.13.4 (2025-11-27)
* Fix: LiveElement script. This fix will also affect other scripts that depend on it, such as video popups.

## 1.13.3 (2025-11-27)
* Fix: Added a script to scroll to the top of the page when clicking on the logo.

## 1.13.2 (2025-11-27)
* Added a script to scroll to the top of the page when clicking on the logo.

## 1.13.1 (2025-11-23)
* Rebuild 1.13.0.

## 1.13.0 (2025-11-23)
* Fixed trustindex shortcode in template.
* Common scripts are placed in a global variable window.tm and now they are connected separately.
* The documentReady script has been added for a more optimal connection of scripts.
* The header stick script has been updated, now we recalculate its height, including when scrolling.

## 1.12.0 (2025-11-16)
* Added module: enable shortcodes in sync patterns.
* Fixed PHP deprecated.

## 1.11.6 (2025-11-14)
* Connect the Juicer optimization only to the front end and after loading all plugins.
* Code Review.

## 1.11.5 (2025-10-13)
* Fixed critical CSS.

## 1.11.4 (2025-10-13)
* Fixed critical CSS.

## 1.11.3 (2025-10-13)
* Fixed image optimisation.
* Fixed critical CSS.

## 1.11.2 (2025-10-13)
* Updated fonts load.
* Updated critical CSS.
* Updated image optimisation.
* Updated content visibility.
* Updated view activation.

## 1.11.1 (2025-10-09)
* Updated critical CSS.

## 1.11.0 (2025-10-07)
* Added support mp4 and webm to video popup.
* Added critical css.
* Added preconnect for cookieyes.

## 1.10.0 (2025-09-29)
* Added content visibility.
* Updated image optimisation, added hooks for quality, mime.
* Fixed set missing image sizes.

## 1.9.0 (2025-09-25)
* Deprecated change-srcset-and-sizes-for-theme-images.
* Added new image optimizations.
* Disabled gravity forms image sizes in disabled-default-image-sizes.

## 1.8.2 (2025-09-23)
* Fixed sticky header. $block_content contains body tag.

## 1.8.1 (2025-09-22)
* Fixed fonts class for variation weight.

## 1.8.0 (2025-09-19)
* Fixed trustindex optimisation.
* Rename trastindex to trustindex module. trastindex is deprecated.

## 1.7.1 (2025-09-17)
* Fixed trustindex optimisation.

## 1.7.0 (2025-09-11)
* Updated is-sticky, now it works well for groups, and there is also the opportunity to take them into account when scrolling by installing the IS-Sticky-Scroll-Padding class.

## 1.6.0 (2025-08-18)
* Deprecated unregistered-some-default-block-styles.
* Replace data-* for GF optimisation on data-original-*
* Fixed PHP warning: str_contains(): Passing null to parameter #1 ($haystack) of type string is deprecated

## 1.5.4 (2025-08-08)
* Disabled sticky for blocks.

## 1.5.3 (2025-08-08)
* Fixed inline SVG - different sizes of the back page.
* Fixed sticky - error save page.

## 1.5.2 (2025-07-25)
* The link to the short video on YouTube has been updated.

## 1.5.0 (2025-07-21)
* Added enable 100 revisions.
* Added not a page functional.

## 1.4.2 (2025-07-11)
* Set mime_type for generated theme sizes.
* Added site name in logo block for inline SVG.
* Added fixed video autoplay.
* Added exclude sticky posts from blog.
* Fixed missing image sizes warning if not has style attribute.

## 1.4.1 (2025-06-18)
* Added optimization-detective-settings.
* Added preload-cookieyes.

## 1.4.0 (2025-06-18)
* Added accessibe-optimization.
* Added juicer-optimisation.
* Added scripts-optimisation.
* Updated trustindex-optimisation.
* Updated fonts load.

## 1.3.1 (2025-06-13)
* Fixed inline SVG sizes attribute in px.

## 1.3.0 (2025-05-26)
* Added fonts load on JS.
* Added fetchpriority low in modules.

## 1.2.8 (2025-04-1)
* Updated the video popups, now it's not an Interactivity, but a liveElement.

## 1.2.7 (2025-03-16)
* Fixed error in change-skip-link module if template not found.
* Updated gravity-forms-fix-on-attr-for-interactivity, now monitors DOM and works with the elements of added to the page after boot.

## 1.2.6 (2025-03-12)
* Added the_modifications_gravity_forms_load_optimization_init filter for disabled optimisations by conditional.
* Added gravity_forms_fix_on_attr_for_interactivity module.

## 1.2.5 (2025-02-28)
* Styles for all dashicons in login page.

## 1.2.4 (2025-02-28)
* Styles for password visibility button.
* Added important for all login styles.

## 1.2.3 (2025-02-25)
* Deprecated the_modifications_set_format.
* Used PHPDoc for deprecated.

## 1.2.2 (2025-02-24)
* Added private vimeo and ignore already interactivity links.

## 1.2.1 (2025-02-23)
* Added transparent-png-to-webp module.

## 1.2.0 (2025-02-22)
* Deprecated modern image modules.
* Added enable-avif-polyfill module.

## 1.1.1 (2025-02-21)
* Fixed inline svg IDs for cache and start ID from 1.

## 1.1.0 (2025-02-21)
* The replacement of the full image for optimized formats has been removed, since WordPress now replaces them.
* Functions deleted:
* - the_modifications_replace_full_size
* - the_modifications_enable_avif_for_jpeg_replace_full_size
* - the_modifications_enable_avif_for_png_replace_full_size
* - the_modifications_enable_webp_for_jpeg_replace_full_size
* - the_modifications_enable_webp_for_png_replace_full_size
* Minimum version of WordPress increased up to 6.7.2

## 1.0.10 (2025-02-20)
* Fixed get attachment id by filename.

## 1.0.9 (2024-12-30)
* Fixed sizes metadata for SVG.
* Fixed multiple styles in block for HOT reload.

## 1.0.8 (2024-12-17)
* Added post selection for query loop.
* Code review. Fixed linter warnings, removed redundant styles, removed unused dependencies.

## 1.0.7 (2024-12-16)
* Instagram post popup styles have been fixed.

## 1.0.6 (2024-12-16)
* Instagram post popup styles have been corrected.

## 1.0.5 (2024-12-16)
* Added a pattern for opening instagram links in a popup.

## 1.0.4 (2024-12-15)
* Added cache for inline SVG.

## 1.0.3 (2024-12-14)
* Updated sticky header. Now the --sticky-height variable includes the height of the blocks in front of the header, if it is not sticky.

## 1.0.2 (2024-12-14)
* Updated sticky header. Now there may be other blocks in front of the header.

## 1.0.1 (2024-11-30)
* Added the_modifications_is_rest_api_request function that checks whether the current request is a call to the REST API.
* An additional check has been added when changing the "Skip to content" link; now it is not added when making a request to the REST API.
* Fixed a fatal error when setting image sizes in some cases where WP_HTML_Tag_Processor could not set the bookmark.

## 1.0.0 (2024-11-30)
* Initial.
