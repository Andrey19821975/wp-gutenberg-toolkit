# @the-shared/user-activation

Utility to run a callback on the first user interaction (scroll, mousemove, etc.).

## Usage

```typescript
import { userActivation } from '@the-shared/user-activation';

userActivation(() => {
	console.log('User interacted with the page');
});
```
