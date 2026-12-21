import { InnerBlocks } from '@wordpress/block-editor';
import type { JSX } from 'react';
import React from 'react';

// The Wrapper is a dynamic block (see block.json "render" + render.php).
// save() only needs to persist the serialized Slide blocks — no wrapper
// markup here, since render.php builds the whole viewport/track/style
// structure itself (via get_block_wrapper_attributes()) using block
// context (breakpoints, active) that isn't available in a static save().
export function save(): JSX.Element {
	return <InnerBlocks.Content />;
}
