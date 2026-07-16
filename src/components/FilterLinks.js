import { __ } from '@wordpress/i18n';

/**
 * Render query filter button elements.
 *
 * @param {Object} props            Component props.
 * @param {Object} props.options    The options of the selected filter.
 * @param {Object} props.includeAll Whether the All option should be displayed.
 */
const FilterLinks = ({ options, includeAll }) => {
	if (!options || !Array.isArray(options) || options.length === 0) {
		return null;
	}

	return (
		<nav className="mediapress-query-filter__links">
			{includeAll && (
				<button
					className="mediapress-query-filter__link"
					data-term-id="all"
				>
					{__('All', 'mediapress-config')}
				</button>
			)}
			{options.map((option) => {
				return (
					<button
						className="mediapress-query-filter__link"
						key={option.id}
						data-term-id={option.id}
					>
						{option.name}
					</button>
				);
			})}
		</nav>
	);
};

export default FilterLinks;
