/* Noor Clinic: mobile menu, click-to-load map, appointment form guards. No dependencies. */
(function () {
	'use strict';

	// Mobile menu toggle.
	var toggle = document.querySelector('[data-noor-menu-toggle]');
	var menu = document.getElementById('site-menu');
	if (toggle && menu) {
		toggle.addEventListener('click', function () {
			var open = menu.classList.toggle('is-open');
			toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
		});
		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && menu.classList.contains('is-open')) {
				menu.classList.remove('is-open');
				toggle.setAttribute('aria-expanded', 'false');
				toggle.focus();
			}
		});
	}

	// The map is requested from Google only after the visitor asks for it.
	document.querySelectorAll('[data-noor-map]').forEach(function (box) {
		var button = box.querySelector('[data-noor-map-load]');
		if (!button) {
			return;
		}
		button.addEventListener('click', function () {
			var frame = document.createElement('iframe');
			frame.src = box.getAttribute('data-noor-map');
			frame.title = 'Map showing the clinic location';
			frame.loading = 'lazy';
			frame.referrerPolicy = 'no-referrer-when-downgrade';
			box.textContent = '';
			box.classList.add('is-loaded');
			box.appendChild(frame);
		});
	});

	// Appointment form: record time on page, stop double submissions, focus the result.
	var loadedAt = Date.now();
	document.querySelectorAll('[data-noor-form]').forEach(function (form) {
		var sent = false;
		form.addEventListener('submit', function (event) {
			if (sent) {
				event.preventDefault();
				return;
			}
			sent = true;
			var elapsed = form.querySelector('[data-noor-elapsed]');
			if (elapsed) {
				elapsed.value = String(Math.max(1, Math.round((Date.now() - loadedAt) / 1000)));
			}
			var button = form.querySelector('button[type="submit"]');
			if (button) {
				// Disable after the browser has collected the form data.
				setTimeout(function () {
					button.disabled = true;
				}, 0);
			}
		});
		var invalid = form.querySelector('[aria-invalid="true"]');
		if (invalid) {
			invalid.focus();
		}
	});
	var success = document.querySelector('.noor-form__success');
	if (success) {
		success.focus();
	}
})();
