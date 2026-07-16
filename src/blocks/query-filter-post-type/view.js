import { store, getContext } from '@wordpress/interactivity';
import {
	buildUrlParam,
	reconstructUrl,
	syncMultiChoiceFilter,
} from '../../utils/query-filter.js';

store('mediapress-config/query-filter-post-type', {
	actions: {
		/**
		 * Filter the query by post type using the checkbox filter items.
		 *
		 * @param {Object} event The change event.
		 */
		*applyFilter(event) {
			const context = getContext();
			const inputParam = context.param + '[]';
			const urlParam = buildUrlParam(
				context.param,
				context.queryId,
				true
			);
			const blockEl =
				event.target.closest(
					'[data-wp-interactive="mediapress-config/query-filter-post-type"]'
				) || document;

			const values = syncMultiChoiceFilter(
				blockEl,
				inputParam,
				event?.target?.value === 'all'
			);
			const url = reconstructUrl(urlParam, values);

			const { actions } = yield import('@wordpress/interactivity-router');
			yield actions.navigate(url);
		},
	},
});
