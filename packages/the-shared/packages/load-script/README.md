# @the-shared/load-script

Utility to load and prefetch scripts with support for user and view activation.

## Exports

- `preFetchScript(url, id, fetchPriority = 'low'): void`
- `loadScript(src, id): Promise<HTMLScriptElement>`
- `userActivationLoadScript(src, id, autoStartTimeOut = 0, force = 'auto'): Promise<HTMLScriptElement>`
- `viewActivationLoadScript(selector, src, id, autoStartTimeOut = 0, force = 'auto', rootMargin = '600px 0px 600px 0px', threshold = [0.01]): Promise<HTMLScriptElement>`

## preFetchScript

Pre-declare a script resource for the browser to fetch with low priority.

Signature:

```ts
function preFetchScript(
  url: string,
  id: string,
  fetchPriority: 'high' | 'low' | 'auto' = 'low'
): void;
```

- `url`: Absolute or relative URL to the script.
- `id`: Unique ID to avoid duplicate prefetch tags.
- `fetchPriority`: Browser fetch priority hint.

Example:

```ts
import { preFetchScript } from '@the-shared/load-script';

preFetchScript('https://example.com/app.js', 'app-js-prefetch', 'low');
```

## loadScript

Dynamically append a `<script>` tag and resolve with the element once loaded.
If a script with the same `id` exists, resolves immediately with it.
Also stores a marker in `localStorage` under `the-modification-load-{id}`.

Signature:

```ts
function loadScript(src: string, id: string): Promise<HTMLScriptElement>;
```

Example:

```ts
import { loadScript } from '@the-shared/load-script';

await loadScript('https://example.com/app.js', 'app-js');
```

## userActivationLoadScript

Load a script after the first user interaction (scroll, mousemove, mousedown, keydown),
or after an optional timeout. Uses `@the-shared/user-activation` under the hood.

If `force` is `'auto'`, the function checks `localStorage` for the key
`the-modification-load-{id}` and forces immediate loading if present.

Signature:

```ts
function userActivationLoadScript(
  src: string,
  id: string,
  autoStartTimeOut?: number,
  force?: boolean | 'auto'
): Promise<HTMLScriptElement>;
```

- `autoStartTimeOut`: Start automatically after N ms (0 disables).
- `force`: `true` to force immediate load, `false` to wait for activation, `'auto'` to decide by `localStorage`.

Example:

```ts
import { userActivationLoadScript } from '@the-shared/load-script';

await userActivationLoadScript('https://example.com/app.js', 'app-js', 1500, 'auto');
```

## viewActivationLoadScript

Load a script when a target element appears in the viewport.
Uses `@the-shared/view-activation` (IntersectionObserver) internally, with optional timeout and force logic.

If `force` is `'auto'`, the function checks `localStorage` for the key
`the-modification-load-{id}` and forces immediate loading if present.

Signature:

```ts
function viewActivationLoadScript(
  selector: string,
  src: string,
  id: string,
  autoStartTimeOut?: number,
  force?: boolean | 'auto',
  rootMargin?: string,
  threshold?: number[]
): Promise<HTMLScriptElement>;
```

- `selector`: CSS selector for the element to observe.
- `autoStartTimeOut`: Start automatically after N ms (0 disables).
- `force`: `true` to force immediate load, `false` to wait for activation, `'auto'` to decide by `localStorage`.
- `rootMargin`/`threshold`: IntersectionObserver options for early/precise activation.

Example:

```ts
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

## Notes

- Ensure `id` is unique per script on a page.
- Repeated calls with the same `id` reuse existing elements and resolve immediately.
- The `'auto'` mode uses `localStorage` key `the-modification-load-{id}` to decide whether to force load.

```typescript
import { loadScript } from '@the-shared/load-script';

loadScript('https://example.com/script.js', 'my-script-id').then((script) => {
	console.log('Script loaded:', script);
});
```
