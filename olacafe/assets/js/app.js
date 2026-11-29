/* Общие помощники: DOM, форматирование, toast, индикатор загрузки, fetch-обёртка, клиентская валидация */
const $   = id => document.getElementById(id);
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const money = n => Number(n).toLocaleString('ru').replace(/\u00a0/g, ' ') + ' ₸';
const url = p => (window.APP.base || '') + '/' + p.replace(/^\//, '');
const mins = t => { const [h, m] = String(t).split(':'); return (+h || 0) * 60 + (+m || 0); };
const dayStr = () => { const d = new Date(); return new Date(d - d.getTimezoneOffset() * 6e4).toISOString().slice(0, 10); };

/* Индикатор загрузки (счётчик, чтобы параллельные запросы не гасили его раньше времени) */
let _loads = 0;
function loading(on) { _loads = Math.max(0, _loads + (on ? 1 : -1)); const l = $('loader'); if (l) l.classList.toggle('show', _loads > 0); }

let _tt;
function toast(msg, type = '') {
  const el = $('toast'); if (!el) return;
  el.textContent = msg; el.className = `toast show ${type}`;
  clearTimeout(_tt); _tt = setTimeout(() => el.className = 'toast', 2800);
}

/* fetch + JSON. Бросает Error с понятным текстом при ошибке сети/сервера. */
async function api(path, { method = 'GET', body = null, silent = false } = {}) {
  if (!silent) loading(true);
  try {
    const opt = { method, credentials: 'same-origin', headers: { Accept: 'application/json', 'X-CSRF-Token': window.APP.csrf } };
    if (body) { opt.method = 'POST'; opt.headers['Content-Type'] = 'application/json'; opt.body = JSON.stringify(body); }
    let r; try { r = await fetch(url(path), opt); } catch (e) { throw new Error('Нет соединения с сервером'); }
    let data = null; try { data = await r.json(); } catch (e) { /* не JSON */ }
    if (r.status === 401) { location.href = url('login.php'); throw new Error('Войдите в аккаунт'); }
    if (!r.ok || !data || data.ok === false) throw new Error((data && data.error) || `Ошибка сервера (${r.status})`);
    return data;
  } finally { if (!silent) loading(false); }
}

function setCartBadge(n) { document.querySelectorAll('.cart-count').forEach(b => { b.textContent = n; b.classList.toggle('show', n > 0); }); }
const debounce = (fn, ms = 300) => { let t; return (...a) => { clearTimeout(t); t = setTimeout(() => fn(...a), ms); }; };

/* ---------- Клиентская валидация (сервер проверяет всё то же самое повторно) ---------- */
const V = {
  email: s => /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/.test(s),
  phone: s => /^\+?[0-9\s()-]{7,16}$/.test(s),
  past: (d, t) => !!(d && t) && d === dayStr() && mins(t) <= new Date().getHours() * 60 + new Date().getMinutes(),
  clear(el) { el.classList.remove('invalid'); const box = el.closest('.form-sec') || el.parentNode; const e = box.querySelector('.field-err'); if (e) e.remove(); },
  err(el, msg) { V.clear(el); el.classList.add('invalid'); const d = document.createElement('div'); d.className = 'field-err'; d.textContent = '⚠ ' + msg; (el.closest('.form-sec') || el.parentNode).appendChild(d); },
  run(rules) {
    let ok = true, first = null;
    for (const id in rules) {
      const el = $(id); if (!el) continue;
      const v = el.type === 'password' ? el.value : String(el.value).trim();
      const m = rules[id](v, el);
      if (m) { V.err(el, m); ok = false; first = first || el; } else V.clear(el);
    }
    if (first && first.focus) first.focus();
    return ok;
  },
};
document.addEventListener('input', e => { if (e.target.classList && e.target.classList.contains('invalid')) V.clear(e.target); });

/* Подтверждение опасных действий: <form data-confirm="Удалить?"> */
document.addEventListener('submit', e => {
  const msg = e.target.dataset && e.target.dataset.confirm;
  if (msg && !confirm(msg)) e.preventDefault();
});

/* Карточка блюда (используется меню и админкой) */
function dishCardHTML(d, inCart = 0) {
  const pic = d.photo_url ? `<img class="dish-img" src="${esc(d.photo_url)}" alt="${esc(d.name)}" loading="lazy"/>` : `<div class="dish-placeholder">${esc(d.emoji || '🍽')}</div>`;
  const rating = d.reviews > 0 ? `<span class="dish-rate" title="${d.reviews} отзывов">★ ${esc(d.rating)}</span>` : '';
  return `<article class="dish-card" data-id="${d.id}">${pic}${inCart ? `<span class="in-cart-badge show">× ${inCart}</span>` : ''}
    <div class="dish-body"><span class="dish-cat">${esc(d.category_name)}</span> ${rating}
      <div class="dish-name">${esc(d.name)}</div><div class="dish-desc">${esc(d.description || '')}</div>
      <div class="dish-meta"><div><div class="dish-price">${money(d.price)}</div><div class="dish-weight">${esc(d.weight || '')}</div></div>
      <button class="dish-add ${inCart ? 'in-cart' : ''}" type="button" aria-label="Добавить в корзину" data-add="${d.id}">+</button></div>
      <a class="dish-more" href="${url('dish.php?id=' + d.id)}">Подробнее →</a></div></article>`;
}

/* Добавление в корзину без перезагрузки (AJAX #1) — работает на любой странице с кнопкой [data-add] */
document.addEventListener('click', async e => {
  const b = e.target.closest('[data-add]'); if (!b) return;
  e.preventDefault(); e.stopPropagation();
  b.disabled = true;
  try {
    const r = await api('api/cart.php', { body: { action: 'add', id: +b.dataset.add } });
    setCartBadge(r.count); toast(`${r.name} — добавлено`, 'ok'); b.classList.add('in-cart');
    document.dispatchEvent(new CustomEvent('cart:changed', { detail: r }));
  } catch (err) { toast(err.message, 'err'); } finally { b.disabled = false; }
});
document.addEventListener('click', e => { const c = e.target.closest('.dish-card'); if (c && !e.target.closest('a,button')) location.href = url('dish.php?id=' + c.dataset.id); });
