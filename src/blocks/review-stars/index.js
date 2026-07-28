import { registerBlockType } from '@wordpress/blocks';

import metadata from './block.json';
import Edit from './edit';

import './styles.scss';

/**
 * Register the Review Stars block
 */
registerBlockType(metadata.name, {
	icon: 'star-filled',
	edit: Edit,
	save: () => null,
});
