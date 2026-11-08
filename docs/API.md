# Веб API

Ответы JSON читаются в сессии соответствующей роли. Подсказки и отзывы объекта доступны из публичного каталога.

<table width="100%"><thead><tr><th align="left" width="250">Адрес</th><th align="left" width="450">Назначение</th><th align="left" width="300">Параметры чтения</th></tr></thead><tbody>
<tr><td><a href="../web/api/autocomplete.php"><code>/api/autocomplete.php</code></a></td><td>Подсказки городов и названий объектов</td><td>q, type</td></tr>
<tr><td><a href="../web/api/favorites.php"><code>/api/favorites.php</code></a></td><td>Избранные объекты гостя и проверка наличия в списке</td><td>property_id</td></tr>
<tr><td><a href="../web/api/reviews.php"><code>/api/reviews.php</code></a></td><td>Отзывы объекта и личные отзывы гостя</td><td>guest_reviews, limit, page, property_id, review_id</td></tr>
<tr><td><a href="../web/api/settings.php"><code>/api/settings.php</code></a></td><td>Параметры списков выбранного кабинета</td><td>—</td></tr>
<tr><td><a href="../web/api/booking-requests.php"><code>/api/booking-requests.php</code></a></td><td>Список заявок, карточка, статус и фильтры по объекту</td><td>id, page, property_id, status</td></tr>
<tr><td><a href="../web/api/booking-messages.php"><code>/api/booking-messages.php</code></a></td><td>Сообщения выбранной заявки с проверкой доступа</td><td>request_id</td></tr>
<tr><td><a href="../web/api/chat.php"><code>/api/chat.php</code></a></td><td>Список диалогов и сообщения выбранной переписки</td><td>conversation_id, conversations, messages</td></tr>
<tr><td><a href="../web/api/delete-property.php"><code>/api/delete-property.php</code></a></td><td>Служебный обработчик удаления объекта; в демонстрации закрыт</td><td>—</td></tr>
</tbody></table>
