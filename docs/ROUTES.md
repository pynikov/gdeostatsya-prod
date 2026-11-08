# Страницы и рабочие разделы

<table width="100%"><thead><tr><th align="left" width="250">Публичный раздел</th><th align="left" width="450">Адрес</th><th align="left" width="300">Назначение</th></tr></thead><tbody>
<tr><td>Главная</td><td><code>/</code></td><td>Поиск жилья, преимущества сервиса и переход к кабинетам</td></tr>
<tr><td>О сервисе</td><td><code>/about</code></td><td>Назначение каталога и источники сведений</td></tr>
<tr><td>Каталог</td><td><code>/catalog</code></td><td>Города, тип размещения, звёзды, стоимость и страницы выдачи</td></tr>
<tr><td>Карточка объекта</td><td><code>/property?id=1</code></td><td>Описание, фотографии, расположение, удобства, условия и отзывы</td></tr>
<tr><td>Поиск</td><td><code>/search</code></td><td>Переход к отфильтрованному каталогу</td></tr>
<tr><td>Гостям</td><td><code>/guests</code></td><td>Подготовка поездки и работа с избранным</td></tr>
<tr><td>Клиентам</td><td><code>/clients</code></td><td>Поиск размещения для поездок и помощь</td></tr>
<tr><td>Агентам</td><td><code>/agents</code></td><td>Подбор объектов и сведения для партнёров</td></tr>
<tr><td>Владельцам</td><td><code>/owners</code></td><td>Информация о размещении объекта и вход в кабинет</td></tr>
<tr><td>Выбор кабинета</td><td><code>/login.php</code></td><td>Вход гостя, собственника или администратора</td></tr>
</tbody></table>

## Гость

<table width="100%"><thead><tr><th align="left" width="250">Вкладка</th><th align="left" width="450">Адрес</th><th align="left" width="300">Содержание</th></tr></thead><tbody>
<tr><td>Профиль</td><td><code>/guest-dashboard#profile</code></td><td>Имя, контакты и сведения гостя</td></tr>
<tr><td>Бронирования</td><td><code>/guest-dashboard#bookings</code></td><td>Поездки, сроки, стоимость, статусы и сообщения</td></tr>
<tr><td>Избранное</td><td><code>/guest-dashboard#favorites</code></td><td>Сохранённые объекты размещения</td></tr>
<tr><td>Отзывы</td><td><code>/guest-dashboard#reviews</code></td><td>История оценок и впечатлений о поездках</td></tr>
<tr><td>Переписка</td><td><code>/guest-dashboard#chat</code></td><td>Диалоги по объектам и заявкам</td></tr>
<tr><td>Настройки</td><td><code>/guest-dashboard#settings</code></td><td>Параметры списка и уведомлений</td></tr>
</tbody></table>

## Владелец

<table width="100%"><thead><tr><th align="left" width="250">Вкладка</th><th align="left" width="450">Адрес</th><th align="left" width="300">Содержание</th></tr></thead><tbody>
<tr><td>Статистика</td><td><code>/owners?tab=statistics</code></td><td>Объекты, заявки, суммы бронирований, оценки и показатели по месяцам</td></tr>
<tr><td>Профиль объекта</td><td><code>/owners?tab=profile</code></td><td>Поиск по своим объектам, страницы списка и заполненность анкет</td></tr>
<tr><td>Мой профиль</td><td><code>/owners?tab=my-profile</code></td><td>Контакты собственника и данные компании</td></tr>
<tr><td>Бронирования</td><td><code>/owners?tab=bookings</code></td><td>Фильтры заявок, статусы, гости и чат по заявке</td></tr>
<tr><td>Отзывы</td><td><code>/owners?tab=reviews</code></td><td>Оценки гостей по объектам владельца</td></tr>
<tr><td>Настройки</td><td><code>/owners?tab=settings</code></td><td>Количество записей на странице и параметры кабинета</td></tr>
</tbody></table>

## Администратор

<table width="100%"><thead><tr><th align="left" width="250">Раздел</th><th align="left" width="450">Адрес</th><th align="left" width="300">Назначение</th></tr></thead><tbody>
<tr><td>Обзор</td><td><code>/admin/</code></td><td>Объекты, владельцы, гости, заявки, отзывы и диалоги</td></tr>
<tr><td>Настройки</td><td><code>/admin/settings.php</code></td><td>Сроки заявок, параметры оплаты, страницы списков и статистика статусов</td></tr>
</tbody></table>

## Анкета объекта

Адрес анкеты собственника: `/property-edit.php?id=ID`, где ID — идентификатор его объекта. Модуль `/owners/modules/requisites.php` обслуживает реквизиты компании внутри кабинета и не является отдельной вкладкой.

<table width="100%"><thead><tr><th align="left" width="330">Раздел</th><th align="left" width="670">Содержание</th></tr></thead><tbody>
<tr><td>1</td><td>Идентификация и классификация</td></tr>
<tr><td>2</td><td>Контакты и каналы связи</td></tr>
<tr><td>3</td><td>Адрес, карта и окружение</td></tr>
<tr><td>4</td><td>Парковка и транспорт</td></tr>
<tr><td>5</td><td>Цены, наличие и оплата</td></tr>
<tr><td>6</td><td>Номерной фонд</td></tr>
<tr><td>7</td><td>Питание и точки F&amp;B</td></tr>
<tr><td>8</td><td>Услуги и инфраструктура</td></tr>
<tr><td>9</td><td>Описание и медиа</td></tr>
<tr><td>10</td><td>Правила и политики</td></tr>
</tbody></table>

## Служебные адреса

<table width="100%"><thead><tr><th align="left" width="330">Адрес</th><th align="left" width="670">Назначение</th></tr></thead><tbody>
<tr><td><code>/demo-login.php</code></td><td>POST-вход по выбранной роли с CSRF</td></tr>
<tr><td><code>/logout</code></td><td>Подтверждение выхода; завершение сессии по POST</td></tr>
<tr><td><code>/get-image.php</code></td><td>Выдача изображения объекта</td></tr>
<tr><td><code>/get-gallery.php</code></td><td>Список фотографий объекта</td></tr>
<tr><td><code>/register.php</code>, <code>/property-create.php</code>, <code>/save-property.php</code>, <code>/upload-handler.php</code></td><td>Служебные формы исходного приложения; изменяющие операции закрыты в демонстрации</td></tr>
</tbody></table>

[Все подразделы и поля анкеты](OBJECT_FIELDS.md).
