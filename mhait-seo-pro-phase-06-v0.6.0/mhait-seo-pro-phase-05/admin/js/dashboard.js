(function () {
	'use strict';

	var app = document.querySelector('[data-msp-app]');
	if (!app) {
		return;
	}

	var toggle = app.querySelector('[data-msp-theme-toggle]');
	var storageKey = 'mhait-seo-pro-admin-theme';

	function applyTheme(theme) {
		var isDark = theme === 'dark';
		app.setAttribute('data-theme', isDark ? 'dark' : 'light');

		if (toggle) {
			var icon = toggle.querySelector('.dashicons');
			if (icon) {
				icon.className = 'dashicons ' + (isDark ? 'dashicons-sun' : 'dashicons-moon');
			}
			toggle.setAttribute(
				'aria-label',
				isDark ? 'Switch to light mode' : 'Switch to dark mode'
			);
		}
	}

	var savedTheme = 'light';
	try {
		savedTheme = window.localStorage.getItem(storageKey) || 'light';
	} catch (error) {
		savedTheme = 'light';
	}
	applyTheme(savedTheme);

	if (toggle) {
		toggle.addEventListener('click', function () {
			var nextTheme = app.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
			applyTheme(nextTheme);
			try {
				window.localStorage.setItem(storageKey, nextTheme);
			} catch (error) {
				// Theme still works for the current page when storage is unavailable.
			}
		});
	}
}());
