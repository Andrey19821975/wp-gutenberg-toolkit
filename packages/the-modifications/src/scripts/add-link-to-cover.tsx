/**
 * Adds a "Link" setting to the core/cover block. The link is rendered
 * inside the block as accessible (but visually hidden) text — never as a
 * wrapper around the inner content (see includes/modules/add-link-to-cover.php
 * for the server-side render, and src/scripts/modules/add-link-to-cover.ts
 * for the script that makes the whole cover clickable on the frontend).
 */

import React, { useEffect, useMemo, useState } from 'react';
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import {
	InspectorControls,
	BlockControls,
	// @ts-ignore -- LinkControl is exported but not fully typed in this version.
	LinkControl,
} from '@wordpress/block-editor';
import {
	PanelBody,
	PanelRow,
	TextControl,
	ToolbarButton,
	ToolbarGroup,
	Popover,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import { link as linkIcon, linkOff } from '@wordpress/icons';
import type { BlockConfiguration } from '@wordpress/blocks';

type CoverLinkValue = {
	url?: string;
	opensInNewTab?: boolean;
};

interface CoverLinkAttributes {
	linkUrl?: string;
	linkText?: string;
	linkTarget?: string;
	linkRel?: string;
}

function addCoverLinkAttributes(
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
			linkUrl: {
				type: 'string',
			},
			linkText: {
				type: 'string',
			},
			linkTarget: {
				type: 'string',
			},
			linkRel: {
				type: 'string',
			},
		},
	};
}

addFilter(
	'blocks.registerBlockType',
	'the-modifications/add-cover-link-attributes',
	addCoverLinkAttributes
);

/**
 * Finds the block's own DOM node by its `data-block` attribute so the
 * LinkControl Popover can anchor to it directly, instead of rendering
 * anchor-less (which inserts a fallback `<span>` right where the Popover
 * is declared in the tree — breaking flex/grid layouts around the cover).
 *
 * The block editor canvas normally renders inside `<iframe
 * name="editor-canvas">`, so the block's DOM node lives in the iframe's
 * `contentDocument`, not in the top-level `document` — look there first
 * and fall back to `document` for non-iframed canvases (e.g. mobile/legacy).
 */
function useCoverBlockElement( clientId: string ): HTMLElement | null {
	const [ element, setElement ] = useState< HTMLElement | null >( null );

	useEffect( () => {
		const editorCanvasIframe = document.querySelector< HTMLIFrameElement >(
			'iframe[name="editor-canvas"]'
		);
		const canvasDocument =
			editorCanvasIframe?.contentDocument || document;

		setElement(
			canvasDocument.querySelector< HTMLElement >(
				`[data-block="${ clientId }"]`
			)
		);
	}, [ clientId ] );

	return element;
}

const withCoverLinkControl = createHigherOrderComponent( ( BlockEdit ) => {
	return ( props: any ) => {
		const { name, clientId, isSelected, attributes, setAttributes } =
			props;

		if ( 'core/cover' !== name ) {
			return <BlockEdit { ...props } />;
		}

		const { linkUrl, linkText, linkTarget, linkRel }: CoverLinkAttributes =
			attributes;

		const [ isEditingLink, setIsEditingLink ] = useState( false );
		const popoverAnchor = useCoverBlockElement( clientId );

		const isLinkSet = !! linkUrl;

		const linkValue = useMemo< CoverLinkValue >(
			() => ( {
				url: linkUrl,
				opensInNewTab: '_blank' === linkTarget,
			} ),
			[ linkUrl, linkTarget ]
		);

		const updateLink = ( {
			url: newUrl,
			opensInNewTab,
		}: CoverLinkValue ) => {
			let newRel = linkRel || '';
			if ( opensInNewTab ) {
				newRel = newRel.includes( 'noopener' )
					? newRel
					: `${ newRel } noopener`.trim();
			} else {
				newRel = newRel.replace( /\bnoopener\b\s*/, '' ).trim();
			}

			setAttributes( {
				linkUrl: newUrl,
				linkTarget: opensInNewTab ? '_blank' : undefined,
				linkRel: newRel || undefined,
			} );
		};

		const removeLink = () => {
			setAttributes( {
				linkUrl: undefined,
				linkText: undefined,
				linkTarget: undefined,
				linkRel: undefined,
			} );
			setIsEditingLink( false );
		};

		return (
			<>
				<BlockEdit { ...props } />
				<BlockControls group="block">
					<ToolbarGroup>
						<ToolbarButton
							icon={ isLinkSet ? linkOff : linkIcon }
							title={
								isLinkSet
									? __( 'Unlink', 'the-modifications' )
									: __( 'Link', 'the-modifications' )
							}
							onClick={ () =>
								isLinkSet
									? removeLink()
									: setIsEditingLink( true )
							}
							isActive={ isLinkSet }
						/>
					</ToolbarGroup>
				</BlockControls>
				{ isSelected && ( isEditingLink || isLinkSet ) && (
					<Popover
						placement="bottom"
						anchor={ popoverAnchor }
						onClose={ () => setIsEditingLink( false ) }
						focusOnMount={ isEditingLink ? 'firstElement' : false }
						__unstableSlotName="__unstable-block-tools-after"
						shift
					>
						<LinkControl
							value={ linkValue }
							// @ts-ignore
							onChange={ updateLink }
							onRemove={ removeLink }
							forceIsEditingLink={ isEditingLink }
						/>
					</Popover>
				) }
				<InspectorControls group="advanced">
					<PanelBody
						title={ __( 'Link', 'the-modifications' ) }
						initialOpen={ false }
					>
						{ isLinkSet ? (
							<TextControl
								label={ __( 'Link text', 'the-modifications' ) }
								help={ __(
									'Accessible label for the link. Leave empty to use an automatic label (e.g. "Watch video", "Read more").',
									'the-modifications'
								) }
								value={ linkText || '' }
								onChange={ ( value: string ) =>
									setAttributes( {
										linkText: value || undefined,
									} )
								}
							/>
						) : (
							<PanelRow>
								{ __(
									'Use the Link toolbar button to make this cover clickable.',
									'the-modifications'
								) }
							</PanelRow>
						) }
					</PanelBody>
				</InspectorControls>
			</>
		);
	};
}, 'withCoverLinkControl' );

addFilter(
	'editor.BlockEdit',
	'the-modifications/add-cover-link-control',
	withCoverLinkControl
);
