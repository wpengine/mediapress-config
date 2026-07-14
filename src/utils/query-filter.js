import { store } from '@wordpress/interactivity';

const { actions } = store( 'mediapress-config/query-filter', {
	actions: {
		/**
		 * Expand / collapse a filter display.
		 *
		 * @param {Object} event The click event.
		 */
		toggleOptionsDisplay( event ) {
			const optionsDisplayTrigger = event?.target;
			const optionsContainer = optionsDisplayTrigger.nextElementSibling;
			const optionsDisplayTriggerExpanded =
				optionsDisplayTrigger.getAttribute( 'aria-expanded' ) === 'true';
			const optionsContainsVisible =
				optionsContainer.getAttribute( 'aria-hidden' ) === 'true';

			optionsDisplayTrigger.setAttribute(
				'aria-expanded',
				! optionsDisplayTriggerExpanded
			);

			optionsContainer.setAttribute(
				'aria-hidden',
				! optionsContainsVisible
			);
		},
		/**
		 * Closes all open filter dropdowns when Escape is pressed.
		 *
		 * @param {Object} event The keydown event.
		 */
		handleKeyDown( event ) {
			if ( event.key === 'Escape' ) {
				const filterOptions = document.querySelectorAll(
					'.mediapress-query-filter__options-outer:has(button[aria-expanded="true"]'
				);
				if ( filterOptions.length > 0 ) {
					filterOptions.forEach( ( container ) => {
						actions.closeFilterOptionContainer( container );
					} );
				}
			}
		},
		/**
		 * Closes all open filter dropdowns when clicking outside of them.
		 *
		 * @param {Object} event The click event.
		 */
		clickOutsideTrigger( event ) {
			const filterOptions = document.querySelectorAll(
				'.mediapress-query-filter__options-outer:has(button[aria-expanded="true"]'
			);
			if ( filterOptions.length > 0 ) {
				filterOptions.forEach( ( container ) => {
					if ( ! container.contains( event.target ) ) {
						actions.closeFilterOptionContainer( container );
					}
				} );
			}
		},
		/**
		 * Updates aria values within a filter container to close it.
		 *
		 * @param {HTMLElement} container The filter option container element.
		 */
		closeFilterOptionContainer( container ) {
			const containerTrigger = container.querySelector(
				'button[aria-expanded="true"]'
			);
			const containerOptions = container.querySelector(
				'.mediapress-query-filter__options[aria-hidden="false"]'
			);
			containerTrigger.setAttribute( 'aria-expanded', 'false' );
			containerOptions.setAttribute( 'aria-hidden', 'true' );
		},
	},
} );
