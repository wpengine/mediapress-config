/**
 * WordPress dependencies
 */
import { useBlockProps, InnerBlocks } from '@wordpress/block-editor';
import { addFilter, applyFilters } from '@wordpress/hooks';

import { enhancedMenuTemplate } from './components/template.js';

const ALLOWED_BLOCKS = [
	'core/button',
	'core/buttons',
	'core/columns',
	'core/details',
	'core/group',
	'core/list',
	'core/paragraph',
	'core/social-links',
	'core/social-link',
	'core/spacer',
];

addFilter(
	'mediapressConfig.enhancedNavigationTemplate',
	'mediapress-config',
	() => enhancedMenuTemplate
);

const TEMPLATE = applyFilters(
	'mediapressConfig.enhancedNavigationTemplate',
	[]
);

const Edit = () => {
	return (
		<div {...useBlockProps()}>
			<InnerBlocks allowedBlocks={ALLOWED_BLOCKS} template={TEMPLATE} />
		</div>
	);
};

export default Edit;
