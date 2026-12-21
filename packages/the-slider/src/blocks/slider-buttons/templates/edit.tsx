import {
	InnerBlocks,
	useBlockProps,
	useInnerBlocksProps,
	InspectorControls,
} from '@wordpress/block-editor';
import { PanelBody, PanelRow, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import type { JSX } from 'react';
import React from 'react';

export interface SliderButtonsAttributes extends Record< string, any > {
	readonly tagName: string;
	readonly outsideOffset: string;
	readonly hideBelow: string;
	readonly hideAbove: string;
}

export interface SliderButtonsEditProps {
	readonly attributes: SliderButtonsAttributes;
	readonly setAttributes: ( attrs: Partial< SliderButtonsAttributes > ) => void;
}

export function Edit( {
	attributes,
	setAttributes,
}: SliderButtonsEditProps ): JSX.Element {
	const { tagName: TagName = 'div' } = attributes;

	const style: Record< string, string > = {};
	if ( attributes.outsideOffset ) {
		// @ts-ignore
		style[ '--the-slider-buttons-outside-offset' ] = attributes.outsideOffset;
	}

	const blockProps = useBlockProps( { style } );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		allowedBlocks: [
			'the-slider/slider-button-prev',
			'the-slider/slider-button-next',
		],
		template: [
			[ 'the-slider/slider-button-prev' ],
			[ 'the-slider/slider-button-next' ],
		],
		renderAppender: InnerBlocks.ButtonBlockAppender,
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Position', 'the-slider' ) } initialOpen={ true }>
					<PanelRow>
						<TextControl
							label={ __( 'Outside offset', 'the-slider' ) }
							help={ __(
								'How far the Outside style pushes the wrapper beyond the slider edges. Any CSS length (e.g. 60px, 4rem). Has no effect with the Default or Inside style.',
								'the-slider'
							) }
							value={ attributes.outsideOffset }
							placeholder="60px"
							onChange={ ( outsideOffset ) =>
								setAttributes( { outsideOffset } )
							}
						/>
					</PanelRow>
				</PanelBody>
				<PanelBody title={ __( 'Visibility', 'the-slider' ) } initialOpen={ false }>
					<PanelRow>
						<p>
							{ __(
								'Hide this Buttons wrapper outside a viewport-width range — e.g. hide it below tablet width, or only show it above desktop width. Not shown live in this static editor preview; check the frontend to verify.',
								'the-slider'
							) }
						</p>
					</PanelRow>
					<PanelRow>
						<TextControl
							label={ __( 'Hide below', 'the-slider' ) }
							help={ __(
								'Hide when the viewport is narrower than this width (e.g. 782px). Leave empty to always show at narrow widths.',
								'the-slider'
							) }
							value={ attributes.hideBelow }
							placeholder="782px"
							onChange={ ( hideBelow ) =>
								setAttributes( { hideBelow } )
							}
						/>
					</PanelRow>
					<PanelRow>
						<TextControl
							label={ __( 'Hide above', 'the-slider' ) }
							help={ __(
								'Hide when the viewport is wider than this width (e.g. 1200px). Leave empty to always show at wide widths.',
								'the-slider'
							) }
							value={ attributes.hideAbove }
							placeholder="1200px"
							onChange={ ( hideAbove ) =>
								setAttributes( { hideAbove } )
							}
						/>
					</PanelRow>
				</PanelBody>
			</InspectorControls>
			{ /* @ts-ignore */ }
			<TagName { ...innerBlocksProps } />
		</>
	);
}
