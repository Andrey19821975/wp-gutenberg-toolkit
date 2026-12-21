# @the-shared/view-element

Utility to run a callback when an element enters the viewport using Intersection Observer.
Unlike @the-shared/view-activation, it fires for each element, and this element is passed to the callback.

## Usage

```typescript
import { viewElement } from '@the-shared/view-element';

viewElement('.my-selector', (element) => {
	console.log('Element entered viewport:', element);
});
```
