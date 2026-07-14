import { store, getContext } from '@wordpress/interactivity';
import '../../utils/query-filter.js';

function buildUrl(urlParam, values) {
	const currentSearch = window.location.search.slice(1);
	const parts = currentSearch
		.split('&')
		.filter(Boolean)
		.filter((part) => {
			const key = decodeURIComponent(part.split('=')[0]);
			return key !== urlParam;
		});

	values.forEach((v) => {
		parts.push(urlParam + '=' + encodeURIComponent(v));
	});

	const search = parts.length ? '?' + parts.join('&') : '';
	return (
		window.location.origin +
		window.location.pathname +
		search +
		window.location.hash
	);
}

store('mediapress-config/query-filter-taxonomy', {
	actions: {
		/**
		 * Filter the query using the checkbox filter items.
		 *
		 * @param {Object} event The click event.
		 */
		*applyCheckboxFilter(event) {
			const context = getContext();
			const inputParam = context.param + '[]';
			const urlParam = context.queryId
				? 'query-' + context.queryId + '-' + context.param + '[]'
				: inputParam;

			const blockEl =
				event.target.closest(
					'[data-wp-interactive="mediapress-config/query-filter-taxonomy"]'
				) || document;

			let url;
			if (event?.target?.value === 'all') {
				blockEl
					.querySelectorAll(
						'input[name="' + inputParam + '"]:not([value="all"])'
					)
					.forEach((cb) => {
						cb.checked = false;
					});
				url = buildUrl(urlParam, []);
			} else {
				const allCheckbox = blockEl.querySelector(
					'input[name="' + inputParam + '"][value="all"]'
				);
				if (allCheckbox) {
					allCheckbox.checked = false;
				}

				const values = [];
				blockEl
					.querySelectorAll(
						'input[name="' + inputParam + '"]:checked'
					)
					.forEach((cb) => {
						if (cb.value) {
							values.push(cb.value);
						}
					});
				url = buildUrl(urlParam, values);
			}

			const { actions: routerActions } =
				yield import('@wordpress/interactivity-router');
			yield routerActions.navigate(url);
		},
		/**
		 * Filter the query using the link filter item.
		 *
		 * @param {Object} event The click event.
		 */
		*applyLinkFilter(event) {
			event.preventDefault();
			const context = getContext();
			const urlParam = context.queryId
				? 'query-' + context.queryId + '-' + context.param + '[]'
				: context.param + '[]';

			const targetElement = event?.target;
			const url = buildUrl(urlParam, [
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

			const { actions: routerActions } =
				yield import('@wordpress/interactivity-router');
			yield routerActions.navigate(url);
		},
	},
});
