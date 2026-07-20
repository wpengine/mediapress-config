import { store, getContext } from '@wordpress/interactivity';
import {
	buildUrlParam,
	reconstructUrl,
	syncMultiChoiceFilter,
	setSelectedOption,
	stripPaginationParams,
} from '../../utils/query-filter.js';

store('mediapress-config/query-filter-post-type', {
	actions: {
		/**
		 * Filter the query by post type using either single or multi-select.
		 *
		 * @param {Object} event The change event.
		 */
		*applyFilter(event) {
			const context = getContext();
			const clickedElement = event.target;
			const selectedValue =
				clickedElement?.value ||
				clickedElement?.getAttribute('data-value');

			const blockEl =
				clickedElement.closest(
					'[data-wp-interactive="mediapress-config/query-filter-post-type"]'
				) || document;

			const isSingleSelect = clickedElement.tagName === 'BUTTON';
			let values;

			if (isSingleSelect) {
				setSelectedOption(clickedElement);
				values = selectedValue === 'all' ? [] : [selectedValue];
			} else {
				const inputParam = context.param + '[]';
				values = syncMultiChoiceFilter(
					blockEl,
					inputParam,
					selectedValue === 'all',
					clickedElement
				);
			}

			const urlParam = buildUrlParam(
				context.param,
				context.queryId,
				true
			);
			const url = stripPaginationParams(
				reconstructUrl(urlParam, values),
				context.queryId
			);

			const { actions } = yield import('@wordpress/interactivity-router');
			yield actions.navigate(url);
		},
	},
});
