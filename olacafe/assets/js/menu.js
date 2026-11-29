/* Меню: живой поиск, фильтры, сортировка и пагинация без перезагрузки страницы (AJAX #3) */
(function () {
  const grid = $('menuGrid'), pager = $('menuPager'), count = $('menuCount'), empty = $('menuEmpty');
  const state = { q: $('searchInput').value, cat: $('catInput').value || 'all', price: $('priceSel').value, sort: $('sortSel').value, page: +(new URLSearchParams(location.search).get('page')) || 1 };
  let seq = 0;

  async function load() {
    const my = ++seq;
    grid.innerHTML = '<div class="loading-text">Загрузка меню…</div>'; empty.classList.remove('show'); pager.innerHTML = '';
    const qs = new URLSearchParams({ q: state.q, cat: state.cat, price: state.price, sort: state.sort, page: state.page });
    try {
      const r = await api('api/menu.php?' + qs);
      if (my !== seq) return;                                   // устаревший ответ — игнорируем
      state.page = r.page;
      count.textContent = `Найдено блюд: ${r.total}`;
      grid.innerHTML = r.items.map(d => dishCardHTML(d, d.in_cart)).join('');
      empty.classList.toggle('show', r.items.length === 0);
      pager.innerHTML = r.pages > 1 ? `<nav class="pager">${Array.from({ length: r.pages }, (_, i) => `<a href="#" class="pg ${i + 1 === r.page ? 'active' : ''}" data-page="${i + 1}">${i + 1}</a>`).join('')}</nav>` : '';
      if (window.I18N) I18N.apply();
      const keep = Object.entries({ q: state.q, cat: state.cat === 'all' ? '' : state.cat, price: state.price, sort: state.sort, page: state.page > 1 ? state.page : '' }).filter(([, v]) => v !== '');
      history.replaceState(null, '', keep.length ? '?' + new URLSearchParams(keep) : location.pathname);
    } catch (e) {
      if (my !== seq) return;
      grid.innerHTML = `<div class="info-box red">Не удалось загрузить меню: ${esc(e.message)} <a class="lnk" href="#" id="retry">Повторить</a></div>`;
      $('retry').onclick = ev => { ev.preventDefault(); load(); };
    }
  }

  $('menuFilters').addEventListener('submit', e => { e.preventDefault(); });
  $('searchInput').addEventListener('input', debounce(() => { state.q = $('searchInput').value.trim(); state.page = 1; load(); }));
  $('priceSel').addEventListener('change', () => { state.price = $('priceSel').value; state.page = 1; load(); });
  $('sortSel').addEventListener('change', () => { state.sort = $('sortSel').value; state.page = 1; load(); });
  $('catTabs').addEventListener('click', e => {
    const b = e.target.closest('[data-cat]'); if (!b) return;
    state.cat = b.dataset.cat; state.page = 1;
    document.querySelectorAll('#catTabs .cat-btn').forEach(x => x.classList.toggle('active', x === b));
    load();
  });
  pager.addEventListener('click', e => { const a = e.target.closest('[data-page]'); if (!a) return; e.preventDefault(); state.page = +a.dataset.page; load(); window.scrollTo({ top: 0, behavior: 'smooth' }); });
  // пагинация, отрисованная сервером (без JS — обычные ссылки) тоже работает через AJAX
  pager.addEventListener('click', e => { const a = e.target.closest('a.pg[href^="?"]'); if (!a) return; e.preventDefault(); state.page = +new URLSearchParams(a.getAttribute('href')).get('page') || 1; load(); });
})();
