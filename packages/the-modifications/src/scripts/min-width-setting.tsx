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

interface BlockSavePropsWithStyle extends BlockSaveProps< any > {
	style: Record< string, string >;
}

const enableMinWidthForBlocks = [
	'core/group',
	'core/column',
	'core/columns',
	'core/paragraph',
	'core/header',
	'core/list',
];

function addMinWidthInAttributes( settings: BlockConfiguration, name: string ) {
	if ( ! enableMinWidthForBlocks.includes( name ) ) {
		return settings;
	}

	return {
		...settings,
		attributes: {
			...settings.attributes,
			minWidth: {
				type: 'number',
			},
		},
	};
}

addFilter(
	'blocks.registerBlockType',
	'core-modifications/min-width-in-attributes',
	addMinWidthInAttributes
);

const withMinWidthProps = createHigherOrderComponent( ( BlockListBlock ) => {
	return ( props ) => {
		const {
			attributes: { minWidth },
			wrapperProps,
		} = props;

		if (
			! enableMinWidthForBlocks.includes( props.name ) ||
			minWidth === undefined ||
			minWidth === 0
		) {
			return <BlockListBlock { ...props } />;
		}

		const newProps = {
			...props,
			wrapperProps: {
				...wrapperProps,
				className: `${
					wrapperProps?.className || ''
				} has-min-width`.trim(),
				style: {
					'--min-width': `${ minWidth }px`,
					...wrapperProps?.style,
				},
			},
		};

		return <BlockListBlock { ...newProps } />;
	};
}, 'withMinWidthProps' );

addFilter(
	'editor.BlockListBlock',
	'core-modifications/min-width-props',
	withMinWidthProps
);

const WithMinWidthInSettings = createHigherOrderComponent( ( BlockEdit ) => {
	return ( props ) => {
		if ( ! enableMinWidthForBlocks.includes( props.name ) ) {
			return <BlockEdit { ...props } />;
		}

		const { attributes, setAttributes } = props;
		const minWidth = attributes.minWidth
			? attributes.minWidth.toString()
			: '';

		return (
			<>
				<BlockEdit { ...props } />
				<InspectorControls group="styles">
					<PanelBody initialOpen={ true }>
						<PanelRow>
							<TextControl
								label={ __( 'Min Width (px)' ) }
								type={ 'number' }
								value={ minWidth }
								autoComplete={ 'off' }
								autoCapitalize={ 'none' }
								onChange={ ( newMinWidth ) => {
									setAttributes( {
										minWidth: Number( newMinWidth ),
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
}, 'withMinWidthInSettings' );

addFilter(
	'editor.BlockEdit',
	'core-modifications/min-width-settings',
	WithMinWidthInSettings
);

function addMinWidthInSaveProps(
	props: BlockSavePropsWithStyle,
	blockType: BlockInstance,
	attributes: Readonly< Record< string, any > >
) {
	if ( ! enableMinWidthForBlocks.includes( blockType.name ) ) {
		return props;
	}

	const { minWidth } = attributes;
	if ( minWidth && 0 < Number( minWidth ) ) {
		props = {
			...props,
			className: `${ props?.className || '' } has-min-width`.trim(),
			style: {
				'--min-width': `${ minWidth }px`,
				...props?.style,
			},
		};
	}

	return props;
}

addFilter(
	'blocks.getSaveContent.extraProps',
	'core-modifications/add-min-width-in-save-props',
	addMinWidthInSaveProps,
	0
);
