/* eslint-disable @wordpress/no-unsafe-wp-apis */
// noinspection CssUnusedSymbol

import { addFilter } from '@wordpress/hooks';
import { __ } from '@wordpress/i18n';
import {
	TextControl,
	RadioControl,
	Button,
	__experimentalToolsPanel as ToolsPanel,
	__experimentalToolsPanelItem as ToolsPanelItem,
} from '@wordpress/components';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import type { BlockConfiguration } from '@wordpress/blocks';
import React from 'react';
import styled from '@emotion/styled';
import { trash } from '@wordpress/icons';

type Loading = undefined | string | 'lazy' | 'eager';

interface Size {
	width?: string;
	height?: string;
	crop?: string | 'off' | 'on';
}

interface BlockAttributes extends Record< string, any > {
	loadingAttribute?: Loading;
	srcsetAttribute?: Size[];
	sizesAttribute?: string;
	quality?: number;
}

const enableBlocks = [ 'core/cover', 'core/image', 'core/site-logo' ];

const StyledToolsPanelItem = styled( ToolsPanelItem )`
	grid-column: span 2;

	.components-radio-control_horizontal {
		.components-radio-control__group-wrapper {
			flex-direction: row;
			justify-content: flex-start;
		}
	}

	.group {
		border: 0;
		font-family:
			-apple-system,
			BlinkMacSystemFont,
			Segoe UI,
			Roboto,
			Oxygen-Sans,
			Ubuntu,
			Cantarell,
			Helvetica Neue,
			sans-serif;
		font-size: 13px;
		margin: 0;
		padding: 0;
	}

	.group-label {
		font-size: 11px;
		font-weight: 500;
		line-height: 1.4;
		text-transform: uppercase;
		display: block;
		padding: 0;
	}

	.group-row {
		margin-top: 8px;
	}
`;

const SizeWrapper = styled.div`
	display: flex;
	gap: 5px;

	.components-radio-control__group-wrapper {
		gap: 1px;
	}

	.components-base-control {
		flex: 70px;
	}

	.components-radio-control {
		margin-bottom: 0;
	}

	.components-button {
		top: 22px;
		position: relative;
	}
`;

function addAttributes( settings: BlockConfiguration, name: string ) {
	if ( ! enableBlocks.includes( name ) ) {
		return settings;
	}

	return {
		...settings,
		attributes: {
			...settings.attributes,
			loadingAttribute: {
				type: 'string',
			},
			srcsetAttribute: {
				type: 'array',
			},
			sizesAttribute: {
				type: 'string',
			},
			quality: {
				type: 'number',
			},
		},
	};
}

addFilter(
	'blocks.registerBlockType',
	'the-modifications/image-optimisations-attributes',
	addAttributes
);

const addSettings = createHigherOrderComponent( ( BlockEdit ) => {
	return ( props ) => {
		if ( ! enableBlocks.includes( props.name ) ) {
			return <BlockEdit { ...props } />;
		}

		const { attributes, setAttributes } = props;
		const { loadingAttribute, srcsetAttribute, sizesAttribute, quality } =
			attributes as BlockAttributes;

		return (
			<>
				<BlockEdit { ...props } />
				<InspectorControls>
					<ToolsPanel
						label={ __(
							'Optimization Attributes',
							'the-modifications'
						) }
						resetAll={ () => {
							setAttributes( {
								loadingAttribute: undefined,
								srcsetAttribute: undefined,
								sizesAttribute: undefined,
							} );
						} }
					>
						<StyledToolsPanelItem
							hasValue={ () => !! loadingAttribute }
							label={ __(
								'Loading Attribute',
								'the-modifications'
							) }
							onDeselect={ () => {
								setAttributes( {
									loadingAttribute: undefined,
								} );
							} }
							isShownByDefault
						>
							<RadioControl
								label="Loading Attribute"
								selected={ loadingAttribute }
								options={ [
									{
										label: 'Lazy',
										value: 'lazy',
									},
									{
										label: 'Edger',
										value: 'edger',
									},
								] }
								onChange={ ( newLoading ) => {
									setAttributes( {
										loadingAttribute: newLoading,
									} );
								} }
								className={
									'components-radio-control_horizontal'
								}
							/>
						</StyledToolsPanelItem>
						<StyledToolsPanelItem
							hasValue={ () =>
								!! ( srcsetAttribute && srcsetAttribute.length )
							}
							label={ __(
								'Srcset Attribute',
								'the-modifications'
							) }
							onDeselect={ () => {
								setAttributes( {
									srcsetAttribute: undefined,
								} );
							} }
							isShownByDefault
						>
							<fieldset className="group">
								<legend className="group-label">
									{ __(
										'Srcset Attribute',
										'the-modifications'
									) }
								</legend>
								{ srcsetAttribute &&
									srcsetAttribute.map( ( size, i ) => (
										<SizeWrapper
											className="group-row"
											key={ i }
										>
											<TextControl
												label={ __(
													'Width (px)',
													'the-modifications'
												) }
												type={ 'number' }
												value={ size.width || '' }
												onChange={ ( width ) => {
													srcsetAttribute[ i ].width =
														width;
													setAttributes( {
														srcsetAttribute: [
															...srcsetAttribute,
														],
													} );
												} }
												min={ 0 }
												max={ 4096 }
											/>
											<TextControl
												label={ __(
													'Heigh (px)',
													'the-modifications'
												) }
												type={ 'number' }
												value={ size.height || '' }
												onChange={ ( height ) => {
													srcsetAttribute[
														i
													].height = height;
													setAttributes( {
														srcsetAttribute: [
															...srcsetAttribute,
														],
													} );
												} }
												min={ 0 }
												step={ 4096 }
											/>
											<RadioControl
												label="Crop"
												selected={ size.crop }
												options={ [
													{
														label: __(
															'Off',
															'the-modifications'
														),
														value: 'off',
													},
													{
														label: __(
															'On',
															'the-modifications'
														),
														value: 'on',
													},
												] }
												onChange={ ( crop ) => {
													srcsetAttribute[ i ].crop =
														crop;
													setAttributes( {
														srcsetAttribute: [
															...srcsetAttribute,
														],
													} );
												} }
											/>
											<Button
												isDestructive
												onClick={ () => {
													srcsetAttribute.splice(
														i,
														1
													);

													setAttributes( {
														srcsetAttribute: [
															...srcsetAttribute,
														],
													} );
												} }
												size={ 'compact' }
												icon={ trash }
												label={ __(
													'Delete Item',
													'the-modifications'
												) }
											/>
										</SizeWrapper>
									) ) }
								<div className="group-row">
									<Button
										variant="primary"
										onClick={ () => {
											const newSrcsetAttribute = [
												...( srcsetAttribute
													? srcsetAttribute
													: [] ),
											];

											newSrcsetAttribute.push( {
												width: '',
												height: '',
												crop: 'off',
											} );

											setAttributes( {
												srcsetAttribute:
													newSrcsetAttribute,
											} );
										} }
									>
										{ __(
											'Add Size',
											'the-modifications'
										) }
									</Button>
								</div>
							</fieldset>
						</StyledToolsPanelItem>
						<StyledToolsPanelItem
							hasValue={ () => !! sizesAttribute }
							label={ __(
								'Sizes Attribute',
								'the-modifications'
							) }
							onDeselect={ () => {
								setAttributes( {
									sizesAttribute: undefined,
								} );
							} }
							isShownByDefault
						>
							<TextControl
								label={ __(
									'Sizes Attribute',
									'the-modifications'
								) }
								type={ 'text' }
								value={ sizesAttribute || '' }
								onChange={ ( newSizesAttribute ) => {
									setAttributes( {
										sizesAttribute: newSizesAttribute,
									} );
								} }
								placeholder="(max-width: 123px) 100vw, 123px"
							/>
						</StyledToolsPanelItem>
						<StyledToolsPanelItem
							hasValue={ () => !! quality }
							label={ __( 'Quality', 'the-modifications' ) }
							onDeselect={ () => {
								setAttributes( {
									quality: undefined,
								} );
							} }
						>
							<TextControl
								label={ __( 'Quality', 'the-modifications' ) }
								type={ 'number' }
								value={ quality || '' }
								onChange={ ( newQuality ) => {
									setAttributes( {
										quality: parseInt( newQuality ),
									} );
								} }
								min={ 1 }
								max={ 100 }
								step={ 1 }
								help={ __(
									'The quality applies only to the above dimensions. By default, 82 is used, but can be changed by plugins or theme.',
									'the-modifications'
								) }
							/>
						</StyledToolsPanelItem>
					</ToolsPanel>
				</InspectorControls>
			</>
		);
	};
}, 'withImageOptimisations' );

addFilter(
	'editor.BlockEdit',
	'the-modifications/image-optimisations-settings',
	addSettings
);
