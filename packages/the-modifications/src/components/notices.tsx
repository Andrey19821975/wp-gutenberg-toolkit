import { useDispatch, useSelect } from '@wordpress/data';
import { store as noticesStore } from '@wordpress/notices';
import { NoticeList, FlexItem, Animate } from '@wordpress/components';
// @todo Deprecated Animate https://github.com/WordPress/gutenberg/pull/80931

function Notices() {
	const { removeNotice } = useDispatch( noticesStore );
	// @ts-ignore
	const notices = useSelect( ( select ) =>
		select( noticesStore ).getNotices()
	);

	if ( notices.length === 0 ) {
		return null;
	}

	return (
		<FlexItem>
			<Animate type="slide-in" options={ { origin: 'right' } }>
				{ ( { className } ) => (
					<NoticeList
						className={ className }
						notices={ notices }
						onRemove={ removeNotice }
					/>
				) }
			</Animate>
		</FlexItem>
	);
}

export { Notices };
