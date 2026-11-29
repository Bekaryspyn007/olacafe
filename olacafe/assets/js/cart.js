/* Корзина: изменение количества, комментарии, очистка — всё через AJAX, страница не перезагружается (AJAX #4) */
(function () {
  const wrap = $('cartContent');
  let st = window.CART_INIT;

  function render() {
    setCartBadge(st.count);
    $('clearCartBtn').style.display = st.lines.length ? '' : 'none';
    if (!st.lines.length) {
      wrap.innerHTML = `<div class="cart-empty"><div style="font-size:56px;opacity:.18">🛒</div><div style="font-family:'Cormorant Garamond',serif;font-size:24px;color:var(--muted)">Корзина пуста</div><div style="font-size:13px;color:var(--muted);margin-top:5px">Добавьте что-нибудь из меню</div><a class="btn btn-primary" style="margin-top:18px" href="${url('menu.php')}">Открыть меню</a></div>`;
      return;
    }
    const items = st.lines.map(c => `<div class="cart-item" data-id="${c.id}"><div class="cart-item-top">
        ${c.photo_url ? `<img class="cart-img" src="${esc(c.photo_url)}" alt=""/>` : `<div class="cart-placeholder">${esc(c.emoji || '🍽')}</div>`}
        <div><div class="cart-item-name">${esc(c.name)}</div><div class="cart-item-price">${money(c.sum)}</div></div>
        <div class="qty-ctrl"><button class="qty-btn" type="button" aria-label="Меньше" data-delta="-1">−</button><span class="qty-num">${c.qty}</span><button class="qty-btn" type="button" aria-label="Больше" data-delta="1">+</button></div></div>
        <div class="dish-comment-wrap"><input class="dish-comment-input" type="text" maxlength="80" placeholder="Без лука, больше соуса..." value="${esc(c.comment || '')}" aria-label="Комментарий к блюду"/></div></div>`).join('');
    const n = st.lines.reduce((s, c) => s + c.qty, 0);
    wrap.innerHTML = `<div class="cart-items">${items}</div><div class="divider"></div>
      <div class="total-row"><span class="total-label">Итого</span><span class="total-val">${money(st.total)}</span></div>
      <div class="total-row"><span class="total-label">Позиций</span><span style="font-size:13px;color:var(--muted)">${n} шт.</span></div>
      <a class="btn btn-primary btn-full" href="${url(st.logged ? 'order.php' : 'login.php')}">${st.logged ? 'Оформить заказ →' : 'Войти и оформить →'}</a><a class="btn btn-ghost" style="display:flex" href="${url('menu.php')}">← Продолжить выбор</a>`;
    if (window.I18N) I18N.apply();
  }
  async function send(body) {
    try { st = { ...st, ...(await api('api/cart.php', { body })) }; render(); } catch (e) { toast(e.message, 'err'); }
  }
  wrap.addEventListener('click', e => { const b = e.target.closest('[data-delta]'); if (b) send({ action: 'change', id: +b.closest('.cart-item').dataset.id, delta: +b.dataset.delta }); });
  wrap.addEventListener('input', debounce(e => { if (e.target.classList.contains('dish-comment-input')) api('api/cart.php', { body: { action: 'comment', id: +e.target.closest('.cart-item').dataset.id, comment: e.target.value }, silent: true }).catch(() => {}); }, 500));
  $('clearCartBtn').addEventListener('click', () => { if (confirm('Очистить корзину?')) send({ action: 'clear' }); });
  render();
})();
