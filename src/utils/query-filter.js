import { store } from '@wordpress/interactivity';

/**
 * Builds the URL parameter key for a query filter, including the queryId
 * prefix used by scoped Query Loop blocks.
 *
 * @param {string}  param   The base parameter name (e.g. 'cat', 'post_type').
 * @param {?number} queryId The Query Loop block's queryId, or null for global queries.
 * @param {boolean} multi   Whether to append the '[]' suffix for multi-value params.
 *
 * @return {string} The full URL parameter key.
 */
export function buildUrlParam(param, queryId, multi = false) {
	const prefix = queryId ? 'query-' + queryId + '-' : '';
	return prefix + param + (multi ? '[]' : '');
}

/**
 * Strips all occurrences of a URL parameter then appends new values, returning
 * the reconstructed full URL.
 *
 * @param {string}   urlParam  The URL parameter key to replace.
 * @param {string[]} newValues The values to set. Pass an empty array to clear the param.
 *
 * @return {string} The reconstructed URL.
 */
export function reconstructUrl(urlParam, newValues) {
	const parts = window.location.search
		.slice(1)
		.split('&')
		.filter(Boolean)
		.filter((part) => decodeURIComponent(part.split('=')[0]) !== urlParam);

	newValues.forEach((v) =>
		parts.push(urlParam + '=' + encodeURIComponent(v))
	);

	const search = parts.length ? '?' + parts.join('&') : '';
	return (
		window.location.origin +
		window.location.pathname +
		search +
		window.location.hash
	);
}

/**
 * Handles the checkbox state when a filter checkbox changes, keeping the "all"
 * option and individual options mutually exclusive. Returns the values that
 * should be written to the URL.
 *
 * @param {HTMLElement} blockEl    The block wrapper element.
 * @param {string}      inputParam The checkbox input name attribute (e.g. 'cat[]').
 * @param {boolean}     isAll      Whether the "all" option was the one changed.
 *
 * @return {string[]} The values to include in the URL — empty when "all" is selected.
 */
export function syncMultiChoiceFilter(blockEl, inputParam, isAll) {
	const allCheckbox = blockEl.querySelector(
		'input[name="' + inputParam + '"][value="all"]'
	);

	if (isAll) {
		// Always ensure "All" stays checked when clicked (prevent unchecking)
		if (allCheckbox) {
			allCheckbox.checked = true;
		}
		// Uncheck all individual options
		blockEl
			.querySelectorAll(
				'input[name="' + inputParam + '"]:not([value="all"])'
			)
			.forEach((cb) => {
				cb.checked = false;
			});
		return [];
	}

	// Uncheck "All" when selecting individual items
	if (allCheckbox) {
		allCheckbox.checked = false;
	}

	// Collect checked values (excluding "all")
	const values = [];
	blockEl
		.querySelectorAll('input[name="' + inputParam + '"]:checked')
		.forEach((cb) => {
			if (cb.value && cb.value !== 'all') {
				values.push(cb.value);
			}
		});

	// If no individual checkboxes are checked, re-check "All"
	if (values.length === 0 && allCheckbox) {
		allCheckbox.checked = true;
	}

	return values;
}

const { actions } = store('mediapress-config/query-filter', {
	actions: {
		/**
		 * Expand / collapse a filter display.
		 *
		 * @param {Object} event The click event.
		 */
		toggleOptionsDisplay(event) {
			const optionsDisplayTrigger = event?.target;
			const optionsContainer = optionsDisplayTrigger.nextElementSibling;
			const optionsDisplayTriggerExpanded =
				optionsDisplayTrigger.getAttribute('aria-expanded') === 'true';
			const optionsContainsVisible =
				optionsContainer.getAttribute('aria-hidden') === 'true';

			optionsDisplayTrigger.setAttribute(
				'aria-expanded',
				!optionsDisplayTriggerExpanded
			);

			optionsContainer.setAttribute(
				'aria-hidden',
				!optionsContainsVisible
			);
		},
		/**
		 * Closes all open filter dropdowns when Escape is pressed.
		 *
		 * @param {Object} event The keydown event.
		 */
		handleKeyDown(event) {
			if (event.key === 'Escape') {
				const filterOptions = document.querySelectorAll(
					'.mediapress-query-filter__options-outer:has(button[aria-expanded="true"]'
				);
				if (filterOptions.length > 0) {
					filterOptions.forEach((container) => {
						actions.closeFilterOptionContainer(container);
					});
				}
			}
		},
		/**
		 * Closes all open filter dropdowns when clicking outside of them.
		 *
		 * @param {Object} event The click event.
		 */
		clickOutsideTrigger(event) {
			const filterOptions = document.querySelectorAll(
				'.mediapress-query-filter__options-outer:has(button[aria-expanded="true"]'
			);
			if (filterOptions.length > 0) {
				filterOptions.forEach((container) => {
					if (!container.contains(event.target)) {
						actions.closeFilterOptionContainer(container);
					}
				});
			}
		},
		/**
		 * Updates aria values within a filter container to close it.
		 *
		 * @param {HTMLElement} container The filter option container element.
		 */
		closeFilterOptionContainer(container) {
			const containerTrigger = container.querySelector(
				'button[aria-expanded="true"]'
			);
			const containerOptions = container.querySelector(
				'.mediapress-query-filter__options[aria-hidden="false"]'
			);
			containerTrigger.setAttribute('aria-expanded', 'false');
			containerOptions.setAttribute('aria-hidden', 'true');
		},
	},
});
