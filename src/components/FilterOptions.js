/* eslint-disable jsx-a11y/label-has-associated-control */

import { __ } from '@wordpress/i18n';

/**
 * Render query filter option elements.
 *
 * @param {Object} props            Component props.
 * @param {Object} props.options    The filter options to select from.
 * @param {Object} props.includeAll Whether the All option should be displayed.
 * @param {Object} props.inputType  The input type.
 */
const FilterOptions = ({ options, includeAll, inputType }) => {
	if (!options || !Array.isArray(options) || options.length === 0) {
		return null;
	}

	return (
		<div className="mediapress-query-filter__options-outer">
			<div className="mediapress-query-filter__options">
				<fieldset className="mediapress-query-filter__fieldset">
					{includeAll && (
						<label
							className="mediapress-query-filter__option"
							key="all"
						>
							<input
								type={inputType}
								name="taxonomy-filter"
								value="all"
							/>
							{__('All', 'mediapress-config')}
						</label>
					)}
					{options.map((option) => {
						return (
							<label
								className="mediapress-query-filter__option"
								key={option.id}
							>
								<input
									type={inputType}
									name="taxonomy-filter"
									value={option.id}
								/>
								{option.name}
							</label>
						);
					})}
				</fieldset>
			</div>
		</div>
	);
};

export default FilterOptions;
