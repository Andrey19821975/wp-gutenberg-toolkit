import { registerBlockType } from '@wordpress/blocks';
import { Edit as edit } from '../templates/edit';
import { save } from '../templates/save';
import { arrowRight as icon } from '@wordpress/icons';
import metadata from '../block.json';
import '../styles/editor.scss';

// @ts-ignore – metadata is block.json of the correct schema.
registerBlockType( metadata, {
	edit,
	save,
	icon,
} );
