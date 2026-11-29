document.querySelectorAll('#waiterBtns .waiter-btn').forEach(b => b.addEventListener('click', () => {
  document.querySelectorAll('#waiterBtns .waiter-btn').forEach(x => x.classList.remove('active'));
  b.classList.add('active'); $('waiterId').value = b.dataset.id; V.clear($('waiterId'));
}));
$('orderForm').addEventListener('submit', e => {
  const ok = V.run({
    tableId: v => v ? '' : 'Выберите стол',
    waiterId: v => v ? '' : 'Выберите официанта',
    orderComment: v => v.length > 200 ? 'Комментарий не длиннее 200 символов' : '',
  });
  if (!ok) { e.preventDefault(); return; }
  const b = $('submitOrderBtn'); b.disabled = true; b.textContent = 'Отправка...';
});
