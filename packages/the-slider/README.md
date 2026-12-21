# The Slider

A fully editable slider and carousel for the block editor, built on [Embla Carousel](https://www.embla-carousel.com/). Every part of the slider is a regular block, so editors can style and rearrange it like any other layout.

## Blocks

| Block | Purpose |
| --- | --- |
| **Slider** | Root container. Holds the carousel options, plugins and breakpoints. |
| **Slider Wrapper** | The track that holds the slides. Outside the active breakpoint range it can switch to another layout, such as a grid. |
| **Slide** | A single slide. Styled like a Group; its width can inherit from the wrapper or override it. |
| **Slider Buttons Wrapper** | Optional wrapper for the Prev/Next buttons, with Inside/Outside placement that does not block dragging. |
| **Previous Slide / Next Slide** | Navigation buttons that control the nearest slider. |
| **Slider Pagination** | Clickable dots. |
| **Slider Progress** | Non-clickable progress dots. |

## Editor settings

- **Carousel**: axis, direction, loop, slide alignment, slides to scroll, contain scroll, drag free, drag threshold, skip snaps, start slide, speed
- **Autoplay**: delay, play on init, stop on interaction, mouse enter, focus or last slide
- **Auto Scroll**: speed and the same stop conditions
- **Effects & Plugins**: fade effect, state class names
- **Breakpoints**: media-query overrides for loop, alignment, slides to scroll, contain scroll and drag free, plus turning the carousel on or off per breakpoint

## Under the hood

- Front-end script is a **Script Module** (`viewScriptModule`). It starts when the slider scrolls into view (`@the-shared/view-element`), so off-screen sliders cost nothing on load.
- Dynamic parts (buttons, pagination, progress, wrapper) are rendered server-side through `render.php`.
- Editor UI in TypeScript and React with `@wordpress/components`.
- Built with `@wordpress/build`.

## Requirements

- WordPress 6.9+
- The [The Shared](../the-shared) plugin, which provides the `@the-shared/*` script modules

## Development

```bash
npm install
npm run build   # production build
npm run watch   # rebuild on change
```
