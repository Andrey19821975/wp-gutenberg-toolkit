/**
 * WordPress dependencies
 */
import { useSelect } from '@wordpress/data';

/**
 * Internal dependencies
 */
import { store } from '../store';
import { COLOR_GROUPS } from '../store/state/colors';
import { ColorField } from './color-field';

/**
 * Types dependencies
 */
import type { ColorKey, PaletteColorKey } from '../types/state';

export const ColorGroup = ( { groupKey }: { groupKey: string } ) => {
	const { colorList, schemes, palette } = useSelect( ( select ) => {
		const selectors = select( store );

		return {
			colors: selectors.getColors(),
			colorList: selectors.getColorList(),
			schemes: selectors.getSchemes(),
			palette: selectors.getPalette(),
		};
	}, [] );

	const colorGroup = COLOR_GROUPS[ groupKey ];

	return (
		<div
			style={ {
				border: '1px solid #ddd',
				padding: '16px',
				borderRadius: '4px',
			} }
		>
			<h2>{ colorGroup.title }</h2>
			<p>{ colorGroup.description }</p>
			{ 'root' === groupKey && (
				<div
					style={ {
						display: 'grid',
						gridTemplateColumns:
							'repeat(auto-fill, minmax(300px, 1fr))',
						gap: '20px',
						marginTop: '20px',
						marginBottom: '20px',
					} }
				>
					{ colorGroup.colors.map( ( colorKey: ColorKey ) => {
						return (
							<ColorField
								key={ colorKey }
								colorKey={ colorKey }
								colorList={ colorList }
							/>
						);
					} ) }
				</div>
			) }
			{ groupKey === 'styles' &&
				Object.keys( schemes )
					.filter( ( schemeKey ) => schemeKey !== 'root' )
					.map( ( schemeKey ) => (
						<div
							key={ schemeKey }
							style={ {
								border: '1px solid #ddd',
								padding: '16px 8px',
								borderRadius: '4px',
								margin: '0 -8px 8px -8px',
							} }
						>
							<h3>{ schemes[ schemeKey ].title }</h3>
							<div
								style={ {
									display: 'grid',
									gridTemplateColumns:
										'repeat(auto-fill, minmax(300px, 1fr))',
									gap: '20px',
									marginTop: '20px',
									marginBottom: '20px',
								} }
							>
								{ colorGroup.colors.map(
									( colorKeyTemplate: string ) => {
										const colorKey =
											colorKeyTemplate.replace(
												'{schemeKey}',
												schemeKey.replace( '-', '' )
											) as ColorKey;

										return (
											<ColorField
												key={ colorKey }
												colorKey={ colorKey }
												colorList={ colorList }
											/>
										);
									}
								) }
							</div>
						</div>
					) ) }
			{ 'hasColor' === groupKey &&
				Object.keys( palette ).map( ( paletteKey: PaletteColorKey ) => (
					<div
						key={ paletteKey }
						style={ {
							border: '1px solid #ddd',
							padding: '16px 8px',
							borderRadius: '4px',
							margin: '0 -8px 8px -8px',
						} }
					>
						<h3>{ palette[ paletteKey ].name }</h3>
						<div
							style={ {
								display: 'grid',
								gridTemplateColumns:
									'repeat(auto-fill, minmax(300px, 1fr))',
								gap: '20px',
								marginTop: '20px',
								marginBottom: '20px',
							} }
						>
							{ colorGroup.colors.map(
								( colorKeyTemplate: string ) => {
									const colorKey = colorKeyTemplate.replace(
										'{paletteKey}',
										paletteKey.replace( '-', '' )
									) as ColorKey;

									return (
										<ColorField
											key={ colorKey }
											colorKey={ colorKey }
											colorList={ colorList }
										/>
									);
								}
							) }
						</div>
					</div>
				) ) }
		</div>
	);
};
