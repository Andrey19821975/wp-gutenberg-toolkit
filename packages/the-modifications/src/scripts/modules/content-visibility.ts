/**
 * Internal dependencies
 */
import { viewActivation } from '@the-shared/view-activation';
import { liveElement } from '@the-shared/live-element';

const selector = '.page-main>.entry-content>:not(:first-child)';

liveElement( selector, ( element ) => {
	viewActivation( () => {
		element.style.contentVisibility = 'visible';
	}, element );
} );
