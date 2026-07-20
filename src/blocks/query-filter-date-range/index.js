import { registerBlockType, createBlock } from '@wordpress/blocks';
import metadata from './block.json';
import Edit from './edit';
import './style.scss';

registerBlockType(metadata.name, {
	icon: 'filter',
	edit: Edit,
	save: () => null,
	transforms: {
		from: [
			{
				type: 'block',
				blocks: ['mediapress-config/query-filter-sort'],
				transform: ({ label }) =>
					createBlock('mediapress-config/query-filter-date-range', {
						label,
					}),
			},
			{
				type: 'block',
				blocks: ['mediapress-config/query-filter-taxonomy'],
				transform: ({ label }) =>
					createBlock('mediapress-config/query-filter-date-range', {
						label,
					}),
			},
			{
				type: 'block',
				blocks: ['mediapress-config/query-filter-post-type'],
				transform: ({ label }) =>
					createBlock('mediapress-config/query-filter-date-range', {
						label,
					}),
			},
		],
	},
});
