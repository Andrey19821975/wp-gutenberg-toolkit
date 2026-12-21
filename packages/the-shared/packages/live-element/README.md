# @the-shared/live-element

Utility to observe and react to DOM elements being added to the document.

## Usage

```typescript
import { liveElement } from '@the-shared/live-element';

liveElement('.my-selector', (element) => {
	console.log('New element added:', element);
});
```
