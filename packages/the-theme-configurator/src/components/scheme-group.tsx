/**
 * WordPress dependencies
 */
import { useSelect } from '@wordpress/data';

/**
 * Internal dependencies
 */
import { store } from '../store';
import { SCHEME_COLOR_GROUPS } from '../store/state/schemes';

/**
 * Types dependencies
 */
import {
	ColorSubGroup,
	PaletteColorKey,
	SchemeColorKey,
	SchemeKey,
} from '../types/state';
import { SchemeField } from './scheme-field';

const SchemeSubGroup = ( {
	subGroup,
	schemeKey,
}: {
	subGroup: ColorSubGroup;
	schemeKey: SchemeKey;
} ) => {
	return (
		<div
			style={ {
				border: '1px solid #ddd',
				padding: '16px 8px',
				borderRadius: '4px',
				margin: '0 0px 8px 0px',
			} }
		>
			<h2>{ subGroup.title }</h2>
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
				{ subGroup.colors.map( ( colorKeyTemplate: string ) => {
					const colorKey = colorKeyTemplate.replace(
						'{schemeKey}',
						schemeKey.replace( '-', '' )
					) as SchemeColorKey;

					return (
						<SchemeField
							key={ colorKey }
							colorKey={ colorKey }
							schemeKey={ schemeKey }
						/>
					);
				} ) }
			</div>
			{ subGroup.subGroups && (
				<SchemeSubGroups
					subGroups={ subGroup.subGroups }
					schemeKey={ schemeKey }
				/>
			) }
		</div>
	);
};

const SchemeSubGroups = ( {
	subGroups,
	schemeKey,
}: {
	subGroups: ColorSubGroup[];
	schemeKey: SchemeKey;
} ) => {
	return subGroups.map( ( subGroup, index ) => {
		return (
			<SchemeSubGroup
				key={ index }
				subGroup={ subGroup }
				schemeKey={ schemeKey }
			/>
		);
	} );
};

export const SchemeGroup = ( {
	groupKey,
	schemeKey,
}: {
	groupKey: string;
	schemeKey: SchemeKey;
} ) => {
	const { palette } = useSelect( ( select ) => {
		const selectors = select( store );

		return {
			palette: selectors.getPalette(),
		};
	}, [] );

	const colorGroup = SCHEME_COLOR_GROUPS[ groupKey ];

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
			{ 'elements' === groupKey && (
				<>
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
									'{schemeKey}',
									schemeKey.replace( '-', '' )
								) as SchemeColorKey;

								return (
									<SchemeField
										key={ colorKey }
										colorKey={ colorKey }
										schemeKey={ schemeKey }
									/>
								);
							}
						) }
					</div>
					<SchemeSubGroups
						subGroups={ colorGroup.subGroups }
						schemeKey={ schemeKey }
					/>
				</>
			) }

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
					{ colorGroup.colors.map( ( colorKey: SchemeColorKey ) => (
						<SchemeField
							key={ colorKey }
							colorKey={ colorKey }
							schemeKey={ schemeKey }
						/>
					) ) }
				</div>
			) }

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
									) as SchemeColorKey;

									return (
										<SchemeField
											key={ colorKey }
											colorKey={ colorKey }
											schemeKey={ schemeKey }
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
