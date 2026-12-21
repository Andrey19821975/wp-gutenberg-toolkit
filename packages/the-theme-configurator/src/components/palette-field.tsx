/**
 * WordPress dependencies
 */
import { ToggleControl, BaseControl, TextControl } from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';
import { memo } from '@wordpress/element';

/**
 * Internal dependencies
 */
import { store } from '../store';

/**
 * Types dependencies
 */
import type { PaletteColorKey } from '../types/state';
import { camelToKebab } from '../utils';

const PaletteFieldComponent = ( {
	paletteKey,
}: {
	paletteKey: PaletteColorKey;
} ) => {
	const colorSetting = useSelect(
		( select ) => {
			return select( store ).getPaletteColorSettings( paletteKey );
		},
		[ paletteKey ]
	);

	const { setPaletteColor } = useDispatch( store );
	const cssName = `var(--wp--preset--color--${ camelToKebab(
		colorSetting.slug
	) })`;

	const handleCopy = () => {
		navigator.clipboard.writeText( cssName );
	};

	return (
		<div
			style={ {
				background: '#fff',
				border: '1px solid #ddd',
				padding: '16px',
				borderRadius: '4px',
				display: 'flex',
				gap: '20px',
				flexDirection: 'column',
			} }
		>
			<BaseControl
				label={ colorSetting.name }
				id={ `palette-${ colorSetting.slug }` }
			>
				<div
					style={ {
						display: 'flex',
						gap: '20px',
					} }
				>
					<div
						style={ {
							width: '60px',
							height: '60px',
							background: cssName,
							border: '1px solid #ddd',
						} }
					></div>
					<div>
						<TextControl
							value={ colorSetting.color }
							onChange={ ( newColor ) => {
								setPaletteColor( paletteKey, newColor );
							} }
						/>
					</div>
				</div>
			</BaseControl>
			<p>{ colorSetting.description }</p>
			<p style={ { marginTop: 'auto' } }>
				Переменная: <br />
				<button
					onClick={ handleCopy }
					title={ 'Кликнете чтобы скопировать' }
					style={ { cursor: 'pointer' } }
				>
					{ cssName }
				</button>
			</p>
		</div>
	);
};

export const PaletteField = memo( PaletteFieldComponent );
