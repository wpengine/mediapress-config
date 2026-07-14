import { store, getContext } from '@wordpress/interactivity';

function buildUrl(blockEl, context) {
	const inputParam = context.param + '[]';
	const urlParam = context.queryId
		? 'query-' + context.queryId + '-' + context.param + '[]'
		: inputParam;

	const currentSearch = window.location.search.slice(1);
	const parts = currentSearch
		.split('&')
		.filter(Boolean)
		.filter((part) => {
			const key = decodeURIComponent(part.split('=')[0]);
			return key !== urlParam;
		});

	blockEl
		.querySelectorAll('input[name="' + inputParam + '"]:checked')
		.forEach((cb) => {
			if (cb.value) {
				parts.push(urlParam + '=' + encodeURIComponent(cb.value));
			}
		});

	const search = parts.length ? '?' + parts.join('&') : '';
	return (
		window.location.origin +
		window.location.pathname +
		search +
		window.location.hash
	);
}

store('mediapress-config/query-filter-post-type', {
	actions: {
		*applyFilter(event) {
			const context = getContext();
			const blockEl =
				event.target.closest(
					'[data-wp-interactive="mediapress-config/query-filter-post-type"]'
				) || document;
			const url = buildUrl(blockEl, context);
			const { actions } = yield import('@wordpress/interactivity-router');
			yield actions.navigate(url);
		},
	},
});
