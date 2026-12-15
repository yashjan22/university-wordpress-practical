(function () {
  const slides = Array.from(document.querySelectorAll('.hero-slide'));
  const dots = Array.from(document.querySelectorAll('.dot'));
  let current = 0;
  function showSlide(index) { current = (index + slides.length) % slides.length; slides.forEach((s, i) => s.classList.toggle('active', i === current)); dots.forEach((d, i) => d.classList.toggle('active', i === current)); }
  document.querySelector('.hero-arrow.prev')?.addEventListener('click', () => showSlide(current - 1));
  document.querySelector('.hero-arrow.next')?.addEventListener('click', () => showSlide(current + 1));
  dots.forEach((dot, i) => dot.addEventListener('click', () => showSlide(i)));
  setInterval(() => showSlide(current + 1), 6000);
  const toggle = document.querySelector('.menu-toggle'); const nav = document.querySelector('.main-nav');
  toggle?.addEventListener('click', () => { const open = nav.classList.toggle('open'); toggle.setAttribute('aria-expanded', String(open)); });
  nav?.querySelectorAll('a').forEach(link => link.addEventListener('click', () => { nav.classList.remove('open'); toggle?.setAttribute('aria-expanded', 'false'); }));
})();
