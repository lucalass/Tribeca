// Bandeau d'appel : les chiffres défilent à l'arrivée à l'écran, puis au survol ou au clavier.
window.tb26Appel = () => {
	if (matchMedia('(prefers-reduced-motion:reduce)').matches) return;
	for (const a of document.querySelectorAll('.numero:not([data-pret])')) {
		a.dataset.pret = '';
		const lancer = () => { a.classList.remove('attente'); a.classList.add('roule'); };
		const dernier = [...a.querySelectorAll('.ch>span')].pop();
		dernier.addEventListener('animationend', () => a.classList.remove('roule'));
		a.addEventListener('pointerenter', (e) => e.pointerType === 'mouse' && lancer());
		a.addEventListener('focus', () => a.matches(':focus-visible') && lancer());
		a.classList.add('attente');
		new IntersectionObserver(([e], o) => { if (e.isIntersecting) { o.disconnect(); lancer(); } }, { threshold: 0.6 }).observe(a);
	}
};
window.tb26Appel();
