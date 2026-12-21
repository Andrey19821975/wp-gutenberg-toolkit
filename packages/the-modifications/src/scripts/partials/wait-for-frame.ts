async function waitForFrame(): Promise< void > {
	return new Promise( ( resolve ) => {
		requestAnimationFrame( () => {
			requestAnimationFrame( () => {
				resolve();
			} );
		} );
	} );
}

export { waitForFrame };
