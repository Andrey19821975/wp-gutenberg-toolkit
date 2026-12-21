/**
 * WordPress dependencies
 */
import { Button, TabPanel } from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';
import {
	useCallback,
	useState,
	useEffect,
	memo,
	useMemo,
} from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';

/**
 * Internal dependencies
 */
import { ColorsTab } from './colors-tab';
import { SchemesTab } from './schemes-tab';
import { store } from '../store';
import { PaletteTab } from './palette-tab';
import { GitLabTab } from './gitlab-tab';
import { camelToKebab } from '../utils';

const TABS = [
	{ name: 'palette', title: 'Palette' },
	{ name: 'colors', title: 'Logical & Functional Colors' },
	{ name: 'schemes', title: 'Color Schemes' },
	{ name: 'textStyles', title: 'Text Styles' },
	{ name: 'blocks', title: 'Blocks' },
	{ name: 'gradients', title: 'Gradients' },
	{ name: 'spacings', title: 'Spacings' },
	{ name: 'gitlab', title: '⚙ GitLab' },
];

export const Root = memo( () => {
	const [ variables, setVariables ] = useState( [] );
	const { hasChanges, colors, schemes, palette } = useSelect( ( select ) => {
		const selectors = select( store );

		return {
			hasChanges: selectors.hasChanges(),
			colors: selectors.getColors(),
			schemes: selectors.getSchemes(),
			palette: selectors.getPalette(),
		};
	}, [] );

	useEffect( () => {
		const newVariables = [];
		Object.keys( palette ).forEach( ( key ) => {
			const color = palette[ key ];
			const name = `--wp--preset--color--${ camelToKebab( color.slug ) }`;

			if ( color.color ) {
				newVariables.push( `${ name }: ${ color.color }` );
			} else if ( color.slug.includes( 'base-' ) ) {
				const accentNumber = parseInt(
					color.slug.split( '-' ).pop(),
					10
				);

				let fallbacks: string;
				if ( 2 === accentNumber ) {
					fallbacks = 'var(--wp--preset--color--base)';
				} else {
					fallbacks = `var(--wp--preset--color--base-${
						accentNumber - 1
					})`;
				}

				newVariables.push( `${ name }: ${ fallbacks }` );
			} else if ( color.slug.includes( 'accent-' ) ) {
				const accentNumber = parseInt(
					color.slug.split( '-' ).pop(),
					10
				);

				let fallbacks: string;
				if ( 1 === accentNumber ) {
					fallbacks = 'var(--wp--preset--color--contrast)';
				} else {
					fallbacks = `var(--wp--preset--color--accent-${
						accentNumber - 1
					})`;
				}

				newVariables.push( `${ name }: ${ fallbacks }` );
			} else if ( 'base' === color.slug ) {
				newVariables.push( `${ name }: #FFF` );
			} else if ( 'contrast' === color.slug ) {
				newVariables.push( `${ name }: #000` );
			}
		} );

		Object.keys( colors ).forEach( ( key ) => {
			const color = colors[ key ];

			newVariables.push(
				`--wp--custom--color--${ camelToKebab( color.slug ) }: ${
					color.color
				}`
			);
		} );

		setVariables( Array.from( new Set( newVariables ) ) );
	}, [ colors, palette ] );

	const { toggleHasChanges } = useDispatch( store );

	const save = useCallback( () => {
		apiFetch( {
			path: '/the-theme-configurator/v1/update-theme-settings',
			method: 'POST',
			data: {
				palette,
				colors,
				schemes,
			},
		} ).then( () => {
			toggleHasChanges( false );
		} );
	}, [ palette, colors, schemes, toggleHasChanges ] );

	const cssVariables = useMemo( () => variables.join( ';' ), [ variables ] );

	return (
		<>
			<style>{ `:root { ${ cssVariables } }` }</style>
			<div>
				<Button
					label="Save"
					size="compact"
					variant="primary"
					onClick={ save }
					disabled={ ! hasChanges }
				>
					Save
				</Button>
				<TabPanel initialTabName="palette" tabs={ TABS }>
					{ ( tab ) => {
						if ( 'palette' === tab.name ) {
							return <PaletteTab />;
						}
						if ( 'colors' === tab.name ) {
							return <ColorsTab />;
						}
						if ( 'schemes' === tab.name ) {
							return <SchemesTab />;
						}
						if ( 'textStyles' === tab.name ) {
							return <p>Text style settings will be here.</p>;
						}
						if ( 'blocks' === tab.name ) {
							return <p>Blocks settings will be here.</p>;
						}
						if ( 'gradients' === tab.name ) {
							return <p>Gradients settings will be here.</p>;
						}
						if ( 'spacings' === tab.name ) {
							return <p>Spacings settings will be here.</p>;
						}
						if ( 'gitlab' === tab.name ) {
							return <GitLabTab />;
						}
						return null;
					} }
				</TabPanel>
			</div>
		</>
	);
} );
