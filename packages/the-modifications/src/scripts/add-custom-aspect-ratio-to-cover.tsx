/**
 * Adds a real, selectable "Custom" aspect ratio to the core/cover block's
 * Aspect ratio control, driven by two dedicated width/height number fields
 * (mirroring the spirit of core/image's aspect-ratio + dimensions tool,
 * see @wordpress/block-editor's components/dimensions-tool).
 *
 * core/cover only ships a fixed preset list (or "Original"/auto) via its
 * `supports.dimensions.aspectRatio` block support - there is no way for the
 * user to type a custom ratio. We disable that built-in control on the
 * client only (the PHP-registered block support - and therefore the
 * server-side `aspect-ratio` CSS render - is left completely untouched) and
 * render our own control into the very same "Dimensions" panel slot, so it
 * looks and sits exactly like a native control.
 */

import React, { useState } from 'react';
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls, useSettings } from '@wordpress/block-editor';
import {
	SelectControl,
	__experimentalToolsPanelItem as ToolsPanelItem,
	__experimentalNumberControl as NumberControl,
} from '@wordpress/components';
import { __, _x } from '@wordpress/i18n';
import type { BlockConfiguration } from '@wordpress/blocks';

const CUSTOM_RATIO_VALUE = 'custom';

function isExplicitAspectRatio( value: unknown ): boolean {
	if ( typeof value !== 'string' && typeof value !== 'number' ) {
		return false;
	}
	const normalized = `${ value }`.trim().toLowerCase();
	return normalized !== '' && normalized !== 'auto';
}

function withoutEmpty< T extends Record< string, any > >(
	object: T | undefined
): T | undefined {
	if ( ! object ) {
		return object;
	}
	const cleaned = Object.fromEntries(
		Object.entries( object ).filter( ( [ , value ] ) => value !== undefined )
	) as T;
	return Object.keys( cleaned ).length ? cleaned : undefined;
}

/**
 * Adds the `aspectRatioWidth`/`aspectRatioHeight` attributes to core/cover
 * and disables its built-in aspect-ratio dimensions support on the client
 * only, so our own control (below) fully replaces the stock one in the
 * editor while the server-side render (PHP block support, unaffected by a
 * client-only `blocks.registerBlockType` filter) keeps applying whatever
 * `style.dimensions.aspectRatio` ends up on the attributes - exactly the
 * same attribute path core already writes to.
 */
function addCustomAspectRatioToCoverSupport(
	settings: BlockConfiguration,
	name: string
) {
	if ( 'core/cover' !== name ) {
		return settings;
	}

	return {
		...settings,
		attributes: {
			...settings.attributes,
			aspectRatioWidth: {
				type: 'number',
			},
			aspectRatioHeight: {
				type: 'number',
			},
		},
		supports: {
			...settings.supports,
			dimensions: {
				...( settings.supports as any )?.dimensions,
				aspectRatio: false,
			},
		},
	};
}

addFilter(
	'blocks.registerBlockType',
	'the-modifications/add-custom-aspect-ratio-to-cover-support',
	addCustomAspectRatioToCoverSupport
);

interface CoverAspectRatioAttributes {
	style?: { dimensions?: { aspectRatio?: string; [ k: string ]: any } };
	aspectRatioWidth?: number;
	aspectRatioHeight?: number;
}

type RatioOption = { label: string; value: string };

/**
 * Custom aspect ratio control rendered into the same `InspectorControls
 * group="dimensions"` slot the native (now-disabled) control used to fill,
 * so it looks like a native "Aspect ratio" field. Presets are read from the
 * same theme.json settings core's own AspectRatioTool reads
 * (`dimensions.aspectRatios.default` / `.theme` / `dimensions.defaultAspectRatios`),
 * plus a real, always-selectable "Custom" option backed by two width/height
 * number fields.
 */
function CoverAspectRatioControl( {
	attributes,
	setAttributes,
	clientId,
}: {
	attributes: CoverAspectRatioAttributes;
	setAttributes: ( next: Partial< CoverAspectRatioAttributes > ) => void;
	clientId: string;
} ) {
	const { aspectRatioWidth, aspectRatioHeight } = attributes;
	const currentRatio = attributes.style?.dimensions?.aspectRatio;

	const [ defaultRatios, themeRatios, showDefaultRatios ] = useSettings(
		'dimensions.aspectRatios.default',
		'dimensions.aspectRatios.theme',
		'dimensions.defaultAspectRatios'
	) as [
		Array< { name: string; ratio: string } > | undefined,
		Array< { name: string; ratio: string } > | undefined,
		boolean | undefined
	];

	const presetOptions: RatioOption[] = [
		...( showDefaultRatios
			? ( defaultRatios ?? [] ).map( ( { name, ratio } ) => ( {
					label: name,
					value: ratio,
			  } ) )
			: [] ),
		...( themeRatios ?? [] ).map( ( { name, ratio } ) => ( {
			label: name,
			value: ratio,
		} ) ),
	];

	const isKnownPresetRatio = ( ratio?: string ) =>
		!! ratio && presetOptions.some( ( option ) => option.value === ratio );

	const [ isCustomSelected, setIsCustomSelected ] = useState< boolean >(
		() =>
			isExplicitAspectRatio( currentRatio ) &&
			! isKnownPresetRatio( currentRatio )
	);

	const options: RatioOption[] = [
		{
			label: _x(
				'Original',
				'Aspect ratio option for dimensions control'
			),
			value: 'auto',
		},
		...presetOptions,
		{
			label: _x(
				'Custom',
				'Aspect ratio option for dimensions control'
			),
			value: CUSTOM_RATIO_VALUE,
		},
	];

	const selectValue = isCustomSelected
		? CUSTOM_RATIO_VALUE
		: isExplicitAspectRatio( currentRatio )
		? currentRatio
		: 'auto';

	const setAspectRatioStyle = ( newRatio: string | undefined ) => {
		setAttributes( {
			style: withoutEmpty( {
				...attributes.style,
				dimensions: withoutEmpty( {
					...attributes.style?.dimensions,
					aspectRatio: newRatio,
				} ),
			} ),
		} );
	};

	const onSelectChange = ( newValue: string ) => {
		if ( newValue === CUSTOM_RATIO_VALUE ) {
			setIsCustomSelected( true );
			// Restore the last custom width/height, if any, immediately.
			if ( aspectRatioWidth && aspectRatioHeight ) {
				setAspectRatioStyle(
					`${ aspectRatioWidth }/${ aspectRatioHeight }`
				);
			} else {
				setAspectRatioStyle( undefined );
			}
			return;
		}

		setIsCustomSelected( false );
		setAspectRatioStyle( newValue === 'auto' ? undefined : newValue );
	};

	const onCustomDimensionChange = (
		dimension: 'aspectRatioWidth' | 'aspectRatioHeight',
		rawValue: string
	) => {
		const parsed = rawValue === '' ? undefined : Number( rawValue );
		const nextWidth =
			dimension === 'aspectRatioWidth' ? parsed : aspectRatioWidth;
		const nextHeight =
			dimension === 'aspectRatioHeight' ? parsed : aspectRatioHeight;

		const nextAttributes: Partial< CoverAspectRatioAttributes > = {
			[ dimension ]: parsed,
		};

		if ( nextWidth && nextHeight ) {
			nextAttributes.style = withoutEmpty( {
				...attributes.style,
				dimensions: withoutEmpty( {
					...attributes.style?.dimensions,
					aspectRatio: `${ nextWidth }/${ nextHeight }`,
				} ),
			} );
		}

		setAttributes( nextAttributes );
	};

	return (
		<InspectorControls group="dimensions">
			<ToolsPanelItem
				label={ __( 'Aspect ratio', 'the-modifications' ) }
				hasValue={ () => isExplicitAspectRatio( currentRatio ) }
				onDeselect={ () => {
					setIsCustomSelected( false );
					setAspectRatioStyle( undefined );
				} }
				isShownByDefault
				panelId={ clientId }
			>
				<SelectControl
					label={ __( 'Aspect ratio', 'the-modifications' ) }
					value={ selectValue }
					options={ options }
					onChange={ onSelectChange }
				/>
				{ isCustomSelected && (
					<div className="the-modifications-cover-custom-aspect-ratio">
						<NumberControl
							label={ __( 'Width', 'the-modifications' ) }
							value={ aspectRatioWidth ?? '' }
							min={ 1 }
							// @ts-ignore
							onChange={ ( value: string ) =>
								onCustomDimensionChange(
									'aspectRatioWidth',
									value
								)
							}
						/>
						<NumberControl
							label={ __( 'Height', 'the-modifications' ) }
							value={ aspectRatioHeight ?? '' }
							min={ 1 }
							// @ts-ignore
							onChange={ ( value: string ) =>
								onCustomDimensionChange(
									'aspectRatioHeight',
									value
								)
							}
						/>
					</div>
				) }
			</ToolsPanelItem>
		</InspectorControls>
	);
}

const withCoverCustomAspectRatioControl = createHigherOrderComponent(
	( BlockEdit ) => {
		return ( props: any ) => {
			if ( 'core/cover' !== props.name ) {
				return <BlockEdit { ...props } />;
			}

			return (
				<>
					<BlockEdit { ...props } />
					<CoverAspectRatioControl
						attributes={ props.attributes }
						setAttributes={ props.setAttributes }
						clientId={ props.clientId }
					/>
				</>
			);
		};
	},
	'withCoverCustomAspectRatioControl'
);

addFilter(
	'editor.BlockEdit',
	'the-modifications/add-custom-aspect-ratio-to-cover-control',
	withCoverCustomAspectRatioControl
);

/**
 * Because the native `dimensions.aspectRatio` block support is disabled on
 * the client for core/cover (see addCustomAspectRatioToCoverSupport above),
 * core's own editor-canvas CSS application for aspect-ratio (normally wired
 * through @wordpress/block-editor's dimensions hook) no longer runs for this
 * block. Re-apply the same minimal, visual-only behaviour directly to the
 * block-list wrapper so the editor canvas matches the front end: set the
 * `aspect-ratio` CSS custom property and the `has-aspect-ratio` class, and
 * unset `min-height`/`height` so they cannot fight the ratio (mirrors
 * `wp_render_dimensions_support()` in wp-includes/block-supports/dimensions.php).
 */
const withCoverCustomAspectRatioCanvasStyle = createHigherOrderComponent(
	( BlockListBlock ) => {
		return ( props: any ) => {
			const ratio = props?.attributes?.style?.dimensions?.aspectRatio;

			if (
				props.name !== 'core/cover' ||
				! isExplicitAspectRatio( ratio )
			) {
				return <BlockListBlock { ...props } />;
			}

			const wrapperProps = {
				...props.wrapperProps,
				className: `${
					props.wrapperProps?.className || ''
				} has-aspect-ratio`.trim(),
				style: {
					...props.wrapperProps?.style,
					aspectRatio: ratio,
					minHeight: 'unset',
					height: 'unset',
				},
			};

			return <BlockListBlock { ...props } wrapperProps={ wrapperProps } />;
		};
	},
	'withCoverCustomAspectRatioCanvasStyle'
);

addFilter(
	'editor.BlockListBlock',
	'the-modifications/add-custom-aspect-ratio-to-cover-canvas-style',
	withCoverCustomAspectRatioCanvasStyle
);
