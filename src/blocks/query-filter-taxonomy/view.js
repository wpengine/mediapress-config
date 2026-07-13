import { store, getContext } from '@wordpress/interactivity';

/**
 * Build a URL from selected filter checkboxes.
 *
 * @param {Array} context The IAPI context.
 *
 * @return {string} The URL as a string.
 */
function buildCheckboxUrl(context) {
	const url = new URL(window.location.href);
	const param = context.param + '[]';
	url.searchParams.delete(param);
	document
		.querySelectorAll('input[name="' + param + '"]:checked')
		.forEach((cb) => {
			if (cb.value) {
				url.searchParams.append(param, cb.value);
			}
		});
	return url.toString();
}

/**
 * Build a URL from selected filter button.
 *
 * @param {Array}       context       The IAPI context.
 * @param {HTMLElement} targetElement The clicked element.
 *
 * @return {string} The URL as a string.
 */
function buildLinkUrl(context, targetElement) {
	const url = new URL(window.location.href);
	const param = context.param + '[]';
	url.searchParams.delete(param);
	url.searchParams.append(param, targetElement.getAttribute('data-value'));
	return url.toString();
}

store('mediapress-config/query-filter-taxonomy', {
	actions: {
		*applyCheckboxFilter(event) {
			const context = getContext();
			let url;

			if (event?.target?.value === 'all') {
				// Reset: remove all taxonomy parameters from URL
				url = new URL(window.location.href);
				const param = context.param + '[]';
				url.searchParams.delete(param);

				// Uncheck all other checkboxes to sync UI state
				document
					.querySelectorAll(
						'input[name="' + param + '"]:not([value="all"])'
					)
					.forEach((cb) => {
						cb.checked = false;
					});
			} else {
				// Uncheck 'all' when selecting any specific option
				const param = context.param + '[]';
				const allCheckbox = document.querySelector(
					'input[name="' + param + '"][value="all"]'
				);
				if (allCheckbox) {
					allCheckbox.checked = false;
				}

				// Normal filtering
				url = buildCheckboxUrl(context);
			}

			const { actions } = yield import('@wordpress/interactivity-router');
			yield actions.navigate(url.toString());
		},
		*applyLinkFilter(event) {
			event.preventDefault();
			const context = getContext();
			const url = buildLinkUrl(context, event?.target);

			const { actions } = yield import('@wordpress/interactivity-router');

			yield actions.navigate(url.toString());
		},
	},
});
