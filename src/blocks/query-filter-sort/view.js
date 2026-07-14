import { store, getContext, getElement } from '@wordpress/interactivity';
import { buildUrlParam, reconstructUrl } from '../../utils/query-filter.js';

store('mediapress-config/query-filter-sort', {
	actions: {
		/**
		 * Filter the query by sort order using the select element value.
		 */
		*applyFilter() {
			const { ref } = getElement();
			const context = getContext();
			const urlParam = buildUrlParam(
				context.param,
				context.queryId,
				false
			);
			const values =
				ref.value && ref.value !== context.defaultValue
					? [ref.value]
					: [];
			const url = reconstructUrl(urlParam, values);

			const { actions } = yield import('@wordpress/interactivity-router');
			yield actions.navigate(url);
		},
	},
});
