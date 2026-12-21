import { useInnerBlocksProps, useBlockProps } from '@wordpress/block-editor';
import type { JSX } from 'react';
import React from 'react';
import type { SlideAttributes } from './edit';

export interface SlideSaveProps {
	readonly attributes: SlideAttributes;
}

export function save( { attributes }: SlideSaveProps ): JSX.Element {
	const { tagName: Tag = 'div', slideWidth } = attributes;

	const style: Record< string, string > = {};
	if ( slideWidth && slideWidth !== 'inherit' ) {
		// @ts-ignore
		style[ '--the-slider-slide-width' ] = slideWidth;
	}

	const blockProps = useBlockProps.save( { style } );
	const innerBlocksProps = useInnerBlocksProps.save( blockProps );

	// @ts-ignore
	return <Tag { ...innerBlocksProps } />;
}
