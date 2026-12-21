function checkConsentAndExecute( callback: Function ) {
	if ( typeof window.getCkyConsent === 'function' ) {
		const consent = window.getCkyConsent();
		if ( consent && consent.categories.functional ) {
			callback();
		}
		return true;
	}
	return false;
}

export function cookieYesLoad( callback: Function ) {
	const load = ( event: Event ) => {
		document.removeEventListener( 'cookieyes_banner_load', load );
		const eventData = event as CookieYesBannerLoadEventData;
		if ( eventData.detail.categories.functional ) {
			callback();
			return;
		}
	};

	const update = ( event: Event ) => {
		const eventData = event as CookieYesConsentUpdateEventData;
		if ( eventData.detail.accepted.includes( 'functional' ) ) {
			document.addEventListener( 'cookieyes_consent_update', update );
			callback();
		}
	};

	if ( ! checkConsentAndExecute( callback  ) ) {
		document.addEventListener( 'cookieyes_banner_load', load );
	}

	document.addEventListener( 'cookieyes_consent_update', update );
}
