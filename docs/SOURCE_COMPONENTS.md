# Компоненты приложения

Все 55 PHP-компонентов поставки. Доступность пользовательских действий отражена в [карте страниц](ROUTES.md).

<table width="100%"><thead><tr><th align="left" width="330">Файл</th><th align="left" width="670">Назначение</th></tr></thead><tbody>
<tr><td><a href="../web/admin-login.php"><code>admin-login.php</code></a></td><td>Переход к выбору административной роли</td></tr>
<tr><td><a href="../web/admin/index.php"><code>admin/index.php</code></a></td><td>Сводные показатели сервиса</td></tr>
<tr><td><a href="../web/admin/settings.php"><code>admin/settings.php</code></a></td><td>Параметры заявок и статистика статусов</td></tr>
<tr><td><a href="../web/api/autocomplete.php"><code>api/autocomplete.php</code></a></td><td>Подсказки городов и названий объектов</td></tr>
<tr><td><a href="../web/api/booking-messages.php"><code>api/booking-messages.php</code></a></td><td>Сообщения выбранной заявки с проверкой доступа</td></tr>
<tr><td><a href="../web/api/booking-requests.php"><code>api/booking-requests.php</code></a></td><td>Список заявок, карточка, статус и фильтры по объекту</td></tr>
<tr><td><a href="../web/api/chat.php"><code>api/chat.php</code></a></td><td>Список диалогов и сообщения выбранной переписки</td></tr>
<tr><td><a href="../web/api/delete-property.php"><code>api/delete-property.php</code></a></td><td>Служебный обработчик удаления объекта; в демонстрации закрыт</td></tr>
<tr><td><a href="../web/api/favorites.php"><code>api/favorites.php</code></a></td><td>Избранные объекты гостя и проверка наличия в списке</td></tr>
<tr><td><a href="../web/api/reviews.php"><code>api/reviews.php</code></a></td><td>Отзывы объекта и личные отзывы гостя</td></tr>
<tr><td><a href="../web/api/settings.php"><code>api/settings.php</code></a></td><td>Параметры списков выбранного кабинета</td></tr>
<tr><td><a href="../web/chat.php"><code>chat.php</code></a></td><td>Страница переписки</td></tr>
<tr><td><a href="../web/demo-login.php"><code>demo-login.php</code></a></td><td>Выбор роли и создание сессии</td></tr>
<tr><td><a href="../web/get-gallery.php"><code>get-gallery.php</code></a></td><td>Выдача списка фотографий</td></tr>
<tr><td><a href="../web/get-image.php"><code>get-image.php</code></a></td><td>Выдача файла изображения</td></tr>
<tr><td><a href="../web/guests/modules/settings.php"><code>guests/modules/settings.php</code></a></td><td>Параметры гостевого кабинета</td></tr>
<tr><td><a href="../web/includes/auth.php"><code>includes/auth.php</code></a></td><td>Проверка административной сессии</td></tr>
<tr><td><a href="../web/includes/config.php"><code>includes/config.php</code></a></td><td>Внешняя конфигурация и подключение PDO</td></tr>
<tr><td><a href="../web/includes/db.php"><code>includes/db.php</code></a></td><td>Общий экземпляр подключения к данным</td></tr>
<tr><td><a href="../web/includes/footer.php"><code>includes/footer.php</code></a></td><td>Подвал сайта</td></tr>
<tr><td><a href="../web/includes/header.php"><code>includes/header.php</code></a></td><td>Шапка, навигация и ресурсы</td></tr>
<tr><td><a href="../web/includes/property-progress.php"><code>includes/property-progress.php</code></a></td><td>Расчёт заполненности разделов анкеты</td></tr>
<tr><td><a href="../web/includes/security.php"><code>includes/security.php</code></a></td><td>Сессии, роли, заголовки и доступ к действиям</td></tr>
<tr><td><a href="../web/includes/ui.php"><code>includes/ui.php</code></a></td><td>Названия типов объектов и статусов</td></tr>
<tr><td><a href="../web/includes/wdsr-attribution.php"><code>includes/wdsr-attribution.php</code></a></td><td>Копирайт разработчика</td></tr>
<tr><td><a href="../web/index.php"><code>index.php</code></a></td><td>Главная страница</td></tr>
<tr><td><a href="../web/login.php"><code>login.php</code></a></td><td>Выбор кабинета</td></tr>
<tr><td><a href="../web/owners/modules/bookings.php"><code>owners/modules/bookings.php</code></a></td><td>Заявки, фильтры и чат владельца</td></tr>
<tr><td><a href="../web/owners/modules/my-profile.php"><code>owners/modules/my-profile.php</code></a></td><td>Личный профиль собственника</td></tr>
<tr><td><a href="../web/owners/modules/profile.php"><code>owners/modules/profile.php</code></a></td><td>Список и поиск своих объектов</td></tr>
<tr><td><a href="../web/owners/modules/requisites.php"><code>owners/modules/requisites.php</code></a></td><td>Реквизиты компании</td></tr>
<tr><td><a href="../web/owners/modules/reviews.php"><code>owners/modules/reviews.php</code></a></td><td>Отзывы объектов собственника</td></tr>
<tr><td><a href="../web/owners/modules/save-profile.php"><code>owners/modules/save-profile.php</code></a></td><td>Исходный обработчик профиля</td></tr>
<tr><td><a href="../web/owners/modules/settings.php"><code>owners/modules/settings.php</code></a></td><td>Параметры списка владельца</td></tr>
<tr><td><a href="../web/owners/modules/statistics.php"><code>owners/modules/statistics.php</code></a></td><td>Показатели по объектам и месяцам</td></tr>
<tr><td><a href="../web/pages/about.php"><code>pages/about.php</code></a></td><td>О сервисе</td></tr>
<tr><td><a href="../web/pages/agents.php"><code>pages/agents.php</code></a></td><td>Информация для агентов</td></tr>
<tr><td><a href="../web/pages/catalog.php"><code>pages/catalog.php</code></a></td><td>Каталог и фильтры</td></tr>
<tr><td><a href="../web/pages/clients.php"><code>pages/clients.php</code></a></td><td>Информация для клиентов</td></tr>
<tr><td><a href="../web/pages/guest-dashboard.php"><code>pages/guest-dashboard.php</code></a></td><td>Кабинет гостя и шесть вкладок</td></tr>
<tr><td><a href="../web/pages/guest-register.php"><code>pages/guest-register.php</code></a></td><td>Исходная регистрация гостя</td></tr>
<tr><td><a href="../web/pages/guests.php"><code>pages/guests.php</code></a></td><td>Информация для гостей</td></tr>
<tr><td><a href="../web/pages/login.php"><code>pages/login.php</code></a></td><td>Переход к выбору кабинета</td></tr>
<tr><td><a href="../web/pages/logout.php"><code>pages/logout.php</code></a></td><td>Подтверждение и завершение сессии</td></tr>
<tr><td><a href="../web/pages/owners.php"><code>pages/owners.php</code></a></td><td>Кабинет владельца и публичная информация</td></tr>
<tr><td><a href="../web/pages/property-create.php"><code>pages/property-create.php</code></a></td><td>Исходная форма создания объекта</td></tr>
<tr><td><a href="../web/pages/property-edit.php"><code>pages/property-edit.php</code></a></td><td>Десять разделов анкеты объекта</td></tr>
<tr><td><a href="../web/pages/property.php"><code>pages/property.php</code></a></td><td>Карточка объекта</td></tr>
<tr><td><a href="../web/pages/register.php"><code>pages/register.php</code></a></td><td>Исходная форма регистрации</td></tr>
<tr><td><a href="../web/pages/search.php"><code>pages/search.php</code></a></td><td>Переход к поиску в каталоге</td></tr>
<tr><td><a href="../web/redirect-to-seo.php"><code>redirect-to-seo.php</code></a></td><td>Переход к адресу карточки по slug</td></tr>
<tr><td><a href="../web/register.php"><code>register.php</code></a></td><td>Исходная форма регистрации</td></tr>
<tr><td><a href="../web/router.php"><code>router.php</code></a></td><td>Маршрутизация страниц и ресурсов</td></tr>
<tr><td><a href="../web/save-property.php"><code>save-property.php</code></a></td><td>Исходный обработчик сохранения анкеты</td></tr>
<tr><td><a href="../web/upload-handler.php"><code>upload-handler.php</code></a></td><td>Исходный обработчик изображений</td></tr>
</tbody></table>
