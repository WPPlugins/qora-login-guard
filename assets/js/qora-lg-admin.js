document.addEventListener('DOMContentLoaded', function () {
	// Social Login provider toggles & setup guide modal
	document.querySelectorAll('.qora-lg-social-toggle').forEach(function (cb) {
		cb.addEventListener('change', function () {
			document.querySelectorAll('.qora-lg-social-fields-' + cb.dataset.provider).forEach(function (row) {
				row.style.display = cb.checked ? '' : 'none';
			});
		});
	});

	const modal = document.getElementById('qora-lg-guide-modal');
	const body = document.getElementById('qora-lg-guide-body');
	const closeBtn = document.getElementById('qora-lg-guide-close');
	if (modal && body) {
		document.querySelectorAll('.qora-lg-open-guide').forEach(function (btn) {
			btn.addEventListener('click', function () {
				const src = document.getElementById('qora-lg-guide-content-' + btn.dataset.provider);
				if (!src) return;
				body.innerHTML = src.innerHTML;
				modal.style.display = 'flex';
			});
		});
		const closeModal = function () {
			modal.style.display = 'none';
		};
		if (closeBtn) closeBtn.addEventListener('click', closeModal);
		modal.addEventListener('click', function (e) {
			if (e.target === modal) closeModal();
		});
		document.addEventListener('keydown', function (e) {
			if (e.key === 'Escape') closeModal();
		});
	}

	// Brute Force / Country Blocking rows & search
	const en = document.getElementById('qora_lg_country_en');
	const prov = document.getElementById('qora_lg_country_prov');
	const search = document.getElementById('qora_lg_country_search');
	const syncRows = function () {
		const show = en && en.checked;
		const isCustom = prov && prov.value === 'custom';
		document.querySelectorAll('.qora-lg-country-row').forEach(function (r) {
			if (r.classList.contains('qora-lg-country-custom')) {
				r.style.display = (show && isCustom) ? '' : 'none';
			} else {
				r.style.display = show ? '' : 'none';
			}
		});
	};
	if (en) en.addEventListener('change', syncRows);
	if (prov) prov.addEventListener('change', syncRows);
	if (search) {
		search.addEventListener('input', function () {
			const q = search.value.trim().toLowerCase();
			document.querySelectorAll('.qora-lg-country-item').forEach(function (item) {
				item.style.display = (!q || item.dataset.name.indexOf(q) !== -1) ? 'block' : 'none';
			});
		});
	}

	// Bots / CAPTCHA engine switcher
	const sel = document.getElementById('qora_lg_captcha_type');
	if (sel) {
		const toggle = function () {
			const v = sel.value;
			document.querySelectorAll('.qora-lg-cap-google').forEach(function (el) { el.style.display = (v === 'google') ? '' : 'none'; });
			document.querySelectorAll('.qora-lg-cap-math').forEach(function (el) { el.style.display = (v === 'math') ? '' : 'none'; });
			document.querySelectorAll('.qora-lg-cap-keys').forEach(function (el) { el.style.display = (v === 'google' || v === 'hcaptcha' || v === 'turnstile') ? '' : 'none'; });
			document.querySelectorAll('.qora-lg-key-link').forEach(function (el) { el.style.display = (el.dataset.for === v) ? '' : 'none'; });
			document.querySelectorAll('.qora-lg-cap-active').forEach(function (el) { el.style.display = (v !== 'disabled') ? '' : 'none'; });
		};
		sel.addEventListener('change', toggle);
		toggle();
	}

	// Dashboard widget search filter
	const dashInput = document.getElementById('qora_lg_dash_filter');
	if (dashInput) {
		dashInput.addEventListener('input', function () {
			const q = dashInput.value.trim().toLowerCase();
			document.querySelectorAll('.qora-lg-dash-item').forEach(function (item) {
				item.style.display = (!q || item.dataset.search.indexOf(q) !== -1) ? 'flex' : 'none';
			});
		});
	}
});
