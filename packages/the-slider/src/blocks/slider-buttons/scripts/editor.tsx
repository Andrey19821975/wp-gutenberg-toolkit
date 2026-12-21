import { registerBlockType, registerBlockStyle } from '@wordpress/blocks';
import { Edit as edit } from '../templates/edit';
import { save } from '../templates/save';
import { __ } from '@wordpress/i18n';
import { arrowRight as icon } from '@wordpress/icons';
import metadata from '../block.json';
import '../styles/editor.scss';

// @ts-ignore – metadata is block.json of the correct schema.
registerBlockType( metadata, {
	edit,
	save,
	icon,
} );

registerBlockStyle( 'the-slider/slider-buttons', {
	name: 'default',
	label: __( 'Default', 'the-slider' ),
	isDefault: true,
} );

// "Inside" and "Outside" are always vertically centered against the
// Slider's Wrapper/viewport height (not the full Slider, which may also
// contain Progress/Pagination below it) — see the frontend height sync in
// scripts/module.ts and the corresponding rules in styles/main.scss.
registerBlockStyle( 'the-slider/slider-buttons', {
	name: 'inside',
	label: __( 'Inside', 'the-slider' ),
} );

registerBlockStyle( 'the-slider/slider-buttons', {
	name: 'outside',
	label: __( 'Outside', 'the-slider' ),
} );
