( () => {
	const cfg = window.TheToAvifScaledFix;
	if ( ! cfg || ! cfg.ajaxUrl || ! cfg.nonce ) {
		return;
	}

	const form = document.getElementById( 'the-to-avif-scaled-fix-form' );
	const startBtn = document.getElementById( 'the-to-avif-scaled-fix-start' );

	if ( ! form || ! startBtn ) {
		return;
	}

	const checkAll = document.getElementById( 'the-to-avif-scaled-check-all' );
	const checks = () =>
		Array.from( document.querySelectorAll( '.the-to-avif-scaled-check' ) );

	const progress = document.getElementById( 'the-to-avif-scaled-progress' );
	const bar = progress ? progress.querySelector( '.bar' ) : null;
	const processedEl = document.getElementById(
		'the-to-avif-scaled-processed'
	);
	const successEl = document.getElementById( 'the-to-avif-scaled-success' );
	const errorsEl = document.getElementById( 'the-to-avif-scaled-errors' );
	const stats = document.getElementById( 'the-to-avif-scaled-stats' );

	const concurrency = Math.max( 1, Number( cfg.concurrency || 8 ) );

	function collectIds() {
		return checks()
			.filter( ( el ) => el instanceof HTMLInputElement && el.checked )
			.map( ( el ) => Number( el.getAttribute( 'data-id' ) ) )
			.filter( ( n ) => Number.isFinite( n ) && n > 0 );
	}

	function setText( el, v ) {
		if ( el ) {
			el.textContent = String( v );
		}
	}

	function setBar( total, done ) {
		if ( ! progress || ! bar ) {
			return;
		}
		progress.style.display = '';
		const pct =
			total > 0
				? Math.min( 100, Math.round( ( done / total ) * 100 ) )
				: 0;
		bar.style.width = `${ pct }%`;
	}

	function setStatsVisible( visible ) {
		if ( stats ) {
			stats.style.display = visible ? '' : 'none';
		}
	}

	async function post( attachmentId ) {
		const body = new URLSearchParams();
		body.set( 'action', cfg.action );
		body.set( 'nonce', cfg.nonce );
		body.set( 'attachmentId', String( attachmentId ) );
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
					: 'AJAX failed';
			throw new Error( msg );
		}
		return json.data;
	}

	function takeNext( queue ) {
		if ( ! queue || queue.index >= queue.ids.length ) {
			return null;
		}
		const id = queue.ids[ queue.index ];
		queue.index += 1;
		return id;
	}

	async function worker( queue, counters, total ) {
		while ( true ) {
			const id = takeNext( queue );
			if ( ! id ) {
				return;
			}
			try {
				const data = await post( id );
				counters.processed += 1;
				if ( data && data.ok ) {
					counters.success += 1;
				} else {
					counters.errors += 1;
				}
			} catch ( e ) {
				counters.processed += 1;
				counters.errors += 1;
			} finally {
				setText( processedEl, counters.processed );
				setText( successEl, counters.success );
				setText( errorsEl, counters.errors );
				setBar( total, counters.processed );
			}
		}
	}

	form.addEventListener( 'submit', ( e ) => {
		e.preventDefault();
		const ids = collectIds();
		if ( ids.length === 0 ) {
			// eslint-disable-next-line no-alert
			window.alert( 'Select at least one entry.' );
			return;
		}

		startBtn.disabled = true;
		setStatsVisible( true );
		setBar( ids.length, 0 );

		const queue = { ids, index: 0 };
		const counters = { processed: 0, success: 0, errors: 0 };
		setText( processedEl, 0 );
		setText( successEl, 0 );
		setText( errorsEl, 0 );

		const workers = [];
		for ( let i = 0; i < concurrency; i += 1 ) {
			workers.push( worker( queue, counters, ids.length ) );
		}
		Promise.all( workers ).finally( () => {
			startBtn.disabled = false;
		} );
	} );

	if ( checkAll ) {
		checkAll.addEventListener( 'change', () => {
			const list = checks();
			list.forEach( ( el ) => {
				if ( el instanceof HTMLInputElement ) {
					el.checked = checkAll.checked;
				}
			} );
		} );
	}
} )();
