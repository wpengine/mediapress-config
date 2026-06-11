const path = require( 'path' );
const defaultConfig = require( '@wordpress/scripts/config/webpack.config' );

module.exports = {
	...defaultConfig,
	entry: {
		editor: path.resolve( __dirname, 'src/entrypoints/editor/index.js' ),
		frontend: path.resolve( __dirname, 'src/entrypoints/frontend/index.js' ),
	},
};
