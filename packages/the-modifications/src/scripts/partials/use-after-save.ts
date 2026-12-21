/**
 * WordPress dependencies
 */
import { useEffect, useRef, useState } from '@wordpress/element';
import { useSelect } from '@wordpress/data';
import { store as editorStore } from '@wordpress/editor';

const useAfterSave = () => {
	const [ isPostSaved, setIsPostSaved ] = useState( false );
	const isPostSavingInProgress = useRef( false );
	const { isSavingPost, isAutosavingPost } = useSelect( ( select ) => {
		return {
			// @ts-ignore
			isSavingPost: select( editorStore ).isSavingPost(),
			// @ts-ignore,
			isAutosavingPost: select( editorStore ).isAutosavingPost(),
		};
	}, [] );

	useEffect( () => {
		const isSaving = isSavingPost && ! isAutosavingPost;

		if ( isSaving && ! isPostSavingInProgress.current ) {
			setIsPostSaved( false );
			isPostSavingInProgress.current = true;
		}

		if ( ! isSaving && isPostSavingInProgress.current ) {
			setIsPostSaved( true );
			isPostSavingInProgress.current = false;
		}
	}, [ isSavingPost, isAutosavingPost ] );

	return isPostSaved;
};

export { useAfterSave };
