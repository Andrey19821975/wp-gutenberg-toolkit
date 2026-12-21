import {
	useBlockProps,
	useInnerBlocksProps,
	InspectorControls,
} from '@wordpress/block-editor';
import { PanelBody, PanelRow, RangeControl, SelectControl, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { useInstanceId } from '@wordpress/compose';
import type { JSX } from 'react';
import React from 'react';
import { getWrapperCarouselCss, getEffectiveSlideWidth } from '../utils';

export interface BreakpointOverride extends Record< string, unknown > {
	mediaQuery: string;
	active: boolean;
}

export interface SliderWrapperContext {
	readonly 'the-slider/axis'?: string;
	readonly 'the-slider/active'?: boolean;
	readonly 'the-slider/breakpoints'?: BreakpointOverride[];
}

export interface SliderWrapperAttributes extends Record< string, any > {
	readonly tagName: string;
	readonly slideWidthMode: 'fill' | 'multiple' | 'auto' | 'custom';
	readonly slidesPerView: number;
	readonly slideMinWidth: string;
	readonly slideWidth: string;
	readonly slideGap: string;
}

export interface SliderWrapperEditProps {
	readonly attributes: SliderWrapperAttributes;
	readonly setAttributes: ( attrs: Partial< SliderWrapperAttributes > ) => void;
	readonly context: SliderWrapperContext;
}

export function Edit( {
	attributes,
	setAttributes,
	context,
}: SliderWrapperEditProps ): JSX.Element {
	const { tagName: TagName = 'div' } = attributes;
	const instanceId = useInstanceId( Edit, 'the-slider-wrapper' );

	const isActive = context[ 'the-slider/active' ] ?? true;
	const breakpoints = context[ 'the-slider/breakpoints' ] || [];
	const isYAxis = context[ 'the-slider/axis' ] === 'y';

	const effectiveSlideWidth = getEffectiveSlideWidth(
		attributes.slideWidthMode,
		attributes.slideWidth,
		attributes.slidesPerView,
		attributes.slideMinWidth
	);

	const style: Record< string, string > = {};
	// @ts-ignore
	style[ '--the-slider-wrapper-slide-width' ] = effectiveSlideWidth;
	if ( attributes.slideGap ) {
		// @ts-ignore
		style[ '--the-slider-gap' ] = attributes.slideGap;
	}

	const blockProps = useBlockProps( {
		id: instanceId,
		className: 'the-slider-wrapper__track',
		style,
	} );
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		allowedBlocks: [ 'the-slider/slider-slide', 'the-slider/slider-buttons' ],
		template: [ [ 'the-slider/slider-slide' ] ],
	} );

	// Мы не можем выводить стили в редакторе, так как:
	// - В редакторе мы не делаем слайдер.
	// - Если мы решим делать слайдер, то стили не попадут, так как мы меняем HTML в рендере.
	const css = '';
	/*const css = getWrapperCarouselCss( {
		selectorTrack: `#${ instanceId }`,
		selectorViewport: `#${ instanceId }-viewport`,
		isYAxis,
		isActive,
		breakpoints,
	} );*/

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Slide Sizing', 'the-slider' ) } initialOpen={ true }>
					<PanelRow>
						<SelectControl
							label={ __( 'Slide width', 'the-slider' ) }
							value={ attributes.slideWidthMode }
							options={ [
								{
									label: __( 'Fill (1 per view)', 'the-slider' ),
									value: 'fill',
								},
								{
									label: __( 'Multiple per view', 'the-slider' ),
									value: 'multiple',
								},
								{
									label: __(
										'Auto (own content width, e.g. logos)',
										'the-slider'
									),
									value: 'auto',
								},
								{
									label: __( 'Custom', 'the-slider' ),
									value: 'custom',
								},
							] }
							onChange={ ( slideWidthMode ) =>
								setAttributes( {
									slideWidthMode:
										slideWidthMode as SliderWrapperAttributes[ 'slideWidthMode' ],
								} )
							}
						/>
					</PanelRow>
					{ attributes.slideWidthMode === 'multiple' && (
						<>
							<PanelRow>
								<RangeControl
									label={ __( 'Slides per view', 'the-slider' ) }
									help={ __(
										'How many equal-width slides fit on screen at once, e.g. 3 cards side by side on desktop.',
										'the-slider'
									) }
									value={ attributes.slidesPerView }
									min={ 1 }
									max={ 8 }
									onChange={ ( slidesPerView ) =>
										setAttributes( { slidesPerView } )
									}
								/>
							</PanelRow>
							<PanelRow>
								<TextControl
									label={ __( 'Minimum slide width', 'the-slider' ) }
									help={ __(
										"The floor each slide won't shrink below. Once the viewport is too narrow to fit all slides per view at this width, the row overflows and becomes a scrollable carousel (revealing Buttons/Progress/Pagination if present) — shrinking back out hides them again.",
										'the-slider'
									) }
									value={ attributes.slideMinWidth }
									onChange={ ( slideMinWidth ) =>
										setAttributes( { slideMinWidth } )
									}
								/>
							</PanelRow>
						</>
					) }
					{ attributes.slideWidthMode === 'custom' && (
						<PanelRow>
							<TextControl
								label={ __( 'Custom width', 'the-slider' ) }
								help={ __(
									'Any CSS length, e.g. 320px, 25%, or a clamp()/calc() expression.',
									'the-slider'
								) }
								value={ attributes.slideWidth }
								onChange={ ( slideWidth ) =>
									setAttributes( { slideWidth } )
								}
							/>
						</PanelRow>
					) }
					<PanelRow>
						<TextControl
							label={ __( 'Gap between slides', 'the-slider' ) }
							help={ __(
								'Distinct from the block spacing/blockGap setting used when the carousel is inactive.',
								'the-slider'
							) }
							value={ attributes.slideGap }
							onChange={ ( slideGap ) =>
								setAttributes( { slideGap } )
							}
						/>
					</PanelRow>
				</PanelBody>
			</InspectorControls>
			{ css && <style>{ css }</style> }
			{ /*
			 * Editor-only approximation: the frontend's render.php pulls a nested
			 * slider-buttons block out into a __stage sibling of __viewport (so
			 * an "Outside" style can overflow past the clipped viewport instead
			 * of being clipped by it — see render.php). InnerBlocks here has no
			 * equivalent way to split one flat list of children into two
			 * different DOM parents, so the editor preview still nests Buttons
			 * inside __viewport and therefore still clips an "Outside" style in
			 * the canvas. This mirrors the existing static-editor-preview /
			 * live-Embla-on-frontend tradeoff already made for the whole block. */ }
			<div className="the-slider-wrapper__stage">
				<div id={ `${ instanceId }-viewport` } className="the-slider-wrapper__viewport">
					{ /* @ts-ignore */ }
					<TagName { ...innerBlocksProps } />
				</div>
			</div>
		</>
	);
}
