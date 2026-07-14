/**
 * Render query filter button elements.
 *
 * @param {Object} props       Component props.
 * @param {Object} props.terms The terms of the selected taxonomy.
 */
const FilterLinks = ({ terms }) => {
	if (!terms || !Array.isArray(terms) || terms.length === 0) {
		return null;
	}

	return (
		<nav>
			{terms.map((term) => {
				return (
					<button
						className="mediapress-query-filter__link"
						key={term.id}
						data-term-id={term.id}
					>
						{term.name}
					</button>
				);
			})}
		</nav>
	);
};

export default FilterLinks;
