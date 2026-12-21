/**
 * WordPress dependencies
 */
import { useDispatch, useSelect } from '@wordpress/data';
import { BaseControl, TextControl } from '@wordpress/components';
import { memo } from '@wordpress/element';

/**
 * Internal dependencies
 */
import { store } from '../store';
import { camelToKebab } from '../utils';

/**
 * Types dependencies
 */
import type { SchemeKey, SchemeColorKey } from '../types/state';

const SchemeFieldComponent = ( {
	schemeKey,
	colorKey,
}: {
	schemeKey: SchemeKey;
	colorKey: SchemeColorKey;
} ) => {
	const colorSetting = useSelect(
		( select ) => {
			return select( store ).getSchemeColorSettings(
				schemeKey,
				colorKey
			);
		},
		[ schemeKey, colorKey ]
	);

	const { setSchemeColor } = useDispatch( store );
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
				id={ `palette-${ schemeKey }-${ colorKey }` }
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
							background: colorSetting.color,
							border: '1px solid #ddd',
						} }
					></div>
					<div>
						<TextControl
							value={ colorSetting.color }
							onChange={ ( newColor ) => {
								setSchemeColor( schemeKey, colorKey, newColor );
							} }
						/>
					</div>
				</div>
			</BaseControl>
			<p style={ { marginTop: 'auto', marginBottom: '0' } }>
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

export const SchemeField = memo( SchemeFieldComponent );
