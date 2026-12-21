/**
 * Internal dependencies
 */
import { DEFAULT_PALETTE } from './state/palette';
import { DEFAULT_COLORS } from './state/colors';
import {
	DEFAULT_ACCENT_1_SCHEME,
	DEFAULT_ACCENT_2_SCHEME,
	DEFAULT_ACCENT_3_SCHEME,
	DEFAULT_ACCENT_4_SCHEME,
	DEFAULT_ACCENT_5_SCHEME,
	DEFAULT_ACCENT_6_SCHEME,
	DEFAULT_STYLE_1_SCHEME,
	DEFAULT_STYLE_4_SCHEME,
	DEFAULT_REVERSE_SCHEME,
	DEFAULT_STYLE_2_SCHEME,
	DEFAULT_STYLE_3_SCHEME,
	DEFAULT_ROOT_SCHEME,
} from './state/schemes';

/**
 * Types dependencies
 */
import type {
	ColorsState,
	PaletteColorKey,
	PaletteState,
	SchemeColors,
	SchemesState,
	ThemeServerState,
	ThemeState,
} from '../types/state';

declare global {
	interface Window {
		theThemeConfiguratorSettings: ThemeServerState;
	}
}

function mergePalette(
	defaultPalette: PaletteState,
	serverPalette: Record< PaletteColorKey, string >
) {
	const newPalette = structuredClone( defaultPalette );
	Object.keys( newPalette ).forEach( ( key ) => {
		if (
			typeof serverPalette[ key ] === 'string' &&
			'' !== serverPalette[ key ]
		) {
			newPalette[ key ].color = serverPalette[ key ];
		}
	} );

	return newPalette;
}

function mergeColors(
	defaultColors: ColorsState,
	serverColors: ColorsState | undefined
) {
	const newColors = structuredClone( defaultColors );
	Object.keys( newColors ).forEach( ( key ) => {
		if (
			typeof serverColors[ key ] === 'string' &&
			'' !== serverColors[ key ]
		) {
			newColors[ key ].color = serverColors[ key ];
		}
	} );

	return newColors;
}

function mergeScheme(
	defaultScheme: SchemeColors,
	serverScheme: SchemeColors | undefined
) {
	const newScheme = structuredClone( defaultScheme );
	if ( serverScheme ) {
		Object.keys( newScheme ).forEach( ( key ) => {
			if ( typeof serverScheme[ key ] !== 'undefined' ) {
				newScheme[ key ].color = serverScheme[ key ];
			}
		} );
	}

	return newScheme;
}

const PALETTE = mergePalette(
	DEFAULT_PALETTE,
	window.theThemeConfiguratorSettings.palette
);

const COLORS: ColorsState = mergeColors(
	DEFAULT_COLORS,
	window.theThemeConfiguratorSettings.colors
);

const SCHEMES: SchemesState = {
	root: {
		name: 'root',
		title: 'Root (Default)',
		isEnabled: true,
		colors: mergeScheme(
			DEFAULT_ROOT_SCHEME,
			window.theThemeConfiguratorSettings.schemes?.root
		),
	},
	section1: {
		name: 'section1',
		title: 'Style 1',
		isEnabled: !! window.theThemeConfiguratorSettings.schemes?.section1,
		colors: mergeScheme(
			DEFAULT_STYLE_1_SCHEME,
			window.theThemeConfiguratorSettings.schemes?.section1
		),
	},
	section2: {
		name: 'section2',
		title: 'Style 2',
		isEnabled: !! window.theThemeConfiguratorSettings.schemes?.section2,
		colors: mergeScheme(
			DEFAULT_STYLE_2_SCHEME,
			window.theThemeConfiguratorSettings.schemes?.section2
		),
	},
	section3: {
		name: 'section3',
		title: 'Style 3',
		isEnabled: !! window.theThemeConfiguratorSettings.schemes?.section3,
		colors: mergeScheme(
			DEFAULT_STYLE_3_SCHEME,
			window.theThemeConfiguratorSettings.schemes?.section3
		),
	},
	section4: {
		name: 'section4',
		title: 'Style 4',
		isEnabled: !! window.theThemeConfiguratorSettings.schemes?.section4,
		colors: mergeScheme(
			DEFAULT_STYLE_4_SCHEME,
			window.theThemeConfiguratorSettings.schemes?.section4
		),
	},
	section5: {
		name: 'section5',
		title: 'Reverse',
		isEnabled: !! window.theThemeConfiguratorSettings.schemes?.section5,
		colors: mergeScheme(
			DEFAULT_REVERSE_SCHEME,
			window.theThemeConfiguratorSettings.schemes?.section5
		),
	},
	section6: {
		name: 'section6',
		title: 'Accent 1',
		isEnabled: !! window.theThemeConfiguratorSettings.schemes?.section6,
		colors: mergeScheme(
			DEFAULT_ACCENT_1_SCHEME,
			window.theThemeConfiguratorSettings.schemes?.section6
		),
	},
	section7: {
		name: 'section7',
		title: 'Accent 2',
		isEnabled: !! window.theThemeConfiguratorSettings.schemes?.section7,
		colors: mergeScheme(
			DEFAULT_ACCENT_2_SCHEME,
			window.theThemeConfiguratorSettings.schemes?.section7
		),
	},
	section8: {
		name: 'section8',
		title: 'Accent 3',
		isEnabled: !! window.theThemeConfiguratorSettings.schemes?.section8,
		colors: mergeScheme(
			DEFAULT_ACCENT_3_SCHEME,
			window.theThemeConfiguratorSettings.schemes?.section8
		),
	},
	section9: {
		name: 'section9',
		title: 'Accent 4',
		isEnabled: !! window.theThemeConfiguratorSettings.schemes?.section9,
		colors: mergeScheme(
			DEFAULT_ACCENT_4_SCHEME,
			window.theThemeConfiguratorSettings.schemes?.section9
		),
	},
	section10: {
		name: 'section10',
		title: 'Accent 5',
		isEnabled: !! window.theThemeConfiguratorSettings.schemes?.section10,
		colors: mergeScheme(
			DEFAULT_ACCENT_5_SCHEME,
			window.theThemeConfiguratorSettings.schemes?.section10
		),
	},
	section11: {
		name: 'section11',
		title: 'Accent 6',
		isEnabled: !! window.theThemeConfiguratorSettings.schemes?.section11,
		colors: mergeScheme(
			DEFAULT_ACCENT_6_SCHEME,
			window.theThemeConfiguratorSettings.schemes?.section11
		),
	},
};

export const INITIAL_STATE: ThemeState = {
	hasChanges: false,
	palette: PALETTE,
	colors: COLORS,
	schemes: SCHEMES,
};
