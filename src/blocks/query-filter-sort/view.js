import { store, getContext, getElement } from '@wordpress/interactivity';

function buildUrl(ref, context) {
	const urlParam = context.queryId
		? 'query-' + context.queryId + '-' + context.param
		: context.param;

	const currentSearch = window.location.search.slice(1);
	const parts = currentSearch
		.split('&')
		.filter(Boolean)
		.filter((part) => {
			const key = decodeURIComponent(part.split('=')[0]);
			return key !== urlParam;
		});

	if (ref.value && ref.value !== context.defaultValue) {
		parts.push(urlParam + '=' + encodeURIComponent(ref.value));
	}

	const search = parts.length ? '?' + parts.join('&') : '';
	return (
		window.location.origin +
		window.location.pathname +
		search +
		window.location.hash
	);
}

store('mediapress-config/query-filter-sort', {
	actions: {
		*applyFilter() {
			const { ref } = getElement();
			const context = getContext();
			const url = buildUrl(ref, context);
			const { actions } = yield import('@wordpress/interactivity-router');
			yield actions.navigate(url);
		},
	},
});
