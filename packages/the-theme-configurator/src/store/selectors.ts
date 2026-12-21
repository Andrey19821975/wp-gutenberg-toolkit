/**
 * WordPress dependencies
 */
import { createSelector } from '@wordpress/data';

/**
 * Types dependencies
 */
import {
	ColorKey,
	ColorsState,
	PaletteColorKey,
	PaletteState,
	SchemeColorKey,
	SchemeKey,
	SchemesState,
	ThemeState,
} from '../types/state';
import { camelToKebab } from '../utils';

export const hasChanges = ( state: ThemeState ): boolean => {
	return state.hasChanges;
};

export const getPalette = ( state: ThemeState ): PaletteState => {
	return state.palette;
};

export const getColors = ( state: ThemeState ): ColorsState => {
	return state.colors;
};

export const getSchemes = ( state: ThemeState ): SchemesState => {
	return state.schemes;
};

export const getColorSettings = ( state: ThemeState, colorKey: ColorKey ) => {
	return state.colors[ colorKey ];
};

export const getSchemeColors = ( state: ThemeState, schemeKey: SchemeKey ) => {
	return state.schemes[ schemeKey ].colors;
};

export const getSchemeColorSettings = (
	state: ThemeState,
	schemeKey: SchemeKey,
	colorKey: SchemeColorKey
) => {
	if (
		typeof state.schemes[ schemeKey ]?.colors[ colorKey ] === 'undefined'
	) {
		console.info( schemeKey, colorKey, state.schemes );
	}
	return state.schemes[ schemeKey ].colors[ colorKey ];
};

export const getPaletteColorSettings = (
	state: ThemeState,
	paletteColorKey: PaletteColorKey
) => {
	return state.palette[ paletteColorKey ];
};

export const getColorList = createSelector( ( state: ThemeState ) => {
	const colorList = [ 'transparent', 'currentColor' ];

	Object.keys( state.palette ).forEach( ( key ) => {
		const color = state.palette[ key ];
		colorList.push(
			`var(--wp--preset--color--${ camelToKebab( color.slug ) })`
		);
	} );

	Object.keys( state.colors ).forEach( ( key ) => {
		const color = state.colors[ key ];
		colorList.push(
			`var(--wp--custom--color--${ camelToKebab( color.slug ) })`
		);
	} );

	return Array.from( new Set( colorList ) );
} );
