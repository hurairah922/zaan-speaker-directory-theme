(function () {
	'use strict';

	var data = window.zaanSdtData || {};
	var grid = document.querySelector('[data-zaan-sdt-grid]');
	var filter = document.querySelector('[data-zaan-sdt-organization-filter]');
	var sort = document.querySelector('[data-zaan-sdt-speaker-sort]');
	var status = document.querySelector('[data-zaan-sdt-status]');
	var modal = document.querySelector('[data-zaan-sdt-modal]');
	var bookingForm = document.querySelector('[data-zaan-sdt-booking-form]');
	var bookingMessage = document.querySelector('[data-zaan-sdt-booking-message]');
	var bookingSpeakerId = document.querySelector('[data-zaan-sdt-speaker-id]');
	var modalTitle = document.querySelector('[data-zaan-sdt-modal-title]');

	function setStatus(message, tone) {
		if (!status) {
			return;
		}

		status.textContent = message || '';
		status.dataset.tone = tone || '';
	}

	function setBookingMessage(message, tone) {
		if (!bookingMessage) {
			return;
		}

		bookingMessage.textContent = message || '';
		bookingMessage.dataset.tone = tone || '';
	}

	function request(endpoint, options) {
		var headers = {
			'X-Zaan-SDT-Nonce': data.restNonce || ''
		};

		if (options && options.body) {
			headers['Content-Type'] = 'application/json';
		}

		return fetch((data.restUrl || '') + endpoint, Object.assign({}, options, { headers: headers }))
			.then(function (response) {
				return response.json().then(function (payload) {
					if (!response.ok) {
						throw payload;
					}

					return payload;
				});
			});
	}

	function refreshNonce() {
		return fetch((data.restUrl || '') + 'nonce', { method: 'GET' })
			.then(function (response) {
				return response.json().then(function (payload) {
					if (!response.ok || !payload.restNonce) {
						throw payload;
					}

					data.restNonce = payload.restNonce;
					window.zaanSdtData = data;

					return payload.restNonce;
				});
			});
	}

	function requestWithNonceRetry(endpoint, options) {
		return request(endpoint, options).catch(function (error) {
			if (!error || 'zaan_sdt_bad_nonce' !== error.code) {
				throw error;
			}

			return refreshNonce().then(function () {
				return request(endpoint, options);
			});
		});
	}

	function filterSpeakers() {
		if (!grid || !filter) {
			return;
		}

		var params = new URLSearchParams();
		if (filter.value) {
			params.set('organization', filter.value);
		}
		if (sort && sort.value) {
			params.set('sort', sort.value);
		}

		grid.classList.add('zaan-sdt-is-loading');
		setStatus(data.strings && data.strings.loading ? data.strings.loading : 'Loading speakers...', 'loading');

		requestWithNonceRetry('speakers?' + params.toString(), { method: 'GET' })
			.then(function (payload) {
				grid.innerHTML = payload.html || '';
				setStatus(payload.count ? '' : 'No speakers matched this organization.', payload.count ? '' : 'empty');
			})
			.catch(function () {
				setStatus(data.strings && data.strings.filterError ? data.strings.filterError : 'Speakers could not be loaded.', 'error');
			})
			.finally(function () {
				grid.classList.remove('zaan-sdt-is-loading');
			});
	}

	function openModal(button) {
		if (!modal || !bookingSpeakerId || !modalTitle || !bookingForm) {
			return;
		}

		var speakerName = button.getAttribute('data-speaker-name') || 'Speaker';
		bookingSpeakerId.value = button.getAttribute('data-speaker-id') || '';
		modalTitle.textContent = 'Book a Meeting with ' + speakerName;
		setBookingMessage('', '');
		bookingForm.reset();
		bookingSpeakerId.value = button.getAttribute('data-speaker-id') || '';
		modal.hidden = false;
		document.documentElement.classList.add('zaan-sdt-modal-open');
		bookingForm.querySelector('input[name="visitor_name"]').focus();
	}

	function closeModal() {
		if (!modal) {
			return;
		}

		modal.hidden = true;
		document.documentElement.classList.remove('zaan-sdt-modal-open');
	}

	function submitBooking(event) {
		event.preventDefault();

		var button = bookingForm.querySelector('button[type="submit"]');
		var formData = new FormData(bookingForm);
		var payload = {
			speaker_id: formData.get('speaker_id'),
			visitor_name: formData.get('visitor_name'),
			visitor_email: formData.get('visitor_email')
		};

		button.disabled = true;
		setBookingMessage(data.strings && data.strings.bookingSending ? data.strings.bookingSending : 'Submitting request...', 'loading');

		requestWithNonceRetry('bookings', {
			method: 'POST',
			body: JSON.stringify(payload)
		})
			.then(function (response) {
				bookingForm.reset();
				setBookingMessage(response.message || 'Your meeting request has been received.', 'success');
			})
			.catch(function (error) {
				var message = error && error.message ? error.message : (data.strings && data.strings.bookingError ? data.strings.bookingError : 'Your request could not be submitted.');
				setBookingMessage(message, 'error');
			})
			.finally(function () {
				button.disabled = false;
			});
	}

	if (filter) {
		filter.addEventListener('change', filterSpeakers);
	}

	if (sort) {
		sort.addEventListener('change', filterSpeakers);
	}

	document.addEventListener('click', function (event) {
		var bookButton = event.target.closest('[data-zaan-sdt-book-speaker]');
		var closeButton = event.target.closest('[data-zaan-sdt-modal-close]');

		if (bookButton) {
			openModal(bookButton);
		}

		if (closeButton) {
			closeModal();
		}
	});

	document.addEventListener('keydown', function (event) {
		if ('Escape' === event.key) {
			closeModal();
		}
	});

	if (bookingForm) {
		bookingForm.addEventListener('submit', submitBooking);
	}
}());
