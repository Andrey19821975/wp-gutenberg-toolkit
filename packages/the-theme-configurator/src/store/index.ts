/**
 * WordPress dependencies
 */
import { createReduxStore, register } from '@wordpress/data';

/**
 * Internal dependencies
 */
import { INITIAL_STATE } from './state';
import { reducer } from './reducer';
import {
	hasChanges,
	getSchemeColors,
	getColorSettings,
	getSchemeColorSettings,
	getPaletteColorSettings,
	getColorList,
	getColors,
	getSchemes,
	getPalette,
} from './selectors';
import {
	setPaletteColor,
	setColor,
	setSchemeColor,
	toggleScheme,
	toggleHasChanges,
} from './actions';

/**
 * Types dependencies
 */
import type { ThemeState } from '../types/state';

export const STORE_NAME = 'the-theme-configurator';

const actions = {
	setPaletteColor,
	setColor,
	setSchemeColor,
	toggleScheme,
	toggleHasChanges,
};

const selectors = {
	hasChanges,
	getSchemeColors,
	getColorSettings,
	getSchemeColorSettings,
	getPaletteColorSettings,
	getColorList,
	getColors,
	getSchemes,
	getPalette,
};

export const store = createReduxStore<
	ThemeState,
	typeof actions,
	typeof selectors
>( STORE_NAME, {
	reducer,
	actions,
	selectors,
	initialState: INITIAL_STATE,
} );

register( store );
