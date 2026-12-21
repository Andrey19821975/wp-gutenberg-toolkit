import { useInnerBlocksProps, useBlockProps } from '@wordpress/block-editor';
import type { JSX } from 'react';
import React from 'react';
import type { SliderBlockAttributes } from './edit';
import { getEmblaOptions, getPluginsConfig } from '../utils';

export interface SliderSaveProps {
	readonly attributes: SliderBlockAttributes;
}

export function save( { attributes }: SliderSaveProps ): JSX.Element {
	const { tagName: Tag = 'div' } = attributes;

	const options = getEmblaOptions( attributes );
	const plugins = getPluginsConfig( attributes );

	const blockProps = useBlockProps.save( {
		'data-slider-options': JSON.stringify( options ),
		'data-slider-plugins': JSON.stringify( plugins ),
	} );
	const innerBlocksProps = useInnerBlocksProps.save( blockProps );

	// @ts-ignore
	return <Tag { ...innerBlocksProps } />;
}
