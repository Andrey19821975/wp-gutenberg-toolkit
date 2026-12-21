/**
 * External dependencies
 */
import React from 'react';

/**
 * WordPress dependencies
 */
import { useState, useEffect } from '@wordpress/element';
import {
	Button,
	Card,
	CardBody,
	CardHeader,
	Flex,
	FlexItem,
	Spinner,
	Notice,
	CheckboxControl,
	// eslint-disable-next-line @wordpress/no-unsafe-wp-apis
	__experimentalHStack as HStack,
	// eslint-disable-next-line @wordpress/no-unsafe-wp-apis
	__experimentalVStack as VStack,
	// eslint-disable-next-line @wordpress/no-unsafe-wp-apis
	__experimentalDivider as Divider, // @todo Deprecated Divider https://github.com/WordPress/gutenberg/pull/83040
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';
import apiFetch from '@wordpress/api-fetch';
import { useDispatch } from '@wordpress/data';
import { store as noticesStore } from '@wordpress/notices';

/**
 * Internal dependencies
 */
import { updatedCriticalCss } from '../scripts/critical-css';

interface Post {
	id: number;
	title: string;
	type: string;
	permalink: string;
}

type Posts = Record< number, Post >;

interface Result {
	postId: number;
	success: boolean;
	message?: string;
	error?: string;
}

function CriticalCssUpdate() {
	const maxConcurrent = 5;

	const [ posts, setPosts ] = useState< Posts >( {} );
	const [ isLoading, setIsLoading ] = useState( false );
	const [ isProcessing, setIsProcessing ] = useState( false );
	const [ currentIndex, setCurrentIndex ] = useState( 0 );
	const [ results, setResults ] = useState< Result[] >( [] );
	const [ error, setError ] = useState< string >( '' );
	const [ selectedPosts, setSelectedPosts ] = useState< number[] >( [] );
	const [ isExpanded, setIsExpanded ] = useState( false );

	const { createSuccessNotice, createErrorNotice } =
		useDispatch( noticesStore );

	useEffect( () => {
		const loadPosts = async () => {
			setIsLoading( true );
			setError( '' );

			try {
				const response = await apiFetch< {
					success: boolean;
					data: Posts;
					total: number;
				} >( {
					path: '/the-modifications/v1/public-posts',
				} );

				if ( response.success ) {
					setPosts( response.data );
					setSelectedPosts(
						Object.values( response.data ).map(
							( post ) => post.id
						)
					);
				}
			} catch ( err ) {
				setError( __( 'Failed to load posts', 'the-modifications' ) );
			} finally {
				setIsLoading( false );
			}
		};

		loadPosts();
	}, [] );

	const handleUpdate = async () => {
		if ( selectedPosts.length === 0 ) {
			createErrorNotice(
				__(
					'Please select at least one post or page',
					'the-modifications'
				)
			);
			return;
		}

		setIsProcessing( true );
		setCurrentIndex( 0 );
		setResults( [] );
		setError( '' );

		let processing = 0;
		let done = 0;

		try {
			const allResults: Result[] = [];

			const processNextNext = async (): Promise< void > => {
				if ( processing >= selectedPosts.length ) {
					return;
				}

				const postId = selectedPosts[ processing ];
				const permalink = posts[ postId ].permalink;

				processing++;

				await updatedCriticalCss( postId, permalink )
					.then( () => {
						allResults.push( {
							postId,
							success: true,
						} );
					} )
					.catch( ( err ) => {
						allResults.push( {
							postId,
							success: false,
							error: err.message || err,
						} );
					} );

				setCurrentIndex( ++done );

				await processNextNext();
			};

			const promises = [];
			for (
				let j = 0;
				j < Math.min( maxConcurrent, selectedPosts.length );
				j++
			) {
				promises.push( processNextNext() );
			}

			await Promise.all( promises );

			setResults( allResults );

			const successCount = allResults.filter( ( r ) => r.success ).length;
			const errorCount = allResults.filter( ( r ) => ! r.success ).length;

			if ( errorCount === 0 ) {
				createSuccessNotice(
					__(
						'Successfully processed all posts',
						'the-modifications'
					)
				);
			} else if ( successCount > 0 ) {
				createSuccessNotice(
					__(
						'Processed {success} posts successfully, {errors} posts failed',
						'the-modifications'
					)
						.replace( '{success}', successCount.toString() )
						.replace( '{errors}', errorCount.toString() )
				);
			} else {
				createErrorNotice(
					__( 'All posts failed to process', 'the-modifications' )
				);
			}
		} catch ( err ) {
			setError( __( 'Failed to process update', 'the-modifications' ) );

			createErrorNotice(
				__( 'Failed to process update', 'the-modifications' )
			);
		} finally {
			setIsProcessing( false );
		}
	};

	const togglePostSelection = ( postId: number ) => {
		setSelectedPosts( ( prev ) =>
			prev.includes( postId )
				? prev.filter( ( id ) => id !== postId )
				: [ ...prev, postId ]
		);
	};

	const toggleAllPosts = () => {
		const all = Object.values( posts );
		if ( selectedPosts.length === all.length ) {
			setSelectedPosts( [] );
		} else {
			setSelectedPosts( all.map( ( post ) => post.id ) );
		}
	};

	const stats = {
		total: Object.values( posts ).length,
		selected: selectedPosts.length,
	};

	if ( isLoading ) {
		return (
			<Card>
				<CardBody>
					<Flex justify="center" align="center" gap="16px">
						<Spinner />
						<FlexItem>
							{ __( 'Loading posts…', 'the-modifications' ) }
						</FlexItem>
					</Flex>
				</CardBody>
			</Card>
		);
	}

	if ( error && Object.values( posts ).length === 0 ) {
		return (
			<Card>
				<CardBody>
					<Notice status="error" isDismissible={ false }>
						{ error }
					</Notice>
				</CardBody>
			</Card>
		);
	}

	return (
		<Card>
			<CardHeader>
				<Flex justify="space-between" align="center">
					<h3>
						{ __( 'Critical CSS Update', 'the-modifications' ) }
					</h3>
					<Button
						variant="tertiary"
						onClick={ () => setIsExpanded( ! isExpanded ) }
					>
						{ isExpanded
							? __( 'Collapse', 'the-modifications' )
							: __( 'Expand', 'the-modifications' ) }
					</Button>
				</Flex>
			</CardHeader>
			<CardBody>
				<VStack spacing="16px">
					{ error && (
						<Notice status="error" isDismissible={ false }>
							{ error }
						</Notice>
					) }

					<HStack justify="space-between" alignment="center">
						<FlexItem>
							<strong>
								{ __(
									'Found {total} items',
									'the-modifications'
								).replace( '{total}', stats.total.toString() ) }
							</strong>
						</FlexItem>
						<FlexItem>
							<strong>
								{ __(
									'{selected} selected',
									'the-modifications'
								).replace(
									'{selected}',
									stats.selected.toString()
								) }
							</strong>
						</FlexItem>
					</HStack>

					<HStack justify="space-between" alignment="center">
						<Button
							variant="tertiary"
							onClick={ toggleAllPosts }
							disabled={ isProcessing }
						>
							{ selectedPosts.length ===
							Object.values( posts ).length
								? __( 'Deselect All', 'the-modifications' )
								: __( 'Select All', 'the-modifications' ) }
						</Button>
						<Button
							variant="primary"
							onClick={ handleUpdate }
							disabled={
								isProcessing || selectedPosts.length === 0
							}
							isBusy={ isProcessing }
						>
							{ isProcessing
								? __( 'Processing…', 'the-modifications' )
								: __(
										'Update Critical CSS',
										'the-modifications'
								  ) }
						</Button>
					</HStack>

					{ isProcessing && (
						<VStack spacing="8px">
							<p
								style={ {
									textAlign: 'center',
									fontSize: '12px',
									color: '#666',
								} }
							>
								{ __(
									'Processing {current} of {total}…',
									'the-modifications'
								)
									.replace(
										'{current}',
										currentIndex.toString()
									)
									.replace(
										'{total}',
										Object.values( posts ).length.toString()
									) }
							</p>
						</VStack>
					) }
					{ Object.values( posts ).length > 0 && isExpanded && (
						<div
							style={ {
								maxHeight: '300px',
								overflowY: 'auto',
								border: '1px solid #ddd',
								borderRadius: '4px',
								padding: '8px',
								background: '#f9f9f9',
							} }
						>
							<VStack spacing="4px">
								{ Object.values( posts ).map( ( post ) => (
									<CheckboxControl
										key={ post.id }
										label={ `${ post.title } (${ post.type })` }
										checked={ selectedPosts.includes(
											post.id
										) }
										onChange={ () =>
											togglePostSelection( post.id )
										}
										disabled={ isProcessing }
									/>
								) ) }
							</VStack>
						</div>
					) }

					{ results.length > 0 && (
						<VStack spacing="12px">
							<Divider />
							<h4>{ __( 'Results', 'the-modifications' ) }</h4>
							<div
								style={ {
									maxHeight: '200px',
									overflowY: 'auto',
									border: '1px solid #ddd',
									borderRadius: '4px',
									padding: '8px',
									background: '#f9f9f9',
								} }
							>
								<VStack spacing="4px">
									{ results.map( ( result ) => {
										const post = posts[ result.postId ];
										return (
											<div
												key={ result.postId }
												style={ {
													padding: '4px 0',
													fontSize: '12px',
													borderBottom:
														'1px solid #eee',
												} }
											>
												<span
													style={ {
														color: result.success
															? '#00a32a'
															: '#d63638',
														marginRight: '8px',
														fontWeight: 'bold',
													} }
												>
													{ result.success
														? '✓'
														: '✗' }
												</span>
												{ post?.title ||
													`Post #${ result.postId }` }
												{ ! result.success &&
													result.error && (
														<span
															style={ {
																color: '#d63638',
																marginLeft:
																	'8px',
																fontStyle:
																	'italic',
															} }
														>
															({ result.error })
														</span>
													) }
											</div>
										);
									} ) }
								</VStack>
							</div>
						</VStack>
					) }
				</VStack>
			</CardBody>
		</Card>
	);
}

export { CriticalCssUpdate };
