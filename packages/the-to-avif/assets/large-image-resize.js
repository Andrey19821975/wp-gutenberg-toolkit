( () => {
	const cfg = window.TheToAvifLargeImageResize;
	if ( ! cfg || ! cfg.ajaxUrl || ! cfg.nonce ) {
		return;
	}

	const form = document.getElementById( 'the-to-avif-large-resize-form' );
	const startBtn = document.getElementById(
		'the-to-avif-large-resize-start'
	);
	const stopBtn = document.getElementById( 'the-to-avif-large-resize-stop' );
	const rescanBtn = document.getElementById(
		'the-to-avif-large-resize-rescan'
	);

	const processedEl = document.getElementById(
		'the-to-avif-large-resize-processed'
	);
	const resizedEl = document.getElementById(
		'the-to-avif-large-resize-resized'
	);
	const errorsEl = document.getElementById(
		'the-to-avif-large-resize-errors'
	);
	const remainingEl = document.getElementById(
		'the-to-avif-large-resize-remaining'
	);

	const notice = document.getElementById( 'the-to-avif-large-resize-notice' );
	const noticeText = document.getElementById(
		'the-to-avif-large-resize-notice-text'
	);

	if ( ! form || ! startBtn || ! stopBtn || ! rescanBtn ) {
		return;
	}

	const concurrency = Math.max( 1, Number( cfg.concurrency || 10 ) );
	const maxSide = Math.max( 1, Number( cfg.maxSide || 2048 ) );

	let stopped = false;
	let running = false;

	let ids = [];
	let nextIndex = 0;

	let processed = 0;
	let resized = 0;
	let errors = 0;

	function showNotice( message, type = 'info' ) {
		if ( ! notice || ! noticeText ) {
			return;
		}
		notice.className = `notice notice-${ type }`;
		noticeText.textContent = message;
		notice.style.display = '';
	}

	function hideNotice() {
		if ( ! notice ) {
			return;
		}
		notice.style.display = 'none';
	}

	function setText( el, value ) {
		if ( ! el ) {
			return;
		}
		el.textContent = String( value );
	}

	function updateProgress() {
		setText( processedEl, processed );
		setText( resizedEl, resized );
		setText( errorsEl, errors );
		const remaining = Math.max( 0, ids.length - nextIndex );
		setText( remainingEl, remaining );
	}

	async function post( action, data ) {
		const body = new URLSearchParams();
		body.set( 'action', action );
		body.set( 'nonce', cfg.nonce );
		body.set( 'maxSide', String( maxSide ) );
		Object.entries( data || {} ).forEach( ( [ k, v ] ) =>
			body.set( k, String( v ) )
		);

		const res = await fetch( cfg.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			headers: {
				'Content-Type':
					'application/x-www-form-urlencoded; charset=UTF-8',
			},
			body: body.toString(),
		} );

		const json = await res.json().catch( () => null );
		if ( ! json || json.success !== true ) {
			const msg =
				json && json.data && json.data.message
					? json.data.message
					: 'AJAX request failed';
			throw new Error( msg );
		}
		return json.data;
	}

	async function regenerateOne( attachmentId, buttonEl ) {
		if ( ! attachmentId ) {
			return;
		}
		const btn = buttonEl || null;

		if ( btn ) {
			btn.disabled = true;
		}

		try {
			const data = await post( cfg.actions.regenerateOne, {
				attachmentId,
			} );

			if ( data && data.ok ) {
				showNotice(
					`Regenerate OK. Attachment ID: ${ attachmentId }`,
					'success'
				);
				// eslint-disable-next-line no-console
				console.log(
					'[the-to-avif] regenerateOne debug',
					data.debug || {}
				);
			} else {
				showNotice(
					`Regenerate FAILED. Attachment ID: ${ attachmentId }`,
					'error'
				);
				// eslint-disable-next-line no-console
				console.warn( '[the-to-avif] regenerateOne failed', data );
			}
		} catch ( err ) {
			showNotice(
				`Regenerate ERROR. Attachment ID: ${ attachmentId }. ${
					err && err.message ? err.message : ''
				}`.trim(),
				'error'
			);
			// eslint-disable-next-line no-console
			console.warn( '[the-to-avif] regenerateOne error', err );
		} finally {
			if ( btn ) {
				btn.disabled = false;
			}
		}
	}

	function takeNextId() {
		if ( nextIndex >= ids.length ) {
			return null;
		}
		const id = ids[ nextIndex ];
		nextIndex += 1;
		return id;
	}

	async function worker() {
		while ( ! stopped ) {
			const id = takeNextId();
			if ( ! id ) {
				return;
			}

			try {
				const data = await post( cfg.actions.processOne, {
					attachmentId: id,
				} );
				processed += 1;
				if ( data && data.resized === true ) {
					resized += 1;
				} else {
					errors += 1;
				}
			} catch ( e ) {
				processed += 1;
				errors += 1;
			} finally {
				updateProgress();
			}
		}
	}

	async function startRun() {
		hideNotice();
		stopped = false;
		running = true;

		startBtn.disabled = true;
		stopBtn.disabled = false;

		processed = 0;
		resized = 0;
		errors = 0;
		ids = [];
		nextIndex = 0;
		updateProgress();

		const startData = await post( cfg.actions.start, {} );
		ids = Array.isArray( startData.ids ) ? startData.ids : [];
		nextIndex = 0;
		updateProgress();

		if ( ids.length === 0 ) {
			showNotice( 'No large images found to resize.', 'info' );
			running = false;
			startBtn.disabled = false;
			stopBtn.disabled = true;
			return;
		}

		showNotice(
			`Started. Total: ${ ids.length }. Concurrency: ${ concurrency }.`,
			'info'
		);

		const workers = [];
		for ( let i = 0; i < concurrency; i += 1 ) {
			workers.push( worker() );
		}

		await Promise.all( workers );

		running = false;
		stopBtn.disabled = true;
		startBtn.disabled = false;

		if ( stopped ) {
			showNotice(
				'Stopped. In-flight requests may have finished.',
				'warning'
			);
		} else {
			showNotice(
				`Done. Processed: ${ processed }, Resized: ${ resized }, Errors: ${ errors }.`,
				errors > 0 ? 'warning' : 'success'
			);
		}
	}

	async function rescan() {
		if ( running ) {
			return;
		}

		hideNotice();

		startBtn.disabled = true;
		stopBtn.disabled = true;
		rescanBtn.disabled = true;

		processed = 0;
		resized = 0;
		errors = 0;
		ids = [];
		nextIndex = 0;
		updateProgress();

		try {
			const data = await post( cfg.actions.rescan, {} );
			ids = Array.isArray( data.ids ) ? data.ids : [];
			nextIndex = 0;
			updateProgress();

			showNotice(
				`Rescan complete. Found ${ ids.length } large images.`,
				'info'
			);
		} catch ( err ) {
			showNotice(
				err && err.message ? err.message : 'Rescan failed.',
				'error'
			);
		} finally {
			startBtn.disabled = false;
			stopBtn.disabled = true;
			rescanBtn.disabled = false;
		}
	}

	form.addEventListener( 'submit', ( e ) => {
		e.preventDefault();
		if ( running ) {
			return;
		}

		const ok = window.confirm(
			`Are you sure you want to resize all large originals to ${ maxSide }px on the longest side? It is recommended to make a full backup before continuing.`
		);
		if ( ! ok ) {
			return;
		}

		startRun().catch( ( err ) => {
			running = false;
			startBtn.disabled = false;
			stopBtn.disabled = true;
			showNotice(
				err && err.message ? err.message : 'Failed to start.',
				'error'
			);
		} );
	} );

	stopBtn.addEventListener( 'click', () => {
		stopped = true;
		stopBtn.disabled = true;
		if ( ! running ) {
			return;
		}
		showNotice( 'Stopping…', 'warning' );
	} );

	rescanBtn.addEventListener( 'click', () => {
		rescan();
	} );

	document.addEventListener( 'click', ( e ) => {
		const el = e.target;
		if ( ! ( el instanceof HTMLElement ) ) {
			return;
		}
		const btn = el.closest( '.the-to-avif-regenerate-one' );
		if ( ! btn ) {
			return;
		}

		const idStr = btn.getAttribute( 'data-attachment-id' );
		const attachmentId = idStr ? Number( idStr ) : 0;
		if ( ! attachmentId || Number.isNaN( attachmentId ) ) {
			showNotice( 'Invalid attachment id.', 'error' );
			return;
		}

		regenerateOne( attachmentId, btn );
	} );
} )();
