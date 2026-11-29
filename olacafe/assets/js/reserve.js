/* Бронь: свободные слоты загружаются с сервера по дате и числу гостей (AJAX #5), клиентская валидация */
(function () {
  const grid = $('timeSlots'), dateEl = $('resDate'), guestsEl = $('resPeople'), hidden = $('resTimeView');
  let seq = 0;
  async function loadSlots() {
    const my = ++seq, d = dateEl.value, g = +guestsEl.value;
    if (!d || !(g >= 1 && g <= 20)) { grid.innerHTML = '<div class="loading-text">Укажите дату и число гостей</div>'; return; }
    grid.innerHTML = '<div class="loading-text">Проверяем свободные столы…</div>';
    try {
      const r = await api(`api/slots.php?date=${encodeURIComponent(d)}&guests=${g}`);
      if (my !== seq) return;
      const free = r.slots.filter(s => s.free);
      if (!free.length) { grid.innerHTML = '<div class="info-box">На этот день свободных мест нет — попробуйте другую дату.</div>'; hidden.value = ''; return; }
      if (hidden.value && !free.some(s => s.time === hidden.value)) hidden.value = '';
      grid.innerHTML = r.slots.map(s => `<button type="button" class="time-slot ${hidden.value === s.time ? 'active' : ''} ${s.free ? '' : 'off'}" ${s.free ? '' : 'disabled'} data-t="${s.time}">${s.time}</button>`).join('');
    } catch (e) { if (my === seq) grid.innerHTML = `<div class="info-box red">${esc(e.message)}</div>`; }
  }
  grid.addEventListener('click', ev => {
    const b = ev.target.closest('[data-t]'); if (!b) return;
    hidden.value = b.dataset.t; V.clear(hidden);
    grid.querySelectorAll('.time-slot').forEach(x => x.classList.toggle('active', x === b));
  });
  dateEl.addEventListener('change', loadSlots);
  guestsEl.addEventListener('input', debounce(loadSlots, 400));
  $('resForm').addEventListener('submit', e => {
    const ok = V.run({
      resName:     v => !v ? 'Введите имя' : v.length < 2 ? 'Имя слишком короткое' : '',
      resPhone:    v => !v ? 'Введите телефон' : !V.phone(v) ? 'Неверный номер телефона' : '',
      resDate:     v => !v ? 'Выберите дату' : v < dayStr() ? 'Дата не может быть в прошлом' : '',
      resPeople:   v => !/^\d+$/.test(v) || +v < 1 || +v > 20 ? 'Количество гостей — целое число от 1 до 20' : '',
      resTimeView: v => !v ? 'Выберите время' : V.past(dateEl.value, v) ? 'Это время уже прошло' : '',
      resComment:  v => v.length > 200 ? 'Комментарий не длиннее 200 символов' : '',
    });
    if (!ok) { e.preventDefault(); return; }
    const b = $('submitResBtn'); b.disabled = true; b.textContent = 'Отправка...';
  });
  loadSlots();
})();
