document.addEventListener('DOMContentLoaded', function () {
	'use strict';

	document.querySelectorAll('.rf-review__form').forEach(function (form) {
		form.addEventListener('submit', function (event) {
			var rating = form.querySelector('[name="rating"]');

			if (rating && !/^[1-5]$/.test(rating.value)) {
				event.preventDefault();
				rating.focus();
				rating.setCustomValidity('Wybierz ocenę od 1 do 5.');
				rating.reportValidity();
			}
		});

		var rating = form.querySelector('[name="rating"]');
		if (rating) {
			rating.addEventListener('change', function () {
				rating.setCustomValidity('');
			});
		}
	});
});
