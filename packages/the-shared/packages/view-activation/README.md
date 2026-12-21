# @the-shared/view-activation

Utility to run a callback when an element enters the viewport using Intersection Observer.

## Usage

```typescript
import { viewActivation } from '@the-shared/view-activation';

viewActivation(() => {
	console.log('Element entered viewport');
}, '.my-target-element');
```
