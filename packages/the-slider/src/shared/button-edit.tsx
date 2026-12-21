import {
	useBlockProps,
	InspectorControls,
	MediaUpload,
	MediaUploadCheck,
} from '@wordpress/block-editor';
import {
	PanelBody,
	PanelRow,
	TextControl,
	Button,
	ExternalLink,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import type { JSX } from 'react';
import React from 'react';

export interface SliderButtonAttributes extends Record< string, any > {
	readonly label: string;
	readonly iconId?: number;
	readonly iconUrl?: string;
	readonly borderRadius: string;
	readonly borderWidth: string;
}

export interface SliderButtonEditProps {
	readonly attributes: SliderButtonAttributes;
	readonly setAttributes: ( attrs: Partial< SliderButtonAttributes > ) => void;
	readonly direction: 'prev' | 'next';
	readonly defaultIcon: JSX.Element;
}

/**
 * Shared editor UI for the-slider/slider-button-prev and
 * the-slider/slider-button-next — identical except for the direction and
 * default (fallback) icon markup.
 */
export function SliderButtonEdit( {
	attributes,
	setAttributes,
	direction,
	defaultIcon,
}: SliderButtonEditProps ): JSX.Element {
	const { label, iconId, iconUrl, borderRadius, borderWidth } = attributes;

	const blockProps = useBlockProps( {
		className: `the-slider-button the-slider-button--${ direction }`,
		style: {
			// @ts-ignore
			'--the-slider-button-radius': borderRadius,
			'--the-slider-button-border-width': borderWidth,
		},
	} );

	return (
		<>
			<InspectorControls>
				<PanelBody title={ __( 'Icon', 'the-slider' ) } initialOpen={ true }>
					<PanelRow>
						<MediaUploadCheck>
							<MediaUpload
								onSelect={ ( media: { id: number; url: string } ) =>
									setAttributes( {
										iconId: media.id,
										iconUrl: media.url,
									} )
								}
								allowedTypes={ [ 'image' ] }
								value={ iconId }
								render={ ( { open } ) => (
									<Button variant="secondary" onClick={ open }>
										{ iconId
											? __( 'Replace icon', 'the-slider' )
											: __( 'Set custom icon', 'the-slider' ) }
									</Button>
								) }
							/>
						</MediaUploadCheck>
						{ iconId && (
							<Button
								variant="link"
								isDestructive
								onClick={ () =>
									setAttributes( {
										iconId: undefined,
										iconUrl: undefined,
									} )
								}
							>
								{ __( 'Remove', 'the-slider' ) }
							</Button>
						) }
					</PanelRow>
					<PanelRow>
						<p className="the-slider-button-icon-help">
							{ __(
								'Use an SVG with fill or stroke set to currentColor so it inherits the button\u2019s text color (this block has no color settings of its own). Remove fixed width/height so CSS controls the size.',
								'the-slider'
							) }{ ' ' }
							<ExternalLink href="https://developer.mozilla.org/en-US/docs/Web/CSS/color_value/currentcolor">
								{ __( 'Learn about currentColor', 'the-slider' ) }
							</ExternalLink>
						</p>
					</PanelRow>
				</PanelBody>
				<PanelBody title={ __( 'Border', 'the-slider' ) } initialOpen={ false }>
					<PanelRow>
						<TextControl
							label={ __( 'Border radius', 'the-slider' ) }
							value={ borderRadius }
							onChange={ ( value ) =>
								setAttributes( { borderRadius: value } )
							}
						/>
					</PanelRow>
					<PanelRow>
						<TextControl
							label={ __( 'Border width', 'the-slider' ) }
							value={ borderWidth }
							onChange={ ( value ) =>
								setAttributes( { borderWidth: value } )
							}
						/>
					</PanelRow>
				</PanelBody>
				<PanelBody title={ __( 'Label', 'the-slider' ) } initialOpen={ false }>
					<PanelRow>
						<TextControl
							label={ __( 'Accessible label', 'the-slider' ) }
							help={ __(
								'Screen-reader-only text, since these buttons ship icon-only by default.',
								'the-slider'
							) }
							value={ label }
							onChange={ ( value ) =>
								setAttributes( { label: value } )
							}
						/>
					</PanelRow>
				</PanelBody>
			</InspectorControls>
			<button { ...blockProps } type="button" disabled>
				{ iconUrl ? (
					// eslint-disable-next-line jsx-a11y/alt-text
					<img className="the-slider-button__icon" src={ iconUrl } />
				) : (
					defaultIcon
				) }
				<span className="the-slider-button__text screen-reader-text">
					{ label }
				</span>
			</button>
		</>
	);
}
