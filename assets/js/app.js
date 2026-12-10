/* ===== Движок презентации ===== */
(function () {
  const slides = [...document.querySelectorAll('.slide')];
  const stage = document.getElementById('stage');
  const menu = document.getElementById('menu');
  let cur = 0;

  function fit() {
    const vp = document.getElementById('viewport');
    const k = Math.min(vp.clientWidth / 1280, vp.clientHeight / 720) * 0.98;
    stage.style.transform = 'scale(' + k + ')';
  }

  function setTitle() {
    const d = slides[cur].dataset;
    document.title = I18N.lang === 'uz' ? d.titleUz : d.titleRu;
  }

  function go(n) {                       // n — номер слайда с 1
    cur = Math.max(0, Math.min(slides.length - 1, n - 1));
    slides.forEach((s, i) => s.classList.toggle('active', i === cur));
    document.getElementById('counter').textContent = (cur + 1) + ' / ' + slides.length;
    document.querySelector('#progress i').style.width = ((cur + 1) / slides.length * 100) + '%';
    document.querySelectorAll('#menu a').forEach(a => a.classList.toggle('cur', +a.dataset.go === cur + 1));
    history.replaceState(null, '', location.pathname + location.search + '#' + (cur + 1));
    setTitle();
    // Событие для слайдов: document.addEventListener('slidechange', e => e.detail.n)
    document.dispatchEvent(new CustomEvent('slidechange', { detail: { n: cur + 1, el: slides[cur] } }));
  }

  const next = () => go(cur + 2), prev = () => go(cur);
  const toggleMenu = () => { menu.hidden = !menu.hidden; };
  const fullscreen = () => document.fullscreenElement ? document.exitFullscreen() : document.documentElement.requestFullscreen();

  document.getElementById('btnNext').onclick = next;
  document.getElementById('btnPrev').onclick = prev;
  document.getElementById('btnMenu').onclick = toggleMenu;
  document.getElementById('btnFull').onclick = fullscreen;
  document.getElementById('lang').addEventListener('click', e => {
    const b = e.target.closest('[data-lang]'); if (b) I18N.set(b.dataset.lang);
  });
  menu.addEventListener('click', e => {
    const a = e.target.closest('a[data-go]');
    if (a) { e.preventDefault(); go(+a.dataset.go); menu.hidden = true; }
  });

  addEventListener('keydown', e => {
    if (e.target.matches('input,textarea,select')) return;
    if (['ArrowRight', 'PageDown', ' '].includes(e.key)) { e.preventDefault(); next(); }
    else if (['ArrowLeft', 'PageUp'].includes(e.key)) prev();
    else if (e.key === 'Home') go(1);
    else if (e.key === 'End') go(slides.length);
    else if (e.key === 'f' || e.key === 'F') fullscreen();
    else if (e.key === 'm' || e.key === 'M') toggleMenu();
    else if (e.key === 'l' || e.key === 'L') I18N.toggle();
    else if (e.key === 'Escape') menu.hidden = true;
  });

  document.addEventListener('langchange', setTitle);
  addEventListener('resize', fit);
  window.Presentation = { go, next, prev };   // API для интерактива в слайдах
  I18N.apply();
  fit();
  go(parseInt(location.hash.slice(1), 10) || 1);
})();
