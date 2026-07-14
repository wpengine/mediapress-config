import { useSelect } from '@wordpress/data';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	SelectControl,
	ToggleControl,
	/* eslint-disable-next-line @wordpress/no-unsafe-wp-apis */
	__experimentalInputControl as InputControl,
	Spinner,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import FilterCheckboxes from './components/FilterCheckboxes';
import FilterSelect from './components/FilterSelect';
import FilterLinks from './components/FilterLinks';

export default function Edit({ attributes, setAttributes }) {
	const { taxonomy, showLabel, label, includeAll, termDisplayType } =
		attributes;

	const taxonomies = useSelect((select) => {
		return select('core').getTaxonomies({
			per_page: -1,
			show_in_rest: true,
		});
	}, []);

	const blockProps = useBlockProps({
		className: 'mediapress-query-filter mediapress-query-filter--taxonomy',
	});

	const taxonomyOptions = taxonomies
		? taxonomies
				.filter((tax) => tax.visibility?.publicly_queryable)
				.map((tax) => ({ label: tax.name, value: tax.slug }))
		: [];

	const selectedTaxonomy = taxonomies
		? taxonomies.find((t) => t.slug === taxonomy)
		: null;
	const displayLabel = label || selectedTaxonomy?.name || taxonomy;

	const taxonomyTerms = useSelect(
		(select) => {
			if (!selectedTaxonomy) {
				return '';
			}
			return select('core').getEntityRecords(
				'taxonomy',
				selectedTaxonomy?.slug,
				{
					per_page: -1,
					hide_empty: true,
					orderby: 'name',
					order: 'asc',
					_fields: 'id,name,slug',
				}
			);
		},
		[selectedTaxonomy]
	);

	const FILTER_COMPONENTS = {
		checkbox: FilterCheckboxes,
		select: FilterSelect,
		link: FilterLinks,
	};

	const FilterDisplay =
		FILTER_COMPONENTS[termDisplayType] || FilterCheckboxes;

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={__('Taxonomy Filter Settings', 'mediapress-config')}
				>
					{!taxonomies && <Spinner />}
					{taxonomies && (
						<SelectControl
							label={__('Taxonomy', 'mediapress-config')}
							value={taxonomy}
							options={taxonomyOptions}
							onChange={(val) => setAttributes({ taxonomy: val })}
						/>
					)}
					<ToggleControl
						label={__('Show Label', 'mediapress-config')}
						checked={showLabel}
						onChange={(val) => setAttributes({ showLabel: val })}
					/>
					{showLabel && (
						<InputControl
							label={__('Label', 'mediapress-config')}
							placeholder={selectedTaxonomy?.name}
							value={label}
							onChange={(val) => setAttributes({ label: val })}
						/>
					)}

					<SelectControl
						label={__(
							'Taxonomy term display style',
							'mediapress-config'
						)}
						value={termDisplayType}
						options={[
							{ label: 'Checkboxes', value: 'checkbox' },
							{ label: 'Select menu', value: 'select' },
							{ label: 'Links', value: 'link' },
						]}
						onChange={(val) =>
							setAttributes({ termDisplayType: val })
						}
					/>
					{termDisplayType !== 'link' && (
						<ToggleControl
							label={__(
								'Include "All" option',
								'mediapress-config'
							)}
							help={
								includeAll
									? __(
											'An "All" option is shown. If unchecked, the first term is selected by default.',
											'mediapress-config'
										)
									: __(
											'No "All" option. First term is active by default.',
											'mediapress-config'
										)
							}
							checked={includeAll}
							onChange={(val) =>
								setAttributes({ includeAll: val })
							}
						/>
					)}
				</PanelBody>
			</InspectorControls>
			<div {...blockProps}>
				{showLabel && (
					<p className="mediapress-query-filter__label">
						{displayLabel}
					</p>
				)}
				<FilterDisplay terms={taxonomyTerms} includeAll={includeAll} />
			</div>
		</>
	);
}
