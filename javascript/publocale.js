/* Pub locale : tirage au sort pondéré de la bannière affichée, puis alternance.
   L'alternance s'arrête au survol ou au focus, et n'a pas lieu si « réduire les animations » est demandé. */
(function () {
	function tirer(bannieres, sauf) {
		var total = 0, i, p = [];
		for (i = 0; i < bannieres.length; i++) {
			p[i] = i === sauf ? 0 : Math.max(1, parseInt(bannieres[i].getAttribute('data-poids'), 10) || 1);
			total += p[i];
		}
		var r = Math.random() * total;
		for (i = 0; i < bannieres.length; i++) {
			r -= p[i];
			if (r < 0) { return i; }
		}
		return 0;
	}
	function init() {
		var calme = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		document.querySelectorAll('[data-publocale]').forEach(function (zone) {
			var b = zone.querySelectorAll('.publocale-zone__banniere');
			if (b.length < 2) { return; }
			var courant = 0, pause = false;
			function montrer(k) {
				for (var j = 0; j < b.length; j++) { b[j].hidden = j !== k; }
				courant = k;
			}
			montrer(tirer(b, -1));
			var delai = (parseInt(zone.getAttribute('data-rotation'), 10) || 0) * 1000;
			if (!delai || calme) { return; }
			zone.addEventListener('mouseenter', function () { pause = true; });
			zone.addEventListener('mouseleave', function () { pause = false; });
			zone.addEventListener('focusin', function () { pause = true; });
			zone.addEventListener('focusout', function () { pause = false; });
			setInterval(function () {
				if (!pause && !document.hidden) { montrer(tirer(b, courant)); }
			}, delai);
		});
	}
	if (document.readyState === 'loading') { document.addEventListener('DOMContentLoaded', init); } else { init(); }
})();
