import { addFilter } from '@wordpress/hooks';
import { __ } from '@wordpress/i18n';
import { PanelBody, PanelRow, TextControl } from '@wordpress/components';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import type {
	BlockConfiguration,
	BlockInstance,
	BlockSaveProps,
} from '@wordpress/blocks';
import React from 'react';

interface BlockSavePropsWithStyle extends BlockSaveProps< any > {
	style: Record< string, string >;
}

const enableMaxWidthForBlocks = [
	'core/group',
	'core/column',
	'core/columns',
	'core/paragraph',
	'core/header',
	'core/list',
];

function addMaxWidthInAttributes( settings: BlockConfiguration, name: string ) {
	if ( ! enableMaxWidthForBlocks.includes( name ) ) {
		return settings;
	}

	return {
		...settings,
		attributes: {
			...settings.attributes,
			maxWidth: {
				type: 'number',
			},
		},
	};
}

addFilter(
	'blocks.registerBlockType',
	'core-modifications/max-width-in-attributes',
	addMaxWidthInAttributes
);

const withMaxWidthProps = createHigherOrderComponent( ( BlockListBlock ) => {
	return ( props ) => {
		const {
			attributes: { maxWidth },
			wrapperProps,
		} = props;

		if (
			! enableMaxWidthForBlocks.includes( props.name ) ||
			maxWidth === undefined ||
			maxWidth === 0
		) {
			return <BlockListBlock { ...props } />;
		}

		const newProps = {
			...props,
			wrapperProps: {
				...wrapperProps,
				className: `${
					wrapperProps?.className || ''
				} has-max-width`.trim(),
				style: {
					'--max-width': `${ maxWidth }px`,
					...wrapperProps?.style,
				},
			},
		};

		return <BlockListBlock { ...newProps } />;
	};
}, 'withMaxWidthProps' );

addFilter(
	'editor.BlockListBlock',
	'core-modifications/max-width-props',
	withMaxWidthProps
);

const WithMaxWidthInSettings = createHigherOrderComponent( ( BlockEdit ) => {
	return ( props ) => {
		if ( ! enableMaxWidthForBlocks.includes( props.name ) ) {
			return <BlockEdit { ...props } />;
		}

		const { attributes, setAttributes } = props;
		const maxWidth = attributes.maxWidth
			? attributes.maxWidth.toString()
			: '';

		return (
			<>
				<BlockEdit { ...props } />
				<InspectorControls group="styles">
					<PanelBody initialOpen={ true }>
						<PanelRow>
							<TextControl
								label={ __( 'Max Width (px)' ) }
								type={ 'number' }
								value={ maxWidth }
								autoComplete={ 'off' }
								autoCapitalize={ 'none' }
								onChange={ ( newMaxWidth ) => {
									setAttributes( {
										maxWidth: Number( newMaxWidth ),
									} );
								} }
								min={ 0 }
								step={ 1 }
							/>
						</PanelRow>
					</PanelBody>
				</InspectorControls>
			</>
		);
	};
}, 'withMaxWidthInSettings' );

addFilter(
	'editor.BlockEdit',
	'core-modifications/max-width-settings',
	WithMaxWidthInSettings
);

function addMaxWidthInSaveProps(
	props: BlockSavePropsWithStyle,
	blockType: BlockInstance,
	attributes: Readonly< Record< string, any > >
) {
	if ( ! enableMaxWidthForBlocks.includes( blockType.name ) ) {
		return props;
	}

	const { maxWidth } = attributes;
	if ( maxWidth && 0 < Number( maxWidth ) ) {
		props = {
			...props,
			className: `${ props?.className || '' } has-max-width`.trim(),
			style: {
				'--max-width': `${ maxWidth }px`,
				...props?.style,
			},
		};
	}

	return props;
}

addFilter(
	'blocks.getSaveContent.extraProps',
	'core-modifications/add-max-width-in-save-props',
	addMaxWidthInSaveProps,
	0
);
