/**
 * WordPress dependencies
 */
import { registerPlugin } from '@wordpress/plugins';
import {
	PluginDocumentSettingPanel,
	store as editorStore,
} from '@wordpress/editor';
import { useEntityProp } from '@wordpress/core-data';
import {
	ToggleControl,
	RadioControl,
	TextControl,
} from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';

/**
 * Styles
 */
// @ts-ignore
import './styles/add-not-a-page.scss';
import React from 'react';

type NotAPageMeta = {
	_tm_nap_enabled?: boolean;
	_tm_nap_type?: 'first_child' | 'url' | '';
	_tm_nap_url?: string;
};

function NotAPagePanel() {
	const [ meta, setMeta ] = useEntityProp(
		'postType',
		'page',
		'meta'
	);

	const enabled = !! meta._tm_nap_enabled;
	const type = meta._tm_nap_type || '';
	const url = meta._tm_nap_url || '';

	const updateMeta = ( change: Partial< NotAPageMeta > ) => {
		setMeta( { ...meta, ...change } );
	};

	return (
		<PluginDocumentSettingPanel
			name="tm-not-a-page"
			title={ __( 'Not a Page', 'the-modifications' ) }
			className="tm-not-a-page-panel"
		>
			<div className="tm-not-a-page-panel__row">
				<ToggleControl
					label={ __(
						'This is "Not a Page"',
						'the-modifications'
					) }
					checked={ enabled }
					onChange={ ( value ) =>
						updateMeta( { _tm_nap_enabled: value } )
					}
				/>
			</div>
			{ enabled && (
				<>
					<div className="tm-not-a-page-panel__row">
						<RadioControl
							label={ __(
								'Redirect type:',
								'the-modifications'
							) }
							selected={ type }
							options={ [
								{
									label: __(
										'First Child',
										'the-modifications'
									),
									value: 'first_child',
								},
								{
									label: __( 'URL', 'the-modifications' ),
									value: 'url',
								},
							] }
							onChange={ ( value ) =>
								updateMeta( {
									_tm_nap_type: value as
										| 'first_child'
										| 'url',
								} )
							}
						/>
					</div>
					{ type === 'url' && (
						<div className="tm-not-a-page-panel__row">
							<TextControl
								label={ __( 'URL', 'the-modifications' ) }
								hideLabelFromVision
								placeholder={ __(
									'https://example.com',
									'the-modifications'
								) }
								value={ url }
								onChange={ ( value ) =>
									updateMeta( { _tm_nap_url: value } )
								}
							/>
						</div>
					) }
				</>
			) }
		</PluginDocumentSettingPanel>
	);
}

function NotAPagePlugin() {
	const postType = useSelect(
		// @ts-ignore
		( select ) => select( editorStore ).getCurrentPostType(),
		[]
	);

	if ( postType !== 'page' ) {
		return null;
	}

	return <NotAPagePanel />;
}

registerPlugin( 'the-modifications-not-a-page', {
	render: NotAPagePlugin,
} );
