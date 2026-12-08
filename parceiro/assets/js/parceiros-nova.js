(function () {
	'use strict';

	function validEmail(value) {
		return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(value).toLowerCase());
	}

	function validPhone(value) {
		return /^\((?:[14689][1-9]|2[12478]|3[1234578]|5[1345]|7[134579])\) (?:[2-8]|9[1-9])[0-9]{3}-[0-9]{4}$/.test(value);
	}

	function maskPhone(value) {
		var digits = String(value).replace(/\D/g, '').slice(0, 11);
		if (!digits) {
			return '';
		}
		if (digits.length < 2) {
			return '(' + digits;
		}
		var ddd = digits.slice(0, 2);
		var rest = digits.slice(2);
		if (!rest) {
			return '(' + ddd;
		}
		if (digits.length > 10) {
			return '(' + ddd + ') ' + rest.slice(0, 5) + (rest.length > 5 ? '-' + rest.slice(5, 9) : '');
		}
		return '(' + ddd + ') ' + rest.slice(0, 4) + (rest.length > 4 ? '-' + rest.slice(4, 8) : '');
	}

	function showMsg(msg, ok, text) {
		msg.className = 'uj-form__msg uj-form__msg--' + (ok ? 'success' : 'error');
		msg.textContent = text;
	}

	document.querySelectorAll('[data-ujpn-form]').forEach(function (form) {
		var tel = form.querySelector('[name="tel"]');
		if (tel) {
			tel.addEventListener('input', function () {
				tel.value = maskPhone(tel.value);
			});
		}

		form.addEventListener('submit', function (e) {
			e.preventDefault();

			var msg = form.querySelector('[data-ujpn-msg]');
			var submit = form.querySelector('[type="submit"]');
			var url = (window.ujpnConfig && ujpnConfig.ajaxUrl) || form.getAttribute('action') || '';
			if (!url) {
				return;
			}

			var email = (form.querySelector('[name="email"]') || {}).value || '';
			var phone = tel ? tel.value.trim() : '';
			if (!validEmail(email)) {
				showMsg(msg, false, 'E-mail inválido!');
				return;
			}
			if (phone && !validPhone(phone)) {
				showMsg(msg, false, 'Telefone inválido !');
				return;
			}

			var params = new URLSearchParams();
			params.set('action', 'ujpn_submit_form');
			params.set('name', (form.querySelector('[name="name"]') || {}).value || '');
			params.set('email', email);
			params.set('tel', phone);
			params.set('city', (form.querySelector('[name="city"]') || {}).value || '');
			var experience = form.querySelector('[name="has_experience"]:checked');
			params.set('has_experience', experience ? experience.value : '');
			var security = form.querySelector('[name="security"]');
			if (security) {
				params.set('security', security.value);
			}

			var original = submit ? submit.innerHTML : '';
			if (submit) {
				submit.disabled = true;
				submit.textContent = 'Enviando...';
			}

			fetch(url, {
				method: 'POST',
				credentials: 'same-origin',
				headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
				body: params.toString()
			})
				.then(function (res) { return res.text(); })
				.then(function (text) {
					var json = null;
					try {
						json = JSON.parse(text);
					} catch (err) {
						json = null;
					}
					var ok = json === 'ok' || (json && json.success);
					var note = json && json.data && json.data.message ? json.data.message : '';
					showMsg(msg, ok, note || (ok ? 'Solicitação enviada com sucesso!' : 'Ocorreu um erro. Por favor, tente novamente mais tarde.'));
					if (ok) {
						form.reset();
					}
				})
				.catch(function () {
					showMsg(msg, false, 'Ocorreu um erro. Por favor, tente novamente mais tarde.');
				})
				.finally(function () {
					if (submit) {
						submit.disabled = false;
						submit.innerHTML = original;
					}
				});
		});
	});

	document.querySelectorAll('[data-ujpn-deps]').forEach(function (root) {
		var count = parseInt(root.getAttribute('data-count'), 10) || 0;
		if (count < 2 || typeof window.Swiper !== 'function') {
			return;
		}

		var swiper = root.querySelector('.swiper');
		if (!swiper) {
			return;
		}

		new window.Swiper(swiper, {
			slidesPerView: 1,
			spaceBetween: 22,
			speed: 450,
			watchOverflow: true,
			grabCursor: true,
			navigation: {
				prevEl: root.querySelector('[data-ujpn-dep-prev]'),
				nextEl: root.querySelector('[data-ujpn-dep-next]')
			},
			breakpoints: {
				981: {
					slidesPerView: 3,
					spaceBetween: 22,
					enabled: count > 3
				}
			}
		});
	});

	document.querySelectorAll('[data-ujpn-play]').forEach(function (button) {
		button.addEventListener('click', function () {
			var box = button.closest('.uj-video');
			var url = box.getAttribute('data-video');
			if (!url) {
				return;
			}
			var id = '';
			var match = url.match(/(?:youtu\.be\/|youtube\.com\/(?:embed\/|shorts\/|live\/)|[?&]v=)([\w-]{6,})/);
			if (match) {
				id = match[1];
			}
			if (!id) {
				window.open(url, '_blank', 'noopener');
				return;
			}
			box.innerHTML = '<iframe src="https://www.youtube.com/embed/' + id + '?autoplay=1" title="Vídeo Unijorge" allow="autoplay; encrypted-media" allowfullscreen></iframe>';
		});
	});
})();
