import React from 'react';
import { addFilter } from '@wordpress/hooks';
import { createHigherOrderComponent } from '@wordpress/compose';
import { InspectorControls } from '@wordpress/block-editor';
import { FormTokenField, PanelBody } from '@wordpress/components';
import { useSelect } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import type { TokenItem } from '@wordpress/components/src/form-token-field/types';
import type { Post } from '@wordpress/core-data';

const addCustomQueryControl = createHigherOrderComponent( ( BlockEdit ) => {
	return ( props ) => {
		const { name, attributes, setAttributes } = props;

		if ( name !== 'core/query' ) {
			return <BlockEdit { ...props } />;
		}

		const { query } = attributes;

		const posts: Post< 'view' >[] = useSelect(
			( select ) => {
				// @ts-ignore
				return select( 'core' ).getEntityRecords(
					'postType',
					query.postType,
					{
						per_page: -1,
					}
				);
			},
			[ query ]
		);

		const onChangePosts = ( postTitles: ( string | TokenItem )[] ) => {
			query.theModificationsSelectedPostIds = postTitles
				.map( ( postTitle ) => {
					const fount = posts.find(
						( post ) => post.title.rendered === postTitle
					);

					return fount ? fount.id : null;
				} )
				.filter( ( value ) => value !== null );

			setAttributes( { query: { ...query } } );
		};

		return (
			<>
				<BlockEdit { ...props } />
				<InspectorControls>
					<PanelBody
						title={ __( 'Post selection', 'custom-query-loop' ) }
						initialOpen={ true }
					>
						<FormTokenField
							__experimentalAutoSelectFirstMatch
							__experimentalExpandOnFocus
							label="Select posts"
							onChange={ onChangePosts }
							suggestions={
								posts
									? posts.map(
											( post ) => post.title.rendered
									  )
									: []
							}
							value={
								query.theModificationsSelectedPostIds
									? query.theModificationsSelectedPostIds
											.map( ( postId: number ) => {
												const fount = posts
													? posts.find(
															( post ) =>
																post.id ===
																postId
													  )
													: false;

												return fount
													? fount.title.rendered
													: null;
											} )
											.filter(
												( value: string | null ) =>
													value !== null
											)
									: []
							}
						/>
					</PanelBody>
				</InspectorControls>
			</>
		);
	};
}, 'withCustomQueryControl' );

addFilter(
	'editor.BlockEdit',
	'custom/add-query-control',
	addCustomQueryControl
);
