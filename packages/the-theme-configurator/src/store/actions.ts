/**
 * Types dependencies
 */
import type {
	ColorKey,
	PaletteColorKey,
	SchemeColorKey,
	SchemeKey,
} from '../types/state';
import type { Action } from '../types/actions';

export const SET_PALETTE_COLOR = 'SET_PALETTE_COLOR';
export const SET_COLOR = 'SET_COLOR';
export const SET_SCHEME_COLOR = 'SET_SCHEME_COLOR';
export const TOGGLE_SCHEME = 'TOGGLE_SCHEME';
export const TOGGLE_HAS_CHANGES = 'TOGGLE_HAS_CHANGES';

export const setPaletteColor = (
	key: PaletteColorKey,
	color: string | undefined
): Action => ( {
	type: SET_PALETTE_COLOR,
	key,
	color,
} );

export const setColor = (
	key: ColorKey,
	color: string | undefined
): Action => ( {
	type: SET_COLOR,
	key,
	color,
} );

export const setSchemeColor = (
	schemeKey: SchemeKey,
	colorKey: SchemeColorKey,
	color: string | undefined
): Action => ( {
	type: SET_SCHEME_COLOR,
	schemeKey,
	colorKey,
	color,
} );

export const toggleScheme = (
	schemeKey: SchemeKey,
	isEnabled: boolean
): Action => ( {
	type: TOGGLE_SCHEME,
	schemeKey,
	isEnabled,
} );

export const toggleHasChanges = ( hasChanges: boolean ): Action => ( {
	type: TOGGLE_HAS_CHANGES,
	hasChanges,
} );
