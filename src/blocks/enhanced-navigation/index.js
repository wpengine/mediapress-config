import { InnerBlocks } from '@wordpress/block-editor';
import { registerBlockType } from '@wordpress/blocks';
import { addFilter } from '@wordpress/hooks';

import metadata from './block.json';
import Edit from './edit';

/**
 * Register the Enhanced Navigation block
 */
registerBlockType(metadata.name, {
	icon: 'smartphone',
	edit: Edit,
	save: () => {
		return <InnerBlocks.Content />;
	},
});

/**
 * Make the Enhanced Navigation Block available to Navigation blocks.
 *
 * @param {Object} blockSettings The original settings of the block.
 * @param {string} blockName     The name of the block being modified.
 *
 * @return {Object} The modified settings for the Navigation block or the original settings for other blocks.
 */
const addEnhancedNavigationBlock = (blockSettings, blockName) => {
	if (blockName === 'core/navigation') {
		return {
			...blockSettings,
			allowedBlocks: [
				...(blockSettings.allowedBlocks ?? []),
				'mediapress-config/enhanced-navigation',
			],
		};
	}
	return blockSettings;
};
addFilter(
	'blocks.registerBlockType',
	'add-enhanced-navigation-block',
	addEnhancedNavigationBlock
);
