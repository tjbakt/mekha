/* ===== Двуязычность: русский (ru) и узбекский, латиница (uz) =====
   Как пользоваться в слайде:
     разметка:  <h1 data-t="title">Заголовок</h1>
                <svg data-t-attr="aria-label:alt">…  (несколько атрибутов через ;)
     словарь:   I18N.add('s2', { ru:{title:'…'}, uz:{title:'…'} });
   Область (scope) определяется по ближайшему .slide (id="s2"); общие фразы — в области 'ui'.
   Если ключа нет в uz, показывается русский текст. */
(function () {
  const LANGS = ['ru', 'uz'];
  const store = {
    ui: {
      ru: { slide:'Слайд', ph_dev:'Слайд в разработке: создайте файл', menu:'Оглавление (M)', menu_h:'Оглавление',
            prev:'Назад (←)', next:'Вперёд (→)', full:'Во весь экран (F)', lang_h:'Язык / Til (L)', nav:'Управление презентацией' },
      uz: { slide:'Slayd', ph_dev:'Slayd ishlab chiqilmoqda: faylni yarating', menu:'Mundarija (M)', menu_h:'Mundarija',
            prev:'Orqaga (←)', next:'Oldinga (→)', full:'Butun ekran (F)', lang_h:'Til / Язык (L)', nav:'Taqdimotni boshqarish' }
    }
  };
  let lang = 'ru';
  try {
    const q = new URLSearchParams(location.search).get('lang');
    const s = localStorage.getItem('lang');
    lang = LANGS.includes(q) ? q : LANGS.includes(s) ? s : 'ru';
  } catch (e) {}

  const scopeOf = el => { const s = el.closest('.slide'); return s ? s.id : 'ui'; };
  function lookup(scope, key) {
    for (const sc of [scope, 'ui']) {
      const d = store[sc]; if (!d) continue;
      if (d[lang] && key in d[lang]) return d[lang][key];
      if (d.ru && key in d.ru) return d.ru[key];
    }
    return null;
  }
  function setText(el, v) { /[<&]/.test(v) ? (el.innerHTML = v) : (el.textContent = v); }

  function apply(root) {
    root = root || document;
    root.querySelectorAll('[data-t]').forEach(el => {
      const v = lookup(scopeOf(el), el.dataset.t); if (v !== null) setText(el, v);
    });
    root.querySelectorAll('[data-t-attr]').forEach(el => {
      el.dataset.tAttr.split(';').forEach(p => {
        const [a, k] = p.split(':').map(s => s.trim());
        const v = lookup(scopeOf(el), k); if (v !== null) el.setAttribute(a, v);
      });
    });
    root.querySelectorAll('[data-ru]').forEach(el => { const v = el.dataset[lang]; if (v) el.textContent = v; });
    document.documentElement.lang = lang === 'uz' ? 'uz-Latn' : 'ru';
    document.querySelectorAll('#lang [data-lang]').forEach(b => b.setAttribute('aria-pressed', b.dataset.lang === lang));
  }

  function set(l) {
    if (!LANGS.includes(l)) return;
    lang = l;
    try { localStorage.setItem('lang', l); } catch (e) {}
    apply();
    document.dispatchEvent(new CustomEvent('langchange', { detail: { lang: l } }));
  }

  window.I18N = {
    add(scope, dict) { store[scope] = dict; },       // регистрация словаря слайда
    t: (scope, key) => lookup(scope, key),
    set, apply,
    toggle() { set(lang === 'ru' ? 'uz' : 'ru'); },
    get lang() { return lang; }
  };
})();
