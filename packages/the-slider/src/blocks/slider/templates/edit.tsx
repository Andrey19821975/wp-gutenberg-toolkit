import {
	InnerBlocks,
	useBlockProps,
	useInnerBlocksProps,
	store as blockEditorStore,
} from '@wordpress/block-editor';
import { useSelect } from '@wordpress/data';
import type { JSX } from 'react';
import React from 'react';
import { Settings } from '../components/settings';
import type { SliderAttributes } from '../utils';

export interface SliderBlockAttributes extends SliderAttributes {
	readonly tagName: string;
}

export interface SliderBlockProps {
	readonly attributes: SliderBlockAttributes;
	readonly setAttributes: ( attrs: Partial< SliderBlockAttributes > ) => void;
	readonly clientId: string;
}

export function Edit( {
	attributes,
	setAttributes,
	clientId,
}: SliderBlockProps ): JSX.Element {
	const { tagName: TagName = 'div' } = attributes;

	const hasInnerBlocks = useSelect(
		( select ) => {
			// @ts-ignore
			const block = select( blockEditorStore ).getBlock( clientId );
			return !! ( block && block.innerBlocks.length );
		},
		[ clientId ]
	);

	const blockProps = useBlockProps();
	const innerBlocksProps = useInnerBlocksProps( blockProps, {
		renderAppender: hasInnerBlocks
			? undefined
			: InnerBlocks.ButtonBlockAppender,
		template: [ [ 'the-slider/slider-wrapper', {}, [
			[ 'the-slider/slider-slide' ],
			[ 'the-slider/slider-slide' ],
			[ 'the-slider/slider-slide' ],
		] ] ],
	} );

	return (
		<>
			<Settings attributes={ attributes } setAttributes={ setAttributes } />
			{ /* @ts-ignore */ }
			<TagName { ...innerBlocksProps } />
		</>
	);
}
