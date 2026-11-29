
const I18N = (() => {
  const en = {
    'Главная':'Home','Меню':'Menu','Бронь':'Reserve','Бронь стола':'Reserve a table','О нас':'About us','Мой кабинет':'My account','Кабинет':'Account','Админ':'Admin','Корзина':'Cart','Войти':'Log in','Выйти':'Log out','Регистрация':'Sign up','Навигация':'Navigation','Контакты':'Contacts','Конфиденциальность':'Privacy','Условия':'Terms','Авторская грузинская кухня в Алматы. Рецепты, которые передаются из поколения в поколение.':'Authentic Georgian cuisine in Almaty. Recipes passed down through generations.','когда любовь становится вкусом':'where love becomes flavour','Авторская кухня · Алматы':'Authentic cuisine · Almaty','С любовью.':'Made with love.','Рецепты, которые передаются из поколения в поколение.':'Recipes passed down through generations.','Открыть меню':'View menu','Забронировать стол':'Reserve a table','Горячие блюда':'Hot dishes','Хачапури, хинкали, шашлык':'Khachapuri, khinkali, shashlik','Грузинские вина':'Georgian wines','Саперави и другие':'Saperavi and more','Бронь столика':'Table reservation','Выберите дату и время':'Choose date and time','Заказ и оплата':'Order and payment','Любимое гостей':'Guest favourites','Популярные':'Popular','блюда':'dishes','Всё меню':'Full menu','Просто и быстро':'Simple and quick','Как это':'How it','работает':'works','Войдите в аккаунт':'Log in to your account','Выберите блюда':'Choose dishes','Получите подтверждение':'Get confirmation','Проголодались?':'Feeling hungry?','С возвращением':'Welcome back','Войдите, чтобы заказывать и бронировать столы.':'Log in to order and reserve tables.','Пароль':'Password','Нет аккаунта?':'No account?','Зарегистрироваться':'Sign up','Демо-доступ':'Demo access','Гость:':'Guest:','Создать':'Create','аккаунт':'an account','Это займёт меньше минуты.':'It takes less than a minute.','Имя':'First name','Фамилия':'Last name','Повторите пароль':'Repeat password','Телефон':'Phone','Дата рождения':'Date of birth','Сохранить':'Save','Выйти из аккаунта':'Log out','Мои заказы':'My orders','Мои брони':'My reservations','Новый заказ':'New order','Наше меню':'Our menu','Выбери':'Choose','своё':'yours','Поиск по меню...':'Search the menu...','Любая цена':'Any price','до 2 000 ₸':'under ₸2,000','от 3 000 ₸':'over ₸3,000','Ничего не найдено':'Nothing found','Вам понравится':'You may like','Похожие':'Similar','Ваш выбор':'Your selection','Очистить':'Clear','Оформление':'Checkout','Ваш':'Your','заказ':'order','Номер стола':'Table number','Введите номер стола':'Enter table number','Ваш официант':'Your waiter','Комментарий к заказу':'Order notes','Пожелания, аллергии...':'Requests, allergies...','Отправить заказ':'Place order','← Вернуться в корзину':'← Back to cart','Оплата':'Payment','способ':'method','К оплате':'Amount due','Сумма заказа':'Order total','На главную':'Home','Онлайн бронь':'Online reservation','Забронируй':'Reserve a','стол':'table','Ваше имя':'Your name','Имя и фамилия':'First and last name','Дата':'Date','Кол-во гостей':'Guests','Время':'Time','Комментарий':'Comment','Мы свяжемся для подтверждения':'We will contact you to confirm','Документы':'Documents','Политика':'Privacy','конфиденциальности':'policy','использования':'of use','Какие данные мы храним':'What data we store','Пароли':'Passwords','Удаление данных':'Deleting data','Заказы':'Orders','Учебный проект':'Educational project','Подтверждение':'Confirmation','Блюдо':'Dish','Подробнее →':'Details →','В корзину':'Add to cart','← Назад в меню':'← Back to menu','Корзина пуста':'Your cart is empty','Добавьте что-нибудь из меню':'Add something from the menu','Итого':'Total','Позиций':'Items','Оформить заказ →':'Checkout →','← Продолжить выбор':'← Continue shopping','Состав заказа':'Order summary','Наличными официанту':'Cash to waiter','Все':'All','Блюда':'Dishes','Напитки':'Drinks','Десерты':'Desserts','Комбо':'Combos','Сезонное':'Seasonal','Хачапури по-аджарски':'Adjarian khachapuri','Хинкали (5 шт)':'Khinkali (5 pcs)','Чахохбили':'Chakhokhbili','Шашлык из баранины':'Lamb shashlik','Лобио в горшочке':'Lobio in a pot','Харчо':'Kharcho','Салат «Тбилиси»':'Tbilisi salad','Хачапури по-имеретински':'Imeretian khachapuri','Лимонад «Тархун»':'Tarragon lemonade','Чай с мятой':'Mint tea','Саперави (бокал)':'Saperavi (glass)','Боржоми':'Borjomi','Пахлава':'Baklava','Чурчхела':'Churchkhela','Комбо «Тбилиси»':'Tbilisi combo','Тыквенный суп':'Pumpkin soup'
  };
  Object.assign(en, {
    'Лодочка из тонкого теста с сулугуни, маслом и яйцом. Подаётся горячей.':'A boat-shaped pastry with suluguni, butter and egg. Served hot.',
    'Сочные хинкали с говядиной и бараниной, зеленью и бульоном внутри.':'Juicy khinkali with beef, lamb, herbs and broth inside.',
    'Тушёная курица с томатами, луком и грузинскими специями.':'Slow-cooked chicken with tomatoes, onions and Georgian spices.',
    'Баранина на мангале с маринованным луком и соусом ткемали.':'Charcoal-grilled lamb with pickled onions and tkemali sauce.',
    'Красная фасоль с орехами, кинзой и специями. Подаётся с мчади.':'Red beans with walnuts, cilantro and spices. Served with mchadi.',
    'Наваристый суп из говядины с рисом, ткемали и орехами.':'Hearty beef soup with rice, tkemali and walnuts.',
    'Помидоры, огурцы, красный лук, кинза и грецкий орех.':'Tomatoes, cucumbers, red onion, cilantro and walnuts.',
    'Круглая лепёшка с имеретинским сыром.':'Round flatbread filled with Imeretian cheese.',
    'Домашний лимонад с эстрагоном и лаймом.':'House-made lemonade with tarragon and lime.',
    'Чайник чёрного чая со свежей мятой и мёдом.':'A pot of black tea with fresh mint and honey.',
    'Красное сухое вино из Кахетии.':'Dry red wine from Kakheti.',
    'Минеральная вода из Грузии.':'Mineral water from Georgia.',
    'Слоёный десерт с орехами и мёдом.':'Layered dessert with walnuts and honey.',
    'Орехи в виноградном соке — национальная сладость.':'Nuts in grape juice — a traditional sweet.',
    'Хинкали, салат «Тбилиси» и лимонад — выгоднее, чем по отдельности.':'Khinkali, Tbilisi salad and lemonade — better value together.',
    'Крем-суп из тыквы со сливками и семенами.':'Creamy pumpkin soup with cream and seeds.'
  });

  Object.assign(en, {
    /* --- общие, навигация, aria --- */
    "Нижнее меню":"Bottom menu","Страницы":"Pages","Поиск по меню":"Search the menu","Сортировка":"Sort by","Цена":"Price",
    "Добавить в корзину":"Add to cart","Меньше":"Less","Больше":"More","Комментарий к блюду":"Dish comment",
    "Имя и фамилия":"First and last name","У окна, терраса...":"By the window, terrace...","Повод, особые пожелания...":"Occasion, special requests...",
    "Пожелания, аллергии...":"Requests, allergies...","Без лука, больше соуса...":"No onions, extra sauce...",
    "Подробнее":"Details","Подробнее →":"Details →","Найти":"Search","Выберите…":"Choose…","Повторить":"Retry","Открыть":"Open",
    "Kaspi, Halyk, наличные":"Kaspi, Halyk, cash","Наличными официанту":"Cash to the waiter",
    "Добавьте любимое в корзину или забронируйте стол на нужное время.":"Add your favourites to the cart or reserve a table for the time you need.",
    "Зарегистрируйтесь за минуту — и заказы с бронями всегда под рукой.":"Sign up in a minute and your orders and reservations are always at hand.",
    "Номер заказа или брони придёт сразу, а история — в личном кабинете.":"Your order or reservation number arrives instantly, and the history is in your account.",
    "Столики на выходные разбирают быстро — забронируйте свой сейчас.":"Weekend tables go fast — reserve yours now.",
    /* --- о нас, документы --- */
    "Наша":"Our","история":"story","Адрес":"Address","Часы работы":"Opening hours","Телефон":"Phone","Документы":"Documents",
    "Алматы, пр. Абая 12":"Almaty, 12 Abay Ave.","Ежедневно 11:00 – 23:00":"Daily 11:00 – 23:00",
    "Ola Cafe — это маленький кусочек Грузии в Алматы. Мы готовим по семейным рецептам: хачапури выпекается при вас, хинкали лепятся вручную, а на мангале всегда жарится шашлык.":"Ola Cafe is a little piece of Georgia in Almaty. We cook from family recipes: khachapuri is baked in front of you, khinkali are shaped by hand, and shashlik is always sizzling on the grill.",
    "Заказывайте блюда онлайн, бронируйте стол на нужный вечер и следите за историей визитов в личном кабинете.":"Order dishes online, reserve a table for the evening you need and follow your visit history in your account.",
    "Политика":"Privacy","конфиденциальности":"policy","использования":"of use",
    "Какие данные мы храним":"What data we store","Пароли":"Passwords","Удаление данных":"Data deletion","Учебный проект":"Student project",
    "Ola Cafe — учебный проект. Аккаунт, заказы и брони хранятся в базе данных MySQL на сервере проекта и не передаются третьим лицам.":"Ola Cafe is a student project. Accounts, orders and reservations are stored in a MySQL database on the project server and are not shared with third parties.",
    "Пароли не хранятся в открытом виде: используется односторонний хеш (":"Passwords are never stored in plain text: a one-way hash is used (",
    ", bcrypt). Восстановить исходный пароль из базы невозможно.":", bcrypt). The original password cannot be recovered from the database.",
    "Если администратор подключил Telegram-бота, номер заказа или брони, состав и имя гостя отправляются в чат ресторана.":"If the administrator has connected a Telegram bot, the order or reservation number, its contents and the guest's name are sent to the restaurant chat.",
    "Попросите администратора удалить ваш аккаунт — личные данные будут удалены, обезличенная история заказов сохранится для отчётности.":"Ask the administrator to delete your account — personal data will be erased, while an anonymised order history is kept for reporting.",
    "Заказ передаётся официанту, стол выбирается при оформлении. Статус заказа виден в личном кабинете.":"An order is passed to the waiter and the table is chosen at checkout. The order status is visible in your account.",
    "Бронь действует в выбранное время, стол подбирается автоматически. Если планы изменились, отмените её в личном кабинете.":"A reservation is valid at the chosen time and a table is assigned automatically. If your plans change, cancel it in your account.",
    "Блюда, цены и отзывы — примеры. Реальная оплата не проводится: кнопки оплаты ведут на сайты банков.":"Dishes, prices and reviews are examples. No real payment is made: the payment buttons lead to bank websites.",
    /* --- вход и регистрация --- */
    "С":"Welcome","возвращением":"back","Админ: admin@olacafe.kz / admin123":"Admin: admin@olacafe.kz / admin123","Гость: aigerim@mail.com / demo123":"Guest: aigerim@mail.com / demo123",
    "Имя":"First name","Фамилия":"Last name","Пароль (минимум 6 символов)":"Password (minimum 6 characters)","Повторите пароль":"Repeat password",
    "Телефон (необязательно)":"Phone (optional)","Дата рождения (необязательно)":"Date of birth (optional)","Уже есть аккаунт?":"Already have an account?",
    "Вход":"Log in","Войдите":"Log in",
    "Введите имя":"Enter your name","Введите фамилию":"Enter your last name","Введите email":"Enter your email","Введите корректный email":"Enter a valid email",
    "Введите корректный email, например name@mail.com":"Enter a valid email, e.g. name@mail.com","Некорректный email":"Invalid email",
    "Введите пароль":"Enter your password","Введите телефон":"Enter your phone number","Введите текущий пароль":"Enter your current password","Введите название":"Enter a name",
    "Имя слишком короткое":"Name is too short","Фамилия слишком короткая":"Last name is too short","Имя: минимум 2 символа":"Name: at least 2 characters",
    "Фамилия: минимум 2 символа":"Last name: at least 2 characters","Имя: от 2 до 120 символов":"Name: 2 to 120 characters","Имя: от 2 до 60 символов":"Name: 2 to 60 characters",
    "Фамилия: от 2 до 60 символов":"Last name: 2 to 60 characters","Пароль должен быть не короче 6 символов":"Password must be at least 6 characters",
    "Пароль слишком длинный (максимум 72)":"Password is too long (maximum 72)","Пароли не совпадают":"Passwords do not match",
    "Неверный номер телефона":"Invalid phone number","Неверная дата рождения":"Invalid date of birth","Неверная дата рождения (не может быть в будущем)":"Invalid date of birth (cannot be in the future)",
    "Дата рождения не может быть в будущем":"Date of birth cannot be in the future","Этот email уже зарегистрирован":"This email is already registered",
    "Пользователь с таким email не найден":"No user found with this email","Неверный пароль":"Wrong password","Аккаунт создан! Теперь войдите.":"Account created! Please log in now.",
    /* --- меню, блюдо --- */
    "По названию":"By name","По популярности":"By popularity","По рейтингу":"By rating","Сначала дешёвые":"Cheapest first","Сначала дорогие":"Most expensive first",
    "до 2 000 ₸":"up to 2 000 ₸","от 3 000 ₸":"from 3 000 ₸","Загрузка меню…":"Loading the menu…","Нет соединения с сервером":"No connection to the server",
    "Отзывы":"Reviews","Отзывов пока нет.":"No reviews yet.","Ваша оценка":"Your rating","Комментарий (необязательно)":"Comment (optional)","Оставить отзыв":"Leave a review",
    "Отзыв можно оставить после заказа этого блюда.":"You can leave a review after ordering this dish.",", чтобы оставить отзыв.":", to leave a review.",
    "Спасибо за отзыв!":"Thank you for your review!","Поставьте оценку":"Please give a rating","Поставьте оценку от 1 до 5":"Give a rating from 1 to 5",
    "Отзыв можно оставить только на блюдо, которое вы заказывали":"You can only review a dish you have ordered","Не длиннее 300 символов":"No longer than 300 characters",
    "Блюдо не найдено":"Dish not found","Такого блюда нет в меню или оно скрыто.":"This dish is not on the menu or is hidden.",
    "Неизвестная категория":"Unknown category","Неверный фильтр цены":"Invalid price filter","Неверная сортировка":"Invalid sort order",
    /* --- корзина, заказ --- */
    "Очистить":"Clear","Итого":"Total","Позиций":"Items","Оформить заказ →":"Checkout →","Войти и оформить →":"Log in and check out →","← Продолжить выбор":"← Continue shopping",
    "Очистить корзину?":"Clear the cart?","Корзина пуста — добавьте блюда.":"The cart is empty — add some dishes.","Корзина пуста.":"The cart is empty.",
    "Блюда нет в корзине":"The dish is not in the cart","Только POST":"POST only","Неизвестное действие":"Unknown action",
    "Сессия устарела, обновите страницу":"Your session has expired, please refresh the page","Сессия устарела":"Session expired","Обновите страницу и повторите действие.":"Refresh the page and try again.",
    "Оформление":"Checkout","Оформление заказа":"Checkout","Ваш":"Your","заказ":"order","Состав заказа":"Order summary","Стол":"Table","Выберите стол…":"Choose a table…",
    "Ваш официант":"Your waiter","Комментарий к заказу":"Order comment","Отправить заказ":"Place order","Отправка...":"Sending...","← Вернуться в корзину":"← Back to cart",
    "Выберите стол":"Choose a table","Выберите стол из списка":"Choose a table from the list","Выберите официанта":"Choose a waiter",
    "Комментарий не длиннее 200 символов":"Comment must not exceed 200 characters",
    /* --- подтверждение, оплата --- */
    "Номер заказа":"Order number","Номер брони":"Reservation number","Дата":"Date","Официант":"Waiter","Сумма":"Amount","Статус":"Status","Время":"Time","Гостей":"Guests",
    "будет назначен рестораном":"will be assigned by the restaurant","Официант уже получил ваш заказ.":"The waiter has already received your order.",
    "Мы свяжемся с вами для подтверждения.":"We will contact you to confirm.","Перейти к оплате":"Proceed to payment","Мои заказы и брони":"My orders and reservations","На главную":"Back to home",
    "Запись не найдена":"Record not found","Такой записи нет или она вам недоступна.":"There is no such record or you do not have access to it.",
    "Оплата":"Payment","Выберите":"Choose","способ":"method","К оплате":"To pay","Способ:":"Method:","· статус:":"· status:","ожидает оплаты":"awaiting payment","оплачено":"paid","возврат":"refunded",
    "Выберите способ оплаты из списка.":"Choose a payment method from the list.","Заказ уже оплачен.":"The order is already paid.",
    "Для отменённого заказа оплата недоступна.":"Payment is not available for a cancelled order.","Заказ не найден":"Order not found",
    "Такого заказа нет или он вам недоступен.":"There is no such order or you do not have access to it.","Заказ отменён":"Order cancelled","Заказ":"Order","принят":"placed",
    "Принят":"Received","Готовится":"Cooking","Готов":"Ready","Подан":"Served","Отменён":"Cancelled","Новая":"New","Подтверждена":"Confirmed","Отменена":"Cancelled",
    /* --- бронь --- */
    "Онлайн бронь":"Online reservation","Забронируй":"Reserve","стол":"a table","Ваше имя":"Your name","Кол-во гостей":"Number of guests",
    "(занятые слоты отключены)":"(unavailable slots are disabled)","Пожелание по месту (необязательно)":"Seating preference (optional)","Комментарий":"Comment",
    "Стол подбирается автоматически под размер компании":"A table is assigned automatically for your party size","Укажите дату и число гостей":"Enter the date and number of guests",
    "Проверяем свободные столы…":"Checking available tables…","На этот день свободных мест нет — попробуйте другую дату.":"No free tables for this day — try another date.",
    "Выберите время":"Choose a time","Выберите дату":"Choose a date","Дата не может быть в прошлом":"The date cannot be in the past",
    "Количество гостей — от 1 до 20":"Number of guests: 1 to 20","Количество гостей — целое число от 1 до 20":"Number of guests: a whole number from 1 to 20","Гостей: от 1 до 20":"Guests: 1 to 20",
    "Недопустимое время":"Invalid time","Это время уже прошло":"This time has already passed","Не больше 40 символов":"No more than 40 characters",
    "У вас уже есть бронь на это время":"You already have a reservation for this time","Неверная дата":"Invalid date",
    "На это время нет свободных столов для такой компании. Выберите другое время.":"No tables are free at this time for a party this size. Please choose another time.",
    /* --- профиль --- */
    "Личный кабинет":"Personal account","Мой":"My","профиль":"profile","Редактировать профиль":"Edit profile","Сменить пароль":"Change password","Изменить пароль":"Change password",
    "Выйти из аккаунта":"Log out of your account","Новый пароль":"New password","Текущий пароль":"Current password","Повторите новый пароль":"Repeat the new password","Сохранить":"Save",
    "Заказов":"Orders","Броней":"Reservations","Потрачено":"Spent","Мои заказы":"My orders","Мои брони":"My reservations","Новый заказ":"New order",
    "Заказов пока нет.":"No orders yet.","Броней пока нет.":"No reservations yet.","не указан":"not provided","не указана":"not provided","Отменить":"Cancel",
    "Минимум 6 символов":"Minimum 6 characters","Текущий пароль неверный":"The current password is incorrect","Новый пароль: от 6 до 72 символов":"New password: 6 to 72 characters",
    "Профиль обновлён":"Profile updated","Пароль изменён":"Password changed","Бронь отменена":"Reservation cancelled","Заказ отменён":"Order cancelled",
    "Эту бронь отменить нельзя":"This reservation can't be cancelled","Этот заказ уже нельзя отменить":"This order can no longer be cancelled",
    "Отменить заказ?":"Cancel the order?","Отменить бронь?":"Cancel the reservation?",
    /* --- ошибки --- */
    "Доступ запрещён":"Access denied","Эта страница только для администраторов.":"This page is for administrators only.","Ошибка сервера":"Server error",
    "Что-то пошло не так на сервере. Попробуйте ещё раз позже.":"Something went wrong on the server. Please try again later.",
    "Ошибка базы данных. Попробуйте ещё раз позже.":"Database error. Please try again later.","Войдите в аккаунт":"Log in to your account",
    /* --- блюда, зоны, официанты, отзывы (содержимое БД) --- */
    "Баранина":"Lamb","Без алкоголя":"Alcohol-free","Без глютена":"Gluten-free","Без сахара":"No added sugar","Бульон внутри":"Broth inside","Вегетарианское":"Vegetarian",
    "Выпекается при вас":"Baked in front of you","Газированная":"Sparkling","Говядина":"Beef","Горячий":"Hot","Грецкий орех":"Walnut","Для компании":"For sharing","К чаю":"With tea",
    "Кахетия":"Kakheti","Классика":"Classic","Крем-суп":"Cream soup","Лёгкое":"Light","Мангал":"Grill","Мчади в комплекте":"Mchadi included","Мята":"Mint","Мёд":"Honey",
    "На двоих":"For two","На одного":"For one","Новинка":"New","Орехи":"Nuts","Острый перец отдельно":"Hot pepper on the side","Охлаждённая":"Chilled","Охлаждённый":"Chilled",
    "Пряный":"Spiced","Ручная лепка":"Hand-shaped","Свежая кинза":"Fresh cilantro","Свежее яйцо":"Fresh egg","Свежие овощи":"Fresh vegetables","Свежий эстрагон":"Fresh tarragon",
    "Соус ткемали":"Tkemali sauce","Сулугуни":"Sulguni","Сухое":"Dry","Сыр":"Cheese","Томлёное мясо":"Slow-cooked meat","Хит":"Hit","Холодное":"Cold","Экономия 700 ₸":"Save 700 ₸",
    "Мороженое с мёдом":"Honey ice cream","Домашний пломбир с грузинским мёдом и орехами.":"Homemade ice cream with Georgian honey and nuts.",
    "Основной зал":"Main hall","У окна":"By the window","Терраса":"Terrace",
    "Нино":"Nino","Давид":"David","Тамара":"Tamara","Георгий":"Giorgi","Мариам":"Mariam","Леван":"Levan",
    "Как дома":"Like home","Могло быть горячее":"Could have been hotter","Очень вкусно!":"Very tasty!","Рекомендую":"Recommended","Хорошая порция":"Good portion"
  });

  const language = () => localStorage.getItem('ola_language') || 'ru';
  const cyr = /[А-Яа-яЁё]/;
  const has = (o, k) => Object.prototype.hasOwnProperty.call(o, k);
  const MONTHS = { января:'Jan', февраля:'Feb', марта:'Mar', апреля:'Apr', мая:'May', июня:'Jun', июля:'Jul', августа:'Aug', сентября:'Sep', октября:'Oct', ноября:'Nov', декабря:'Dec' };
  const DATE_RE = /(\d{1,2}) (января|февраля|марта|апреля|мая|июня|июля|августа|сентября|октября|ноября|декабря) (\d{4})/g;

  /* Шаблоны для строк с числами и подстановками: [regex, (match, translate) => английская строка] */
  const rules = [
    [/^Найдено блюд: (\d+)$/, m => `Dishes found: ${m[1]}`],
    [/^Добро пожаловать, (.+?)! (.*)$/, (m, t) => `Welcome, ${m[1]}! ${t(m[2])}`],
    [/^мест: (\d+)$/, m => `seats: ${m[1]}`],
    [/^отзывов: (\d+)$/, m => `reviews: ${m[1]}`],
    [/^(\d+) отзывов$/, m => `${m[1]} reviews`],
    [/^заказ #(\d+)$/, m => `order #${m[1]}`],
    [/^(\d+) шт\.$/, m => `${m[1]} pcs`],
    [/^(\d+) г$/, m => `${m[1]} g`],
    [/^(\d+) мл$/, m => `${m[1]} ml`],
    [/^Слишком много попыток\. Подождите (\d+) сек\.$/, m => `Too many attempts. Please wait ${m[1]} sec.`],
    [/^Способ оплаты: (.+)$/, (m, t) => `Payment method: ${t(m[1])}`],
    [/^Открыть (.+) →$/, (m, t) => `Open ${t(m[1])} →`],
    [/^(.+) — добавлено$/, (m, t) => `${t(m[1])} — added`],
    [/^Ошибка сервера \((\d+)\)$/, m => `Server error (${m[1]})`],
    [/^Не удалось загрузить меню: (.+)$/, (m, t) => `Could not load the menu: ${t(m[1])}`],
    [/^(.*) — учебный проект$/, m => `${m[1]} — student project`],
    [/^(.+) × (\d+)$/, (m, t) => `${t(m[1])} × ${m[2]}`],
  ];

  function tr(s, depth = 0) {
    if (!s || depth > 4 || !cyr.test(s)) return s;
    if (has(en, s)) return en[s];
    const dated = s.replace(DATE_RE, (_, d, mo, y) => `${MONTHS[mo]} ${d}, ${y}`);
    if (dated !== s) return tr(dated, depth + 1);
    for (const [re, fn] of rules) { const m = s.match(re); if (m) return fn(m, x => tr(x, depth + 1)); }
    let m = s.match(/^([^\p{L}\p{N}]+)(\p{L}[\s\S]*)$/u);                 // ведущие символы: ⚠, 📞, ←, ★
    if (m) { const r = tr(m[2], depth + 1); if (r !== m[2]) return m[1] + r; }
    m = s.match(/^([\s\S]*?\p{L})([\s→←…:.!?]+)$/u);                       // хвост: стрелка, многоточие, точка
    if (m) { const r = tr(m[1], depth + 1); if (r !== m[1]) return r + m[2]; }
    if (s.includes(' · ')) { const out = s.split(' · ').map(p => tr(p, depth + 1)).join(' · '); if (out !== s) return out; }
    return s;
  }

  /* Заголовки вида «Слово <em>слово</em>», где перевод нельзя собрать из отдельных узлов */
  const HEADINGS = {
    'Бронь принята!': ['Reservation ', 'confirmed', '!'], 'Заказ принят!': ['Order ', 'placed', '!'],
    'Наша история': ['Our ', 'story'], 'Мой профиль': ['My ', 'profile'], 'Ваш заказ': ['Your ', 'order'], 'Выберите способ': ['Choose ', 'method'],
    'С возвращением': ['Welcome ', 'back'], 'Политика конфиденциальности': ['Privacy ', 'policy'], 'Условия использования': ['Terms ', 'of use'],
  };
  function fixHeadings(root = document) {
    root.querySelectorAll('h1 > em, h2 > em').forEach(em => {
      const h = em.parentElement, parts = HEADINGS[h.textContent.replace(/\s+/g, ' ').trim()];
      if (!parts || !em.previousSibling || em.previousSibling.nodeType !== 3) return;
      em.previousSibling.nodeValue = parts[0]; em.textContent = parts[1];
      if (parts[2] && em.nextSibling && em.nextSibling.nodeType === 3) em.nextSibling.nodeValue = parts[2];
    });
  }

  const SKIP = new Set(['SCRIPT', 'STYLE', 'TEXTAREA', 'CODE']);
  function translateText(node) {
    if (node.parentElement && SKIP.has(node.parentElement.tagName)) return;
    const raw = node.nodeValue, value = raw.trim();
    if (!value || !cyr.test(value)) return;
    const out = tr(value);
    if (out !== value) node.nodeValue = raw.replace(value, () => out);
  }
  function translateAttrs(el) {
    ['placeholder', 'aria-label', 'title'].forEach(a => { if (el.hasAttribute && el.hasAttribute(a)) { const v = el.getAttribute(a); const o = tr(v); if (o !== v) el.setAttribute(a, o); } });
  }
  function translateTree(root) {
    if (root.nodeType === 3) return translateText(root);
    if (root.nodeType !== 1) return;
    translateAttrs(root);
    root.querySelectorAll('[placeholder],[aria-label],[title]').forEach(translateAttrs);
    const w = document.createTreeWalker(root, NodeFilter.SHOW_TEXT), nodes = [];
    while (w.nextNode()) nodes.push(w.currentNode);
    nodes.forEach(translateText);
  }

  /* Окна подтверждения (confirm) тоже на выбранном языке */
  if (language() === 'en') { const nativeConfirm = window.confirm.bind(window); window.confirm = msg => nativeConfirm(tr(String(msg))); }

  let observer = null;
  function apply() {
    const english = language() === 'en'; document.documentElement.lang = english ? 'en' : 'ru';
    if (english) {
      fixHeadings(); translateTree(document.body);
      document.title = tr(document.title.replace(' · Ola Cafe', '')) + ' · Ola Cafe';
      if (!observer) {                           // всё, что появляется позже (AJAX, всплывающие подсказки, ошибки), переводится автоматически
        observer = new MutationObserver(list => {
          list.forEach(m => { if (m.type === 'characterData') translateText(m.target); m.addedNodes.forEach(translateTree); });
          fixHeadings();
        });
        observer.observe(document.body, { childList: true, subtree: true, characterData: true });
      }
    }
    const user = document.querySelector('.tuser');
    if (user && !document.querySelector('.language-switcher')) {
      const box = document.createElement('div'); box.className = 'language-switcher';
      box.innerHTML = `<button type="button" class="${english ? '' : 'active'}" data-language="ru">RU</button><button type="button" class="${english ? 'active' : ''}" data-language="en">EN</button>`;
      box.addEventListener('click', event => { const next = event.target.dataset.language; if (next) { localStorage.setItem('ola_language', next); location.reload(); } });
      user.prepend(box);
    }
  }
  return { apply, t: tr };
})();
document.addEventListener('DOMContentLoaded', I18N.apply);