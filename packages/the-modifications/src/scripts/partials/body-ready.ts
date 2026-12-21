async function bodyReady(): Promise< void > {
	return new Promise( ( resolve ) => {
		setInterval( () => {
			if ( document.body ) {
				resolve();
			}
		}, 50 );
	} );
}

export { bodyReady };
