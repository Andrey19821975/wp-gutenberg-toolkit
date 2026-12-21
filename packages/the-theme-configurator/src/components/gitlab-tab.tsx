/**
 * WordPress dependencies
 */
import { Button, TextControl, Notice } from '@wordpress/components';
import { useCallback, useState } from '@wordpress/element';
import apiFetch from '@wordpress/api-fetch';

declare const theThemeConfiguratorGitLab: {
	url: string;
	token: string;
	project: string;
	branch: string;
};

type Status = { type: 'success' | 'error'; message: string } | null;

export const GitLabTab = () => {
	const initial = typeof theThemeConfiguratorGitLab !== 'undefined'
		? theThemeConfiguratorGitLab
		: { url: '', token: '', project: '', branch: 'main' };

	const [ url, setUrl ]         = useState( initial.url );
	const [ token, setToken ]     = useState( initial.token );
	const [ project, setProject ] = useState( initial.project );
	const [ branch, setBranch ]   = useState( initial.branch || 'main' );
	const [ saving, setSaving ]   = useState( false );
	const [ testing, setTesting ] = useState( false );
	const [ status, setStatus ]   = useState< Status >( null );

	const save = useCallback( () => {
		setSaving( true );
		setStatus( null );

		apiFetch( {
			path: '/the-theme-configurator/v1/gitlab-settings',
			method: 'POST',
			data: { url, token, project, branch },
		} )
			.then( () => {
				setStatus( { type: 'success', message: 'Settings saved.' } );
			} )
			.catch( ( err: { message?: string } ) => {
				setStatus( { type: 'error', message: err?.message ?? 'Failed to save settings.' } );
			} )
			.finally( () => setSaving( false ) );
	}, [ url, token, project, branch ] );

	const test = useCallback( () => {
		// Save first so we test with the current form values.
		setTesting( true );
		setStatus( null );

		apiFetch( {
			path: '/the-theme-configurator/v1/gitlab-settings',
			method: 'POST',
			data: { url, token, project, branch },
		} )
			.then( () =>
				apiFetch( {
					path: '/the-theme-configurator/v1/gitlab-test',
					method: 'POST',
				} )
			)
			.then( () => {
				setStatus( { type: 'success', message: '✓ Connection successful. GitLab is reachable and the branch exists.' } );
			} )
			.catch( ( err: { message?: string } ) => {
				setStatus( { type: 'error', message: err?.message ?? 'Connection failed.' } );
			} )
			.finally( () => setTesting( false ) );
	}, [ url, token, project, branch ] );

	return (
		<div style={ { maxWidth: 560, paddingTop: 16 } }>
			<p style={ { marginTop: 0, color: '#666' } }>
				When configured, every time you save theme settings the changed files
				(<code>theme.json</code>, section &amp; button style JSONs) will be
				automatically committed to the specified GitLab branch.
			</p>

			{ status && (
				<Notice
					status={ status.type }
					isDismissible
					onDismiss={ () => setStatus( null ) }
				>
					{ status.message }
				</Notice>
			) }

			<TextControl
				label="GitLab instance URL"
				help='e.g. https://gitlab.example.com (no trailing slash)'
				value={ url }
				onChange={ setUrl }
				placeholder="https://gitlab.example.com"
			/>

			<TextControl
				label="Personal Access Token"
				help='Needs at least the "write_repository" scope.'
				value={ token }
				onChange={ setToken }
				type="password"
				placeholder={ initial.token === '**saved**' ? '(token saved — enter a new one to replace)' : '' }
			/>

			<TextControl
				label="Project ID or path"
				help='Numeric ID (e.g. 42) or namespace/repository (e.g. myteam/my-theme)'
				value={ project }
				onChange={ setProject }
				placeholder="42 or myteam/my-theme"
			/>

			<TextControl
				label="Branch"
				value={ branch }
				onChange={ setBranch }
				placeholder="main"
			/>

			<div style={ { display: 'flex', gap: 8, marginTop: 16 } }>
				<Button
					variant="primary"
					onClick={ save }
					isBusy={ saving }
					disabled={ saving || testing }
				>
					Save settings
				</Button>
				<Button
					variant="secondary"
					onClick={ test }
					isBusy={ testing }
					disabled={ saving || testing || ( ! url || ! project ) }
				>
					Test connection
				</Button>
			</div>
		</div>
	);
};
