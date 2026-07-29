import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import FilterOptions from '../../components/FilterOptions';

const sortOptions = [
	{ id: 'relevance', name: __('Relevance', 'mediapress-config') },
	{ id: 'newest', name: __('Newest first', 'mediapress-config') },
	{ id: 'oldest', name: __('Oldest first', 'mediapress-config') },
	{
		id: 'alphabetical_asc',
		name: __('A-Z', 'mediapress-config'),
	},
	{
		id: 'alphabetical_desc',
		name: __('Z-A', 'mediapress-config'),
	},
];

export default function Edit({ attributes, setAttributes }) {
	const { label } = attributes;
	const blockProps = useBlockProps({
		className: 'mediapress-query-filter',
	});

	const displayLabel = label || __('Sort by', 'mediapress-config');

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={__('Sort Filter Settings', 'mediapress-config')}
				>
					<TextControl
						label={__('Label', 'mediapress-config')}
						value={label}
						placeholder={__('Sort by', 'mediapress-config')}
						onChange={(val) => setAttributes({ label: val })}
					/>
				</PanelBody>
			</InspectorControls>
			<div {...blockProps}>
				<p className="mediapress-query-filter__label">{displayLabel}</p>
				<FilterOptions
					options={sortOptions}
					includeAll={false}
					inputType="button"
				/>
			</div>
		</>
	);
}
