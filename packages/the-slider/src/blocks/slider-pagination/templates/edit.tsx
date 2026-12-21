import { useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import type { JSX } from 'react';
import React from 'react';

const PLACEHOLDER_COUNT = 3;

export function Edit(): JSX.Element {
	const blockProps = useBlockProps();

	return (
		<div { ...blockProps }>
			{ Array.from( { length: PLACEHOLDER_COUNT } ).map( ( _, index ) => (
				<button
					key={ index }
					type="button"
					className={
						'the-slider-dot' +
						( index === 0 ? ' the-slider-dot--active' : '' )
					}
				>
					<span className="the-slider-dot__text screen-reader-text">
						{ __( 'Go to slide', 'the-slider' ) + ' ' + ( index + 1 ) }
					</span>
				</button>
			) ) }
		</div>
	);
}
