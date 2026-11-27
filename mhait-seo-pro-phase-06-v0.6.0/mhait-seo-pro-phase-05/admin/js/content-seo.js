(function () {
	'use strict';
	function init() {
		var title = document.getElementById('mhait-seo-title');
		var description = document.getElementById('mhait-seo-description');
		var focus = document.getElementById('mhait-seo-focus');
		var previewTitle = document.querySelector('[data-preview-title]');
		var previewDescription = document.querySelector('[data-preview-description]');
		var checks = document.querySelector('[data-seo-checks]');
		if (!title || !description || !checks) return;
		function update() {
			var titleValue = title.value.trim();
			var descValue = description.value.trim();
			if (previewTitle) previewTitle.textContent = titleValue || title.getAttribute('placeholder') || '';
			if (previewDescription) previewDescription.textContent = descValue || description.getAttribute('placeholder') || '';
			document.querySelectorAll('[data-count-for]').forEach(function (node) {
				var field = document.getElementById(node.getAttribute('data-count-for'));
				if (field) node.textContent = field.value.length;
			});
			var keyword = focus ? focus.value.trim().toLowerCase() : '';
			var items = [];
			items.push([titleValue.length >= 30 && titleValue.length <= 60, 'SEO title length: ' + titleValue.length + ' characters (aim for 30–60).']);
			items.push([descValue.length >= 70 && descValue.length <= 160, 'Meta description length: ' + descValue.length + ' characters (aim for 70–160).']);
			if (keyword) {
				items.push([titleValue.toLowerCase().indexOf(keyword) !== -1, 'Focus keyphrase in SEO title.']);
				items.push([descValue.toLowerCase().indexOf(keyword) !== -1, 'Focus keyphrase in meta description.']);
			} else {
				items.push([false, 'Add a focus keyphrase to enable keyphrase checks.']);
			}
			checks.innerHTML = '';
			items.forEach(function (item) {
				var li = document.createElement('li');
				li.className = item[0] ? 'is-good' : 'is-warn';
				li.textContent = (item[0] ? '✓ ' : '• ') + item[1];
				checks.appendChild(li);
			});
		}
		[title, description, focus].forEach(function (field) {
			if (field) field.addEventListener('input', update);
		});
		update();
	}
	if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init);
	else init();
}());