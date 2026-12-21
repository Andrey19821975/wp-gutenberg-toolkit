/**
 * WordPress dependencies
 */
import { BaseControl, TextControl } from '@wordpress/components';
import { useDispatch, useSelect } from '@wordpress/data';
import { memo } from '@wordpress/element';

/**
 * Internal dependencies
 */
import { store } from '../store';

/**
 * Types dependencies
 */
import type { ColorKey } from '../types/state';
import { camelToKebab } from '../utils';

const ColorFieldComponent = ( {
	colorKey,
	colorList,
}: {
	colorKey: ColorKey;
	colorList: string[];
} ) => {
	const colorSetting = useSelect(
		( select ) => {
			return select( store ).getColorSettings( colorKey );
		},
		[ colorKey ]
	);

	const { setColor } = useDispatch( store );
	const cssName = `var(--wp--custom--color--${ camelToKebab(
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
								setColor( colorKey, newColor );
							} }
							list={ 'colors' }
						/>
						<datalist id={ 'colors' }>
							{ colorList.map( ( prop ) => (
								<option key={ prop } value={ prop } />
							) ) }
						</datalist>
					</div>
				</div>
			</BaseControl>
			<p style={ { marginTop: 'auto' } }>
				Переменная: <br />
				<button
					onClick={ handleCopy }
					title={ 'Кликнете чтобы скопировать' }
					style={ {
						cursor: 'pointer',
						textAlign: 'left',
						wordBreak: 'break-all',
					} }
				>
					{ cssName }
				</button>
			</p>
		</div>
	);
};

export const ColorField = memo( ColorFieldComponent );
