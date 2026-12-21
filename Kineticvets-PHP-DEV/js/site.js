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
