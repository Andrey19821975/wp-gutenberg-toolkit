import path from 'path';
import fs from 'fs';
import glob from 'fast-glob';

// Remove esbuild's temp .tmp.css passthrough files, if any linger.
glob
	.sync(
		path
			.join( process.cwd(), 'build', '**', '*.tmp.css' )
			.replace( /\\/g, '/' )
	)
	.forEach( ( file ) => {
		fs.rmSync( file, { force: true } );
	} );
