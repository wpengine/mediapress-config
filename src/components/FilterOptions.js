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

	const ContainerElement = inputType === 'button' ? 'div' : 'fieldset';

	const OptionElement = ({ option, type, isAllOption = false }) => {
		if (type === 'button') {
			return (
				<button
					className="mediapress-query-filter__option"
					value={isAllOption ? 'all' : option.id}
					type="button"
				>
					{isAllOption ? __('All', 'mediapress-config') : option.name}
				</button>
			);
		}

		return (
			<label className="mediapress-query-filter__option">
				<input
					type={inputType}
					name="options-filter"
					value={isAllOption ? 'all' : option.id}
				/>
				{isAllOption ? __('All', 'mediapress-config') : option.name}
			</label>
		);
	};

	return (
		<div className="mediapress-query-filter__options-outer">
			<div className="mediapress-query-filter__options">
				<ContainerElement className="mediapress-query-filter__fieldset">
					{includeAll && (
						<OptionElement
							key="all"
							option=""
							type={inputType}
							isAllOption={true}
						/>
					)}
					{options.map((option) => {
						return (
							<OptionElement
								key={option.id}
								option={option}
								type={inputType}
							/>
						);
					})}
				</ContainerElement>
			</div>
		</div>
	);
};

export default FilterOptions;
