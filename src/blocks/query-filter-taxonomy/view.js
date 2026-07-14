import { store, getContext } from '@wordpress/interactivity';
import {
	buildUrlParam,
	reconstructUrl,
	syncCheckboxFilter,
} from '../../utils/query-filter.js';

store('mediapress-config/query-filter-taxonomy', {
	actions: {
		/**
		 * Filter the query using the checkbox filter items.
		 *
		 * @param {Object} event The change event.
		 */
		*applyCheckboxFilter(event) {
			const context = getContext();
			const inputParam = context.param + '[]';
			const urlParam = buildUrlParam(
				context.param,
				context.queryId,
				true
			);
			const blockEl =
				event.target.closest(
					'[data-wp-interactive="mediapress-config/query-filter-taxonomy"]'
				) || document;

			const values = syncCheckboxFilter(
				blockEl,
				inputParam,
				event?.target?.value === 'all'
			);
			const url = reconstructUrl(urlParam, values);

			const { actions } = yield import('@wordpress/interactivity-router');
			yield actions.navigate(url);
		},
		/**
		 * Filter the query using the link filter item.
		 *
		 * @param {Object} event The click event.
		 */
		*applyLinkFilter(event) {
			event.preventDefault();
			const context = getContext();
			const urlParam = buildUrlParam(
				context.param,
				context.queryId,
				true
			);
			const targetElement = event?.target;
			const url = reconstructUrl(urlParam, [
				targetElement.getAttribute('data-value'),
			]);

			const blockEl =
				targetElement.closest(
					'[data-wp-interactive="mediapress-config/query-filter-taxonomy"]'
				) || targetElement.parentElement;
			blockEl
				.querySelectorAll('.mediapress-query-filter__link--active')
				.forEach((el) => {
					el.classList.remove(
						'mediapress-query-filter__link--active'
					);
				});
			targetElement.classList.add(
				'mediapress-query-filter__link--active'
			);

			const { actions } = yield import('@wordpress/interactivity-router');
			yield actions.navigate(url);
		},
	},
});
