import { store, getContext, getElement } from '@wordpress/interactivity';
import {
	buildUrlParam,
	setSelectedOption,
	stripPaginationParams,
} from '../../utils/query-filter.js';

function buildDateRangeUrl(dateFrom, dateTo, queryId) {
	const fromParam = buildUrlParam('date_from', queryId);
	const toParam = buildUrlParam('date_to', queryId);

	const parts = window.location.search
		.slice(1)
		.split('&')
		.filter(Boolean)
		.filter((part) => {
			const key = decodeURIComponent(part.split('=')[0]);
			return key !== fromParam && key !== toParam;
		});

	if (dateFrom) {
		parts.push(fromParam + '=' + encodeURIComponent(dateFrom));
	}
	if (dateTo) {
		parts.push(toParam + '=' + encodeURIComponent(dateTo));
	}

	const search = parts.length ? '?' + parts.join('&') : '';
	return (
		window.location.origin +
		window.location.pathname +
		search +
		window.location.hash
	);
}

store('mediapress-config/query-filter-date-range', {
	actions: {
		/**
		 * Filter the query using the selected date range.
		 */
		*applyPreset() {
			const context = getContext();
			context.showCustomRange = false;
			context.customRangeActive = false;
			const { ref } = getElement();
			const presetLabel = ref.closest('[data-preset-from]');
			const presetFrom = presetLabel?.dataset.presetFrom || '';
			const presetTo = presetLabel?.dataset.presetTo || '';
			context.triggerLabel =
				presetLabel?.dataset.presetLabel || context.filterLabel;

			setSelectedOption(ref);

			const url = stripPaginationParams(
				buildDateRangeUrl(presetFrom, presetTo, context.queryId),
				context.queryId
			);
			const { actions: routerActions } =
				yield import('@wordpress/interactivity-router');
			yield routerActions.navigate(url);
		},
		/**
		 * Display the custom date range inputs.
		 */
		showCustomRange() {
			const context = getContext();
			context.showCustomRange = true;

			const { ref } = getElement();
			setSelectedOption(ref);
		},
		/**
		 * Hide the custom date range inputs.
		 */
		hideCustomRange() {
			const context = getContext();
			context.showCustomRange = false;
		},
		/**
		 * Filter the query using the custom selected date range.
		 */
		*applyCustomRange() {
			const context = getContext();
			context.customRangeActive = true;

			const { ref } = getElement();
			const blockEl = ref.closest(
				'[data-wp-interactive="mediapress-config/query-filter-date-range"]'
			);
			const fromInput = blockEl?.querySelector('input[name="date_from"]');
			const toInput = blockEl?.querySelector('input[name="date_to"]');

			const dateFrom = fromInput?.value || '';
			const dateTo = toInput?.value || '';
			context.triggerLabel =
				[dateFrom, dateTo].filter(Boolean).join(' – ') ||
				context.filterLabel;

			const url = stripPaginationParams(
				buildDateRangeUrl(dateFrom, dateTo, context.queryId),
				context.queryId
			);
			const { actions: routerActions } =
				yield import('@wordpress/interactivity-router');
			yield routerActions.navigate(url);
		},
	},
});
