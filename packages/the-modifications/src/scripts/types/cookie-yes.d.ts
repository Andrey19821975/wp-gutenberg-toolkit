interface CookieYesConsent {
	activeLaw: string;
	categories: {
		necessary: boolean;
		functional: boolean;
		analytics: boolean;
		performance: boolean;
		advertisement: boolean;
	};
	isUserActionCompleted: boolean;
	consentID: string;
	languageCode: string;
}

interface CookieYesBannerLoadEventData extends Event {
	detail: CookieYesConsent;
}

interface CookieYesConsentUpdateEventData extends Event {
	detail: {
		// necessary, functional, analytics, performance, advertisement
		accepted: string[];
		rejected: string[];
	};
}
