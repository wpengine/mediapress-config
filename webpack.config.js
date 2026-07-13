const path = require('path');
const defaultConfig = require('@wordpress/scripts/config/webpack.config');

const customEntries = {
	shared: path.resolve(__dirname, 'src/entrypoints/shared/index.js'),
	editor: path.resolve(__dirname, 'src/entrypoints/editor/index.js'),
	frontend: path.resolve(__dirname, 'src/entrypoints/frontend/index.js'),
};

if (Array.isArray(defaultConfig)) {
	const [scriptConfig, moduleConfig] = defaultConfig;
	module.exports = [
		{
			...scriptConfig,
			entry: {
				...scriptConfig.entry(),
				...customEntries,
			},
		},
		moduleConfig,
	];
} else {
	module.exports = {
		...defaultConfig,
		entry: {
			...defaultConfig.entry(),
			...customEntries,
		},
	};
}
