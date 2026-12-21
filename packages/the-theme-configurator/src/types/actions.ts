/**
 * Internal dependencies
 */
import {
	SET_COLOR,
	SET_PALETTE_COLOR,
	SET_SCHEME_COLOR,
	TOGGLE_HAS_CHANGES,
	TOGGLE_SCHEME,
} from '../store/actions';

/**
 * Types dependencies
 */
import type {
	ColorKey,
	PaletteColorKey,
	SchemeColorKey,
	SchemeKey,
} from './state';

export type Action =
	| {
			type: typeof SET_PALETTE_COLOR;
			key: PaletteColorKey;
			color: string | undefined;
	  }
	| {
			type: typeof SET_COLOR;
			key: ColorKey;
			color: string | undefined;
	  }
	| {
			type: typeof SET_SCHEME_COLOR;
			schemeKey: SchemeKey;
			colorKey: SchemeColorKey;
			color: string | undefined;
	  }
	| {
			type: typeof TOGGLE_SCHEME;
			schemeKey: SchemeKey;
			isEnabled: boolean;
	  }
	| {
			type: typeof TOGGLE_HAS_CHANGES;
			hasChanges: boolean;
	  };
