import { useSelect } from '@wordpress/data';
import { applyFilters } from '@wordpress/hooks';
import { useBlockProps, InspectorControls } from '@wordpress/block-editor';
import {
	PanelBody,
	CheckboxControl,
	ToggleControl,
	TextControl,
	SelectControl,
	Spinner,
} from '@wordpress/components';
import { __ } from '@wordpress/i18n';

import FilterOptions from '../../components/FilterOptions';

export default function Edit({ attributes, setAttributes }) {
	const { label, allowedTypes, includeAll, optionDisplayType } = attributes;

	const postTypes = useSelect((select) => {
		return select('core').getPostTypes({ per_page: -1 });
	}, []);

	const blockProps = useBlockProps({
		className: 'mediapress-query-filter',
	});

	/**
	 * Allows filtering of allowed post types within the Editor selection.
	 *
	 * @param {Array} postTypes Array of allowed post types for selection.
	 */
	const filteredTypes = applyFilters(
		'mediapress-config-query-filter-allowed-post-types',
		postTypes
			? postTypes.filter(
					(type) =>
						type.viewable &&
						type.slug !== 'attachment' &&
						type.slug !== 'wp_block' &&
						type.slug !== 'wp_template' &&
						type.slug !== 'wp_template_part' &&
						type.slug !== 'wp_navigation' &&
						type.slug !== 'wp_font_face' &&
						type.slug !== 'wp_font_family'
				)
			: []
	);

	/**
	 * Toggle the enabled post types for the filter.
	 *
	 * @param {string}  slug    The slug of the post type.
	 * @param {boolean} checked The checked status of the post type.
	 */
	const toggleType = (slug, checked) => {
		if (checked) {
			setAttributes({ allowedTypes: [...allowedTypes, slug] });
		} else {
			setAttributes({
				allowedTypes: allowedTypes.filter((t) => t !== slug),
			});
		}
	};

	const displayLabel = label || __('Type', 'mediapress-config');

	// Filter to only show allowed post types (empty = all types).
	const displayedTypes =
		allowedTypes.length > 0
			? filteredTypes.filter((type) => allowedTypes.includes(type.slug))
			: filteredTypes;

	return (
		<>
			<InspectorControls>
				<PanelBody
					title={__('Post Type Filter Settings', 'mediapress-config')}
				>
					<p>
						{__(
							'Allowed post types (empty = all public types):',
							'mediapress-config'
						)}
					</p>
					{!postTypes && <Spinner />}
					{filteredTypes.map((type) => (
						<CheckboxControl
							key={type.slug}
							label={type.name}
							checked={allowedTypes.includes(type.slug)}
							onChange={(checked) =>
								toggleType(type.slug, checked)
							}
						/>
					))}
					<TextControl
						label={__('Label', 'mediapress-config')}
						placeholder={__('Type', 'mediapress-config')}
						value={label}
						onChange={(val) => setAttributes({ label: val })}
					/>
					<SelectControl
						label={__(
							'Taxonomy term display style',
							'mediapress-config'
						)}
						value={optionDisplayType}
						options={[
							{ label: 'Multi select', value: 'checkbox' },
							{ label: 'Single select', value: 'button' },
						]}
						onChange={(val) =>
							setAttributes({ optionDisplayType: val })
						}
					/>
					<ToggleControl
						label={__('Include "All" option', 'mediapress-config')}
						help={
							includeAll
								? __(
										'An "All types" option is shown. If unchecked, the first type is selected by default.',
										'mediapress-config'
									)
								: __(
										'No "All types" option. First type is active by default.',
										'mediapress-config'
									)
						}
						checked={includeAll}
						onChange={(val) => setAttributes({ includeAll: val })}
					/>
				</PanelBody>
			</InspectorControls>
			<div {...blockProps}>
				<p className="mediapress-query-filter__label">{displayLabel}</p>
				<FilterOptions
					options={displayedTypes}
					includeAll={includeAll}
					inputType={optionDisplayType}
				/>
			</div>
		</>
	);
}
