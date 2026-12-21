# The Shared

Shared ECMAScript modules for reuse across themes and plugins via the WordPress Script Modules API.

## Using Modules

Modules are registered automatically on activation. Enqueue from PHP and/or import in JS as regular ESM modules.

PHP:

```php
add_action( 'enqueue_block_assets', function () {
	wp_enqueue_script_module( '@the-shared/live-element' );
} );
```

JavaScript:

```js
import { liveElement } from '@the-shared/live-element';

liveElement('.js-item', (el) => {
	console.log('init element', el);
});
```

## Available Modules

- `@the-shared/document-ready`
  - Export: `documentReady(callback: () => void): void`
  - Runs a callback when the document is ready (idempotent).
- `@the-shared/live-element`
  - Export: `liveElement(selector: string, callback: (el: HTMLElement) => void): void`
  - Invokes the callback for existing and future elements matching the selector (DOM observation).
- `@the-shared/user-activation`
  - Export: `userActivation(callback: Function, autoStartTimeOut?: number, force?: boolean): Promise<any>`
  - Resolves when first user interaction occurs (scroll, mousemove, etc.) or after an optional timeout.
- `@the-shared/view-activation`
  - Export: `viewActivation(callback: Function, selector: string, autoStartTimeOut?: number, force?: boolean, rootMargin?: string, threshold?: number[]): Promise<any>`
  - Resolves when the target element enters the viewport (IntersectionObserver), with optional timeout.
- `@the-shared/load-script`
  - Exports:
    - `preFetchScript(url: string, id: string, fetchPriority?: 'high' | 'low' | 'auto'): void`
    - `loadScript(src: string, id: string): Promise<HTMLScriptElement>`
    - `userActivationLoadScript(src: string, id: string, autoStartTimeOut?: number, force?: boolean | 'auto'): Promise<HTMLScriptElement>`
    - `viewActivationLoadScript(selector: string, src: string, id: string, autoStartTimeOut?: number, force?: boolean | 'auto', rootMargin?: string, threshold?: number[]): Promise<HTMLScriptElement>`
- `@the-shared/view-element`
  - Export: `viewElement(selector: string, callback: (el: HTMLElement) => void, rootMargin?: string, threshold?: number[]): void`
  - Utility to run a callback when an element enters the viewport using Intersection Observer.

## Examples

- Document Ready:

```js
import { documentReady } from '@the-shared/document-ready';

documentReady(() => {
	console.log('DOM is ready');
});
```

- Live Elements:

```js
import { liveElement } from '@the-shared/live-element';

liveElement('.js-card', (el) => {
	// Initialize a widget on the appended element
});
```

- Load scripts on user activation:

```js
import { userActivationLoadScript } from '@the-shared/load-script';

await userActivationLoadScript(
	'https://example.com/app.js',
	'app-js',
	1500,   // auto-start after 1.5s (0 disables)
	'auto'  // 'auto' forces load if a localStorage marker exists
);
```

- Load when an element enters the viewport:

```js
import { viewActivationLoadScript } from '@the-shared/load-script';

await viewActivationLoadScript(
	'.js-app-mount',
	'https://example.com/app.js',
	'app-js',
	0,
	'auto',
	'600px 0px 600px 0px',
	[0.01]
);
```

## Development

```bash
npm install
npm run build   # builds every package in packages/* with @wordpress/build
```
