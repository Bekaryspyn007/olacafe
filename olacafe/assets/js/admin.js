/* Админка: смена статусов без перезагрузки (AJAX), дашборд из api/stats.php, клиентская валидация форм */
document.addEventListener('change', async e => {
  const sel = e.target.closest('[data-status-type]'); if (!sel) return;
  const prev = sel.dataset.prev ?? [...sel.options].find(o => o.defaultSelected)?.value;
  if (sel.value === 'cancelled' && !confirm('Отменить? Это действие повлияет на оплату и отчёты.')) { sel.value = prev; return; }
  sel.disabled = true;
  try {
    const r = await api('api/admin_status.php', { body: { type: sel.dataset.statusType, id: +sel.dataset.id, status: sel.value } });
    sel.dataset.prev = sel.value; sel.className = `status-select status-${sel.value}`; toast(`Статус: ${r.label}`, 'ok');
  } catch (err) { sel.value = prev; toast(err.message, 'err'); } finally { sel.disabled = false; }
});

(async function dashboard() {
  const k = $('kpis'); if (!k) return;
  try {
    const r = await api('api/stats.php'), s = r.kpi;
    k.innerHTML = `<div class="stats-grid">
      <div class="stat-card"><div class="stat-num">${money(s.today)}</div><div class="stat-label">Выручка сегодня</div></div>
      <div class="stat-card"><div class="stat-num">${money(s.net30)}</div><div class="stat-label">Чистая за 30 дн.</div></div>
      <div class="stat-card"><div class="stat-num">${s.orders}</div><div class="stat-label">Заказов всего</div></div>
      <div class="stat-card"><div class="stat-num">${s.new_res}</div><div class="stat-label">Новых броней</div></div>
      <div class="stat-card"><div class="stat-num">${s.users}</div><div class="stat-label">Пользователей</div></div></div>
      <div class="rep-note">За 30 дней: выручка ${money(s.gross30)} − возвраты ${money(s.refunded30)}</div>`;
    const max = Math.max(1, ...r.days.map(d => d.revenue));
    $('chart').innerHTML = r.days.length ? r.days.map(d => `<div class="bar-col" title="${esc(d.day)}: ${money(d.revenue)}, заказов ${d.orders}, ср. чек ${money(d.avg)}"><div class="bar" style="height:${Math.max(4, d.revenue / max * 100)}%"></div><span>${esc(d.day.slice(5))}</span></div>`).join('') : '<div class="info-box">Нет заказов за период.</div>';
  } catch (e) { k.innerHTML = `<div class="info-box red">Не удалось загрузить сводку: ${esc(e.message)}</div>`; }
})();

const dishForm = $('dishForm');
if (dishForm) dishForm.addEventListener('submit', e => {
  const ok = V.run({
    dfName:  v => !v ? 'Введите название' : '',
    dfCat:   v => !v ? 'Выберите категорию' : '',
    dfPrice: v => !/^\d+$/.test(v) || +v < 1 ? 'Цена — целое число больше 0' : '',
    dfPhoto: (v, el) => el.files[0] && el.files[0].size > 2 * 1024 * 1024 ? 'Файл больше 2 МБ' : '',
  });
  if (!ok) e.preventDefault();
});
const retForm = $('retForm');
if (retForm) retForm.addEventListener('submit', e => {
  const ok = V.run({
    rtOrder:  v => !/^\d+$/.test(v) ? 'Укажите номер заказа' : '',
    rtAmount: v => !/^\d+$/.test(v) || +v < 1 ? 'Сумма — целое число больше 0' : '',
    rtReason: v => !v ? 'Укажите причину' : '',
  });
  if (!ok) e.preventDefault();
});
