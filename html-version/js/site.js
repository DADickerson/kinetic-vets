/* Kinetic Vets - small helpers (loaded after UIkit) */
(function () {
	'use strict';
	document.addEventListener('DOMContentLoaded', function () {
		// Close the phone menu when one of its links is tapped, then scroll to the section.
		var menu = document.getElementById('offcanvas-push');
		if (menu && window.UIkit) {
			menu.querySelectorAll('a[href*="#"]').forEach(function (a) {
				a.addEventListener('click', function (e) {
					var hash = a.getAttribute('href').split('#')[1];
					var target = hash && document.getElementById(hash);
					UIkit.offcanvas(menu).hide();
					if (target) {
						e.preventDefault();
						setTimeout(function () { target.scrollIntoView({ behavior: 'smooth' }); history.replaceState(null, '', '#' + hash); }, 350);
					}
				});
			});
		}
	});
})();

/* Contact form demo (HTML version only).
   The form has no email service yet. While it still has data-demo, submitting
   shows a short note instead of going nowhere. Remove data-demo once action="" points
   at a real form service. */
(function () {
	'use strict';
	document.addEventListener('DOMContentLoaded', function () {
		document.querySelectorAll('form[data-demo]').forEach(function (form) {
			form.addEventListener('submit', function (e) {
				e.preventDefault();
				var note = form.querySelector('.form-note');
				if (note) { note.hidden = false; note.textContent = 'Thanks! This form is not connected yet. Please call (352) 553-2774.'; }
			});
		});
	});
})();
