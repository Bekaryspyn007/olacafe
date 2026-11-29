/* Клиентская валидация форм входа и регистрации + проверка занятости email (AJAX #2) */
const regForm = $('regForm');
if (regForm) {
  const emailCheck = debounce(async () => {
    const el = $('regEmail'), v = el.value.trim().toLowerCase();
    if (!V.email(v)) return;
    try { const r = await api('api/check_email.php?email=' + encodeURIComponent(v), { silent: true }); if (!r.available) V.err(el, 'Этот email уже зарегистрирован'); else V.clear(el); } catch (e) { /* сервер проверит при отправке */ }
  }, 450);
  $('regEmail').addEventListener('input', emailCheck);
  regForm.addEventListener('submit', e => {
    const ok = V.run({
      regFirst:   v => !v ? 'Введите имя' : v.length < 2 ? 'Имя слишком короткое' : '',
      regLast:    v => !v ? 'Введите фамилию' : v.length < 2 ? 'Фамилия слишком короткая' : '',
      regEmail:   v => !v ? 'Введите email' : !V.email(v) ? 'Введите корректный email, например name@mail.com' : '',
      regPass:    v => !v ? 'Введите пароль' : v.length < 6 ? 'Пароль должен быть не короче 6 символов' : '',
      regConfirm: v => v !== $('regPass').value ? 'Пароли не совпадают' : '',
      regPhone:   v => v && !V.phone(v) ? 'Неверный номер телефона' : '',
      regDob:     v => v && v > dayStr() ? 'Дата рождения не может быть в будущем' : '',
    });
    if (!ok) e.preventDefault();
  });
}
const logForm = $('logForm');
if (logForm) logForm.addEventListener('submit', e => {
  const ok = V.run({
    logEmail: v => !v ? 'Введите email' : !V.email(v) ? 'Введите корректный email' : '',
    logPass:  v => !v ? 'Введите пароль' : '',
  });
  if (!ok) e.preventDefault();
});
