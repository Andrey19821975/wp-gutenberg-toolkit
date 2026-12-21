/**
 * Internal dependencies
 */
import { INITIAL_STATE } from './state';
import {
	SET_COLOR,
	SET_PALETTE_COLOR,
	SET_SCHEME_COLOR,
	TOGGLE_SCHEME,
} from './actions';

/**
 * Types dependencies
 */
import type { ThemeState } from '../types/state';
import type { Action } from '../types/actions';
import { DEFAULT_PALETTE } from './state/palette';

export const reducer = (
	state: ThemeState = INITIAL_STATE,
	action: Action
): ThemeState => {
	switch ( action.type ) {
		case SET_PALETTE_COLOR:
			if (
				'' === action.color.trim() &&
				DEFAULT_PALETTE[ action.key ].isRequired
			) {
				action.color = DEFAULT_PALETTE[ action.key ].color;
			}

			return {
				...state,
				hasChanges: true,
				palette: {
					...state.palette,
					[ action.key ]: {
						...state.palette[ action.key ],
						color: action.color,
					},
				},
			};

		case SET_COLOR:
			if ( '' === action.color.trim() ) {
				action.color = INITIAL_STATE.colors[ action.key ].color;
			}

			return {
				...state,
				hasChanges: true,
				colors: {
					...state.colors,
					[ action.key ]: {
						...state.colors[ action.key ],
						color: action.color,
					},
				},
			};

		case TOGGLE_SCHEME:
			return {
				...state,
				hasChanges: true,
				schemes: {
					...state.schemes,
					[ action.schemeKey ]: {
						...state.schemes[ action.schemeKey ],
						isEnabled: action.isEnabled,
					},
				},
			};

		case SET_SCHEME_COLOR:
			let colorValue = action.color;
			if ( ! colorValue || '' === colorValue.trim() ) {
				colorValue =
					INITIAL_STATE.schemes[ action.schemeKey ].colors[
						action.colorKey
					].color;
			}

			return {
				...state,
				hasChanges: true,
				schemes: {
					...state.schemes,
					[ action.schemeKey ]: {
						...state.schemes[ action.schemeKey ],
						colors: {
							...state.schemes[ action.schemeKey ].colors,
							[ action.colorKey ]: {
								...state.schemes[ action.schemeKey ].colors[
									action.colorKey
								],
								color: colorValue,
							},
						},
					},
				},
			};

		default:
			return state;
	}
};

export default reducer;
