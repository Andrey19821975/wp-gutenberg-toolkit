const DependencyExtractionWebpackPlugin = require( '@wordpress/dependency-extraction-webpack-plugin' );
const [
	defaultConfig,
	modulesConfig,
	reactJSXRuntimeConfig,
] = require( '@sumotto/configs/wp/webpack.the-modifications.config' );
const newDefaultConfig = {
	...defaultConfig,
	resolve: {
		...defaultConfig.resolve,
		fallback: {
			...defaultConfig.resolve?.fallback,
			fs: false,
		},
	},
};

const newModulesConfig = {
	...modulesConfig,
	plugins: [
		...modulesConfig.plugins.filter(
			( plugin ) =>
				plugin.constructor.name !== 'DependencyExtractionWebpackPlugin'
		),
		new DependencyExtractionWebpackPlugin( {
			requestToExternalModule( request ) {
				if ( request.startsWith( '@the-shared/' ) ) {
					return `import ${ request }`;
				}
			},
		} ),
	],
};

module.exports = [ newDefaultConfig, newModulesConfig, reactJSXRuntimeConfig ];
