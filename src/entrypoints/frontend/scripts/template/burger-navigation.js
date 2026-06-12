/**
 * Utility functions
 */
const utils = {
	/**
	 * Generate a unique ID.
	 *
	 * @param {string} base The base string to be used for the ID.
	 *
	 * @return {string} The resulting generated ID.
	 */
	generateID: (base) => {
		if (!base) {
			return String(Math.floor(Math.random() * 999));
		}

		const stringBase = String(base);

		return stringBase + Math.floor(Math.random() * 999);
	},
	/**
	 * Return boolen if element is focussed.
	 *
	 * @param {HTMLElement} element the element to check focus against.
	 *
	 * @return {boolean} The result of the focus check.
	 */
	focusIsInside(element) {
		if (!element) {
			return false;
		}
		return element?.contains(window.document.activeElement);
	},
};

/**
 * Converts burger nav back links to accessible buttons.
 *
 * @param {NodeList} links The nodelist of back links.
 *
 * @return {void}
 */
const convertBackLinksToButtons = (links) => {
	links.forEach((link) => {
		const parentElement = link.closest('li');
		const button = document.createElement('button');

		button.classList.add('back-button');
		button.setAttribute(
			'aria-label',
			`Close the ${link.innerHTML} sub menu`
		);
		button.innerHTML = link.innerHTML;

		parentElement.appendChild(button);

		link.remove();

		const parentDetails = button.closest('.is-style-menu-panel');

		if (!parentDetails) {
			return;
		}

		let parentDetailsId = parentDetails.getAttribute('id');

		if (!parentDetailsId) {
			parentDetailsId = utils.generateID('menu-panel-');
			parentDetails.setAttribute('id', parentDetailsId);
		}

		button.setAttribute('aria-controls', parentDetailsId);
	});
};

/**
 * Close a burger navigation sub panel and focus parent summary.
 *
 * @param {HTMLElement} menuPanel The panel to close.
 *
 * @return {void}
 */
const closePanelNavigation = (menuPanel) => {
	if (!menuPanel) {
		return;
	}

	const panelSummary = menuPanel.querySelector('summary');

	if (!panelSummary) {
		return;
	}

	panelSummary.focus();

	menuPanel.removeAttribute('open');
};

/**
 * Handle close button interaction.
 *
 * @param {Event} buttonEvent The interaction event.
 *
 * @return {void}
 */
const handleBackButtonInteract = (buttonEvent) => {
	buttonEvent.preventDefault();

	if (!buttonEvent) {
		return;
	}

	const parentPanel = buttonEvent.target.closest(
		'details.is-style-menu-panel'
	);

	if (!parentPanel) {
		return;
	}

	closePanelNavigation(parentPanel);
};

/**
 * Add focus to the first focusable element within the panel sub navigation.
 *
 * @param {Event} buttonEvent The interaction event.
 *
 * @return {void}
 */
const handleFocusFirstPanelItem = (buttonEvent) => {
	if (!buttonEvent) {
		return;
	}

	const parentPanel = buttonEvent.target.closest(
		'details.is-style-menu-panel'
	);

	if (!parentPanel) {
		return;
	}

	const scrollableContainer = parentPanel.closest('ul.navigation__burger');

	if (scrollableContainer) {
		scrollableContainer.scrollTop = 0;
	}

	const focusableElements = parentPanel.querySelectorAll(
		'a[href]:not([disabled]), button:not([disabled])'
	);

	if (!focusableElements?.length) {
		return;
	}

	setTimeout(() => {
		focusableElements[0].focus();
	}, 50);
};

/**
 * Handles various key presses related to the burger navigation.
 *
 * @param {Event}    e                    The key event.
 * @param {NodeList} burgerMenuPanelItems The burger navigation panels.
 *
 * @return {void}
 */
const handleKeyPress = (e, burgerMenuPanelItems) => {
	const burgerNavigation = document.querySelector(
		'ul.wp-block-navigation.navigation__burger'
	);

	if (e.key === 'Escape') {
		handleCloseSubLists(burgerNavigation);
	}

	if (e.key === 'Tab' && utils.focusIsInside(burgerNavigation)) {
		burgerMenuPanelItems.forEach((panel) => {
			const panelSubNav = panel.querySelector('.wp-block-list');
			if (!panelSubNav || !utils.focusIsInside(panelSubNav)) {
				return;
			}

			trapFocus(panelSubNav);
		});
	}
};

/**
 * Handles closing sub lists when no longer active.
 *
 * @param {HTMLElement} container The container element.
 *
 * @return {void}
 */
const handleCloseSubLists = (container) => {
	const openSubMenus = container.querySelectorAll('.wp-block-details[open]');
	if (!openSubMenus?.length) {
		return;
	}

	openSubMenus.forEach((openSubMenu) => {
		openSubMenu.removeAttribute('open');
	});
};

/**
 * A function to trap keyboard focus within an element
 *
 * @param {HTMLElement} element The element to trap focus within
 */
const trapFocus = (element) => {
	const focusableElements = element.querySelectorAll(
		'a[href]:not([disabled]), button:not([disabled]), textarea:not([disabled]), input[type="text"]:not([disabled]), input[type="radio"]:not([disabled]), input[type="checkbox"]:not([disabled]), select:not([disabled])'
	);

	if (!focusableElements?.length) {
		return;
	}

	const firstFocusableEl = focusableElements[0];
	const lastFocusableEl = focusableElements[focusableElements.length - 1];

	element.addEventListener('keydown', (e) => {
		if (e.key !== 'Tab') {
			return;
		}

		if (e.shiftKey && window.document.activeElement === firstFocusableEl) {
			lastFocusableEl.focus();
			e.preventDefault();
		} else if (
			!e.shiftKey &&
			window.document.activeElement === lastFocusableEl
		) {
			firstFocusableEl.focus();
			e.preventDefault();
		}
	});
};

window.addEventListener('DOMContentLoaded', () => {
	const burgerNavigation = document.querySelector('.navigation__burger');
	if (!burgerNavigation) {
		return;
	}

	const burgerNavigationCloseButton = burgerNavigation.querySelector(
		'button.wp-block-navigation__responsive-container-close'
	);

	burgerNavigationCloseButton.addEventListener('click', () =>
		handleCloseSubLists(burgerNavigation)
	);

	const burgerMenuPanelItems = burgerNavigation.querySelectorAll(
		'details.is-style-menu-panel'
	);

	if (!burgerMenuPanelItems?.length) {
		return;
	}

	const burgerMenuSlideBackLinks = burgerNavigation.querySelectorAll(
		'details.is-style-menu-panel li.is-style-menu-list-item-back > a'
	);

	convertBackLinksToButtons(burgerMenuSlideBackLinks);

	document.addEventListener('keyup', (event) =>
		handleKeyPress(event, burgerMenuPanelItems)
	);

	const burgerMenuBackButtons = burgerNavigation.querySelectorAll(
		'details.is-style-menu-panel button.back-button'
	);

	if (!burgerMenuBackButtons?.length) {
		return;
	}

	burgerMenuBackButtons.forEach((button) => {
		button.addEventListener('click', handleBackButtonInteract);
	});

	const burgerMenuPanelSummaries = burgerNavigation.querySelectorAll(
		'details.is-style-menu-panel > summary'
	);

	if (!burgerMenuPanelSummaries?.length) {
		return;
	}

	burgerMenuPanelSummaries.forEach((summary) => {
		summary.addEventListener('click', handleFocusFirstPanelItem);
	});
});
