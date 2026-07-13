/* eslint-disable jsx-a11y/label-has-associated-control */

import { __ } from '@wordpress/i18n';

/**
 * Render query filter checkbox elements.
 *
 * @param {Object} props            Component props.
 * @param {Object} props.terms      The terms of the selected taxonomy.
 * @param {Object} props.includeAll Whether the All option should be displayed.
 */
const FilterCheckboxes = ({ terms, includeAll }) => {
	if (!terms || !Array.isArray(terms) || terms.length === 0) {
		return null;
	}

	return (
		<fieldset className="query-filter__fieldset">
			{includeAll && (
				<label className="query-filter__option" key="all">
					<input type="checkbox" name="taxonomy-filter" value="all" />
					{__('All', 'mediapress-config')}
				</label>
			)}
			{terms.map((term) => {
				return (
					<label className="query-filter__option" key={term.id}>
						<input
							type="checkbox"
							name="taxonomy-filter"
							value={term.id}
						/>
						{term.name}
					</label>
				);
			})}
		</fieldset>
	);
};

export default FilterCheckboxes;
