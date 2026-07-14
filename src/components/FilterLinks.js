/**
 * Render query filter button elements.
 *
 * @param {Object} props         Component props.
 * @param {Object} props.options The options of the selected filter.
 */
const FilterLinks = ({ options }) => {
	if (!options || !Array.isArray(options) || options.length === 0) {
		return null;
	}

	return (
		<nav>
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
