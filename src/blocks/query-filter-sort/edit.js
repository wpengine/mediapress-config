import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import FilterOptions from '../../components/FilterOptions';

export default function Edit({ attributes, setAttributes }) {
	const { label } = attributes;
	const blockProps = useBlockProps({
		className: 'mediapress-query-filter',
	});

	const sortOptions = [
		{ id: 'relevance', name: __('Relevance', 'mediapress-config') },
		{ id: 'newest', name: __('Newest first', 'mediapress-config') },
		{ id: 'oldest', name: __('Oldest first', 'mediapress-config') },
	];

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={__('Sort Filter Settings', 'mediapress-config')}
				>
					<TextControl
						label={__('Label', 'mediapress-config')}
						value={label}
						onChange={(val) => setAttributes({ label: val })}
					/>
				</PanelBody>
			</InspectorControls>
			<div {...blockProps}>
				<p className="mediapress-query-filter__label">{label}</p>
				<FilterOptions
					options={sortOptions}
					includeAll="false"
					inputType="radio"
				/>
			</div>
		</>
	);
}
