import {
	useBlockProps,
	useInnerBlocksProps,
	InspectorControls,
} from '@wordpress/block-editor';
import { PanelBody, PanelRow, RadioControl, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import type { JSX } from 'react';
import React from 'react';

export interface SlideAttributes extends Record< string, any > {
	readonly tagName: string;
	readonly slideWidth: string;
}

export interface SlideEditProps {
	readonly attributes: SlideAttributes;
	readonly setAttributes: ( attrs: Partial< SlideAttributes > ) => void;
}

function isPresetWidth( value: string ): value is 'inherit' | 'auto' {
	return value === 'inherit' || value === 'auto';
}

export function Edit( { attributes, setAttributes }: SlideEditProps ): JSX.Element {
	const { tagName: TagName = 'div', slideWidth } = attributes;

	const style: Record< string, string > = {};
	if ( slideWidth && slideWidth !== 'inherit' ) {
		// @ts-ignore
		style[ '--the-slider-slide-width' ] = slideWidth;
	}

	const blockProps = useBlockProps( { style } );
	const innerBlocksProps = useInnerBlocksProps( blockProps );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Width', 'the-slider' ) } initialOpen={ true }>
					<PanelRow>
						<RadioControl
							label={ __( 'Slide width', 'the-slider' ) }
							selected={
								isPresetWidth( slideWidth ) ? slideWidth : 'custom'
							}
							options={ [
								{ label: __( 'Inherit from Wrapper', 'the-slider' ), value: 'inherit' },
								{ label: __( 'Auto (own content width)', 'the-slider' ), value: 'auto' },
								{ label: __( 'Custom', 'the-slider' ), value: 'custom' },
							] }
							onChange={ ( newValue ) => {
								setAttributes( {
									slideWidth:
										newValue === 'custom' ? '50%' : newValue,
								} );
							} }
						/>
					</PanelRow>
					{ ! isPresetWidth( slideWidth ) && (
						<PanelRow>
							<TextControl
								label={ __( 'Custom width', 'the-slider' ) }
								value={ slideWidth }
								onChange={ ( newSlideWidth ) =>
									setAttributes( { slideWidth: newSlideWidth } )
								}
							/>
						</PanelRow>
					) }
				</PanelBody>
			</InspectorControls>
			{ /* @ts-ignore */ }
			<TagName { ...innerBlocksProps } />
		</>
	);
}
