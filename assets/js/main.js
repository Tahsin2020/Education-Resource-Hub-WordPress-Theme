/**
 * Small progressive-enhancement script for the mobile navigation.
 */
(() => {
	'use strict';

	const menuButton = document.querySelector('.menu-toggle');
	const navigation = document.querySelector('#primary-navigation');

	if (!menuButton || !navigation) {
		return;
	}

	menuButton.addEventListener('click', () => {
		const isExpanded = menuButton.getAttribute('aria-expanded') === 'true';
		menuButton.setAttribute('aria-expanded', String(!isExpanded));
		navigation.classList.toggle('is-open', !isExpanded);
	});

	// Close the menu after a visitor follows a navigation link.
	navigation.querySelectorAll('a').forEach((link) => {
		link.addEventListener('click', () => {
			menuButton.setAttribute('aria-expanded', 'false');
			navigation.classList.remove('is-open');
		});
	});
})();
