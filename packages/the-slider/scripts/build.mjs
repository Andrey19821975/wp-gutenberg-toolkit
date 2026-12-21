#!/usr/bin/env node

/**
 * Build tool for the-slider blocks.
 *
 * wp-build (the repo's preferred tool) does not yet support bundling
 * *blocks* (block.json + editor/view scripts + render.php as a unit) — it
 * only bundles plain packages (script/script-module/style entry points).
 * This is a small esbuild-based build script, modeled after
 * packages/the-text-highlight/scripts/build.mjs, adapted to walk
 * src/blocks/* and produce build/blocks/* the way @wordpress/scripts would,
 * without the webpack bundling overhead.
 *
 * For each block directory under src/blocks/<name>/ it:
 *  - copies block.json (as-is)
 *  - copies templates/render.php -> build/blocks/<name>/render.php (if present)
 *  - bundles scripts/editor.tsx -> build/blocks/<name>/editor.js (IIFE, WP externals)
 *  - bundles scripts/module.ts  -> build/blocks/<name>/module.js (ESM, embla bundled in)
 *  - compiles styles/main.scss  -> build/blocks/<name>/style.css
 *  - compiles styles/editor.scss -> build/blocks/<name>/editor.css
 */

import { readFile, writeFile, copyFile, mkdir, rm } from 'fs/promises';
import path from 'path';
import { parseArgs } from 'node:util';
import esbuild from 'esbuild';
import glob from 'fast-glob';
import chokidar from 'chokidar';
import browserslistToEsbuild from 'browserslist-to-esbuild';
import { sassPlugin } from 'esbuild-sass-plugin';
import postcss from 'postcss';
import autoprefixer from 'autoprefixer';
import cssnano from 'cssnano';
import { NodePackageImporter } from 'sass-embedded';

import { getPackageInfoFromFile } from '../../../node_modules/@wordpress/build/lib/package-utils.mjs';
import { createWordpressExternalsPlugin } from '../../../node_modules/@wordpress/build/lib/wordpress-externals-plugin.mjs';

const ROOT_DIR = process.cwd();
const SRC_BLOCKS_DIR = path.join( ROOT_DIR, 'src', 'blocks' );
const SRC_SHARED_DIR = path.join( ROOT_DIR, 'src', 'shared' );
const BUILD_DIR = path.join( ROOT_DIR, 'build' );

const ROOT_PACKAGE_JSON = getPackageInfoFromFile(
	path.join( ROOT_DIR, 'package.json' )
);
const WP_PLUGIN_CONFIG = ROOT_PACKAGE_JSON.wpPlugin || {};
const SCRIPT_GLOBAL = WP_PLUGIN_CONFIG.scriptGlobal;
const PACKAGE_NAMESPACE = WP_PLUGIN_CONFIG.packageNamespace;
const HANDLE_PREFIX = WP_PLUGIN_CONFIG.handlePrefix || PACKAGE_NAMESPACE;

const wordpressExternalsPlugin = createWordpressExternalsPlugin(
	PACKAGE_NAMESPACE,
	SCRIPT_GLOBAL,
	WP_PLUGIN_CONFIG.externalNamespaces || {},
	HANDLE_PREFIX
);

function normalizePath( p ) {
	return p.replace( /\\/g, '/' );
}

function getSassOptions( workingDir ) {
	return {
		importers: [ new NodePackageImporter( workingDir ) ],
		loadPaths: [
			path.join( workingDir, 'node_modules' ),
			path.join( ROOT_DIR, 'node_modules' ),
		],
	};
}

async function getAllBlockDirs() {
	const blockJsonFiles = await glob(
		normalizePath( path.join( SRC_BLOCKS_DIR, '*', 'block.json' ) )
	);
	return blockJsonFiles.map( ( p ) => path.dirname( p ) );
}

/**
 * Bundle a script entry point (editor script, IIFE, WP externals as globals).
 */
async function buildEditorScript( blockDir, blockName ) {
	const entry = path.join( blockDir, 'scripts', 'editor.tsx' );
	const entryAlt = path.join( blockDir, 'scripts', 'editor.ts' );
	const entryPoint = ( await glob( normalizePath( entry ) ) ).length
		? entry
		: ( await glob( normalizePath( entryAlt ) ) ).length
		? entryAlt
		: null;

	if ( ! entryPoint ) {
		return;
	}

	const outputDir = path.join( BUILD_DIR, 'blocks', blockName );
	const target = browserslistToEsbuild();

	await esbuild.build( {
		entryPoints: [ entryPoint ],
		outfile: path.join( outputDir, 'editor.js' ),
		bundle: true,
		sourcemap: true,
		format: 'iife',
		target,
		platform: 'browser',
		jsx: 'automatic',
		jsxImportSource: 'react',
		loader: { '.js': 'jsx' },
		minify: process.env.NODE_ENV === 'production',
		plugins: [
			wordpressExternalsPlugin( 'editor', 'iife', [], true ),
			...createStyleBundlingPlugins( blockDir ),
		],
	} );
}

/**
 * Bundle a frontend view script module (ESM, embla bundled in — not a WP
 * global — plugin dependencies like @the-shared/* stay external).
 */
async function buildViewModule( blockDir, blockName ) {
	const entry = path.join( blockDir, 'scripts', 'module.ts' );
	if ( ! ( await glob( normalizePath( entry ) ) ).length ) {
		return;
	}

	const outputDir = path.join( BUILD_DIR, 'blocks', blockName );
	const target = browserslistToEsbuild();

	await esbuild.build( {
		entryPoints: [ entry ],
		outfile: path.join( outputDir, 'module.js' ),
		bundle: true,
		sourcemap: true,
		format: 'esm',
		target,
		platform: 'browser',
		minify: process.env.NODE_ENV === 'production',
		plugins: [ wordpressExternalsPlugin( 'module', 'esm', [], true ) ],
	} );

	await fixModuleAssetDependencies( path.join( outputDir, 'module.asset.php' ) );
}

/**
 * @wordpress/build's externals plugin writes script-module imports (e.g.
 * `@the-shared/view-element`) under the `module_dependencies` key of the
 * generated .asset.php — that key is only consulted by WordPress core for
 * *classic scripts* that dynamically import modules
 * (wp_register_script_with_module_dependencies-style usage). A block's own
 * `viewScriptModule` is registered via register_block_script_module_id(),
 * which reads dependencies exclusively from the plain `dependencies` key
 * (see wp-includes/blocks.php) and otherwise silently registers the module
 * with an empty dependency list. Fold `module_dependencies` entries into
 * `dependencies` so cross-plugin script-module imports (like
 * @the-shared/view-element) actually get declared and enqueued.
 */
async function fixModuleAssetDependencies( assetFilePath ) {
	if ( ! ( await glob( normalizePath( assetFilePath ) ) ).length ) {
		return;
	}

	const contents = await readFile( assetFilePath, 'utf8' );
	const moduleDepsMatch = contents.match(
		/'module_dependencies'\s*=>\s*array\(([^]*?)\),\s*'version'/
	);
	if ( ! moduleDepsMatch ) {
		return;
	}

	const moduleDepsEntries = moduleDepsMatch[ 1 ].trim();
	if ( ! moduleDepsEntries ) {
		return;
	}

	const updated = contents
		.replace(
			/'dependencies'\s*=>\s*array\(([^)]*)\)/,
			( _match, existing ) => {
				const trimmedExisting = existing.trim();
				const merged = trimmedExisting
					? `${ trimmedExisting }, ${ moduleDepsEntries }`
					: moduleDepsEntries;
				return `'dependencies' => array(${ merged })`;
			}
		)
		.replace( /'module_dependencies'\s*=>\s*array\([^]*?\),\s*(?='version')/, '' );

	await writeFile( assetFilePath, updated );
}

function createStyleBundlingPlugins( workingDir ) {
	const sassOptions = getSassOptions( workingDir );
	return [
		sassPlugin( {
			embedded: true,
			sourceMap: false,
			filter: /\.(css|scss)$/,
			type: 'css',
			...sassOptions,
		} ),
	];
}

/**
 * Compile a single SCSS entry point to a plain CSS file (LTR only — this
 * plugin's blocks don't currently need RTL variants).
 */
async function compileStyle( entryPath, outFile ) {
	if ( ! ( await glob( normalizePath( entryPath ) ) ).length ) {
		return;
	}

	await mkdir( path.dirname( outFile ), { recursive: true } );

	await esbuild.build( {
		entryPoints: [ entryPath ],
		outfile: outFile.replace( /\.css$/, '.tmp.css' ),
		bundle: true,
		write: false,
		loader: { '.scss': 'css' },
		plugins: [
			sassPlugin( {
				embedded: true,
				...getSassOptions( path.dirname( entryPath ) ),
				async transform( source ) {
					const result = await postcss( [
						autoprefixer( { grid: true } ),
					] ).process( source, { from: undefined } );

					await writeFile( outFile, result.css );

					return '';
				},
			} ),
		],
	} );
}

async function buildBlockStyles( blockDir, blockName ) {
	const outputDir = path.join( BUILD_DIR, 'blocks', blockName );
	await compileStyle(
		path.join( blockDir, 'styles', 'main.scss' ),
		path.join( outputDir, 'style.css' )
	);
	await compileStyle(
		path.join( blockDir, 'styles', 'editor.scss' ),
		path.join( outputDir, 'editor.css' )
	);
}

async function buildBlockMetaAndTemplates( blockDir, blockName ) {
	const outputDir = path.join( BUILD_DIR, 'blocks', blockName );
	await mkdir( outputDir, { recursive: true } );

	await copyFile(
		path.join( blockDir, 'block.json' ),
		path.join( outputDir, 'block.json' )
	);

	const renderPhp = path.join( blockDir, 'templates', 'render.php' );
	if ( ( await glob( normalizePath( renderPhp ) ) ).length ) {
		await copyFile( renderPhp, path.join( outputDir, 'render.php' ) );
	}
}

async function buildBlock( blockDir ) {
	const blockName = path.basename( blockDir );
	const startTime = Date.now();

	await Promise.all( [
		buildBlockMetaAndTemplates( blockDir, blockName ),
		buildEditorScript( blockDir, blockName ),
		buildViewModule( blockDir, blockName ),
		buildBlockStyles( blockDir, blockName ),
	] );

	console.log( `   ✔ Built block ${ blockName } (${ Date.now() - startTime }ms)` );
}

/**
 * Copy shared PHP helpers (src/shared/*.php) to build/shared/*.php once, so
 * individual block render.php files can `require` them via a relative path
 * (e.g. `dirname(__DIR__) . '/shared/dots.php'`) without duplicating logic
 * across blocks that share behavior (progress vs pagination dots).
 */
async function buildSharedPhp() {
	const files = await glob(
		normalizePath( path.join( SRC_SHARED_DIR, '*.php' ) )
	);

	if ( files.length === 0 ) {
		return;
	}

	const outputDir = path.join( BUILD_DIR, 'shared' );
	await mkdir( outputDir, { recursive: true } );

	await Promise.all(
		files.map( ( file ) =>
			copyFile( file, path.join( outputDir, path.basename( file ) ) )
		)
	);
}

async function buildAll() {
	console.log( '🔨 Building the-slider blocks...\n' );
	await rm( BUILD_DIR, { recursive: true, force: true } );

	const blockDirs = await getAllBlockDirs();
	await Promise.all( [ buildSharedPhp(), ...blockDirs.map( buildBlock ) ] );

	console.log( `\n🎉 Built ${ blockDirs.length } block(s).` );
}

async function watchMode() {
	console.log( '\n👀 Watching for changes...\n' );
	const watcher = chokidar.watch(
		[
			path.join( SRC_BLOCKS_DIR, '*', '**' ),
			path.join( SRC_SHARED_DIR, '**' ),
		],
		{
			persistent: true,
			ignoreInitial: true,
		}
	);

	let rebuilding = false;
	const pending = new Set();

	async function processQueue() {
		if ( pending.size === 0 ) {
			rebuilding = false;
			return;
		}
		const items = Array.from( pending );
		pending.clear();
		for ( const blockDir of items ) {
			try {
				await buildBlock( blockDir );
			} catch ( error ) {
				console.error( `❌ ${ blockDir }:`, error.message );
			}
		}
		await processQueue();
	}

	watcher.on( 'all', async ( _event, filePath ) => {
		if ( filePath.match( /src[\\/]shared[\\/]/ ) ) {
			await buildSharedPhp();
			const blockDirs = await getAllBlockDirs();
			for ( const blockDir of blockDirs ) {
				pending.add( blockDir );
			}
			if ( ! rebuilding ) {
				rebuilding = true;
				await processQueue();
			}
			return;
		}

		const match = filePath.match( /src[\\/]blocks[\\/]([^\\/]+)[\\/]/ );
		if ( ! match ) {
			return;
		}
		const blockDir = path.join( SRC_BLOCKS_DIR, match[ 1 ] );

		if ( rebuilding ) {
			pending.add( blockDir );
			return;
		}
		rebuilding = true;
		await buildBlock( blockDir );
		await processQueue();
	} );
}

async function main() {
	const { values } = parseArgs( {
		options: {
			watch: { type: 'boolean', short: 'w', default: false },
		},
		strict: false,
	} );

	await buildAll();

	if ( values.watch ) {
		await watchMode();
	}
}

main().catch( ( error ) => {
	console.error( '❌ Build failed:', error );
	process.exit( 1 );
} );
