// noinspection JSIgnoredPromiseFromCall

import { useEffect, useState, useCallback } from '@wordpress/element';
import { useDispatch } from '@wordpress/data';
import { __ } from '@wordpress/i18n';
import { store as noticesStore } from '@wordpress/notices';
import apiFetch from '@wordpress/api-fetch';
import { Modules, Settings } from './types';

function useSettings() {
	const [ modules, setModules ] = useState< Modules >( {} );
	const [ isSaving, setIsSaving ] = useState< boolean >( false );
	const [ isGetting, setIsGetting ] = useState< boolean >( true );
	const { createSuccessNotice, createErrorNotice } =
		useDispatch( noticesStore );
	const { removeAllNotices } = useDispatch( noticesStore );

	useEffect( () => {
		setIsGetting( true );
		apiFetch< Settings >( { path: '/wp/v2/settings' } )
			.then( ( settings ) => {
				setModules( settings.the_modifications.modules || {} );
				setIsGetting( false );
			} )
			.catch( ( error ) => {
				/* eslint-disable-next-line no-console */
				console.error(
					'Error getting The Modifications settings:',
					error
				);
				createErrorNotice( error.message );
			} );
	}, [ createErrorNotice ] );

	const saveSettings = useCallback( () => {
		setIsSaving( true );
		removeAllNotices();
		apiFetch( {
			path: '/wp/v2/settings',
			method: 'POST',
			data: {
				the_modifications: {
					modules,
				},
			},
		} )
			.then( () => {
				setTimeout(
					() =>
						createSuccessNotice(
							__( 'Settings saved.', 'the-modifications' )
						),
					200
				);
			} )
			.catch( ( error ) => {
				/* eslint-disable-next-line no-console */
				console.error(
					'Error saving The Modifications settings:',
					error
				);
				createErrorNotice( error.message );
			} )
			.finally( () => {
				window.scrollTo( {
					top: 0,
					left: 0,
					behavior: 'smooth',
				} );
				setIsSaving( false );
			} );
	}, [ createErrorNotice, createSuccessNotice, modules, removeAllNotices ] );

	return {
		modules,
		setModules,
		saveSettings,
		isInitialization: isGetting,
		isSaving,
	};
}

export { useSettings };
