import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import FilterOptions from '../../components/FilterOptions';

import './editor.scss';

const dateOptions = [
	{ id: 'today', name: __('Today', 'mediapress-config') },
	{ id: 'yesterday', name: __('Yesterday', 'mediapress-config') },
	{ id: 'last_7_days', name: __('Last 7 days', 'mediapress-config') },
	{ id: 'last_30_days', name: __('Last 30 days', 'mediapress-config') },
	{ id: 'this_month', name: __('This month', 'mediapress-config') },
	{ id: 'last_3_months', name: __('Last 3 months', 'mediapress-config') },
	{ id: 'this_year', name: __('This year', 'mediapress-config') },
	{ id: 'custom_range', name: __('Custom range', 'mediapress-config') },
];

export default function Edit({ attributes, setAttributes }) {
	const { label } = attributes;
	const blockProps = useBlockProps({
		className: 'mediapress-query-filter',
	});

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={__(
						'Date Range Filter Settings',
						'mediapress-config'
					)}
				>
					<TextControl
						label={__('Label', 'mediapress-config')}
						value={label}
						onChange={(val) => setAttributes({ label: val })}
					/>
				</PanelBody>
			</InspectorControls>
			<div {...blockProps}>
				<p className="mediapress-query-filter__label">
					{label || __('Date range', 'mediapress-config')}
				</p>
				<FilterOptions
					options={dateOptions}
					includeAll={false}
					inputType="button"
				/>
			</div>
		</>
	);
}
