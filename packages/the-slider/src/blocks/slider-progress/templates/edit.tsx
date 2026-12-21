import { useBlockEditContext, useBlockProps } from '@wordpress/block-editor';
import { __ } from '@wordpress/i18n';
import type { JSX } from 'react';
import React from 'react';

const PLACEHOLDER_COUNT = 3;

export function Edit(): JSX.Element {
	// `useBlockProps()` alone never receives the `is-layout-flex` /
	// `is-content-justification-*` / `is-nowrap` classes (or the generated
	// gap CSS) that the core `layout` block support produces, because core
	// only ever attaches them via `useInnerBlocksProps()`. This block has no
	// InnerBlocks, so we must pull `__unstableLayoutClassNames` from the
	// block-edit context ourselves and merge it in, or Justification /
	// Orientation / blockGap controls would render but do nothing.
	// eslint-disable-next-line camelcase
	const { __unstableLayoutClassNames: layoutClassNames } =
		useBlockEditContext();
	const blockProps = useBlockProps( { className: layoutClassNames } );

	return (
		<div { ...blockProps }>
			{ Array.from( { length: PLACEHOLDER_COUNT } ).map( ( _, index ) => (
				<span
					key={ index }
					className={
						'the-slider-dot' +
						( index === 0 ? ' the-slider-dot--active' : '' )
					}
				>
					<span className="the-slider-dot__text screen-reader-text">
						{ __( 'Go to slide', 'the-slider' ) + ' ' + ( index + 1 ) }
					</span>
				</span>
			) ) }
		</div>
	);
}
