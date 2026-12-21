const defaultConfigWP = require( '@wordpress/scripts/config/webpack.config.js' );

module.exports = {
	...defaultConfigWP,
	devServer: {
		...defaultConfigWP.devServer,
		host: '127.0.0.1',
		allowedHosts: 'all',
		client: {
			...( defaultConfigWP.devServer?.client || {} ),
			webSocketURL: 'ws://127.0.0.1:8887/ws',
		},
	},
};
