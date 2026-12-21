import { InnerBlocks } from '@wordpress/block-editor';
import type { JSX } from 'react';
import React from 'react';

// Dynamic block (see block.json "render" + render.php) — save() only
// persists the serialized Prev/Next blocks. render.php builds the wrapper
// element itself (via get_block_wrapper_attributes()) so it can scope the
// outside-offset custom property and the hide-below/hide-above visibility
// CSS to a unique id per instance.
export function save(): JSX.Element {
	return <InnerBlocks.Content />;
}
