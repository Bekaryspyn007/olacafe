$('editBtn').onclick = () => $('editForm').classList.toggle('hidden');
$('passBtn').onclick = () => $('passForm').classList.toggle('hidden');
$('editForm').addEventListener('submit', e => {
  const ok = V.run({
    efFirst: v => v.length < 2 ? 'Имя: минимум 2 символа' : '',
    efLast:  v => v.length < 2 ? 'Фамилия: минимум 2 символа' : '',
    efPhone: v => v && !V.phone(v) ? 'Неверный номер телефона' : '',
    efDob:   v => v && v > dayStr() ? 'Дата рождения не может быть в будущем' : '',
  });
  if (!ok) e.preventDefault();
});
$('passForm').addEventListener('submit', e => {
  const ok = V.run({
    pfCur:  v => v ? '' : 'Введите текущий пароль',
    pfNew:  v => v.length < 6 ? 'Минимум 6 символов' : '',
    pfConf: v => v !== $('pfNew').value ? 'Пароли не совпадают' : '',
  });
  if (!ok) e.preventDefault();
});
