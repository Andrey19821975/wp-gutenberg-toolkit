import type ApiFetch from '@wordpress/api-fetch';

declare global {
	interface Window {
		originalHash: string | undefined;
		lastHash: string | undefined;
		grecaptcha: {
			render: Function;
		};
		jQuery: {};
		wp: {
			apiFetch: typeof ApiFetch;
		};
		getCkyConsent: () => CookieYesConsent;
	}
}

export {};
