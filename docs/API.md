# Веб API

Все восемь адресов возвращают JSON при корректной конфигурации сайта. Поддерживаемый метод чтения — `GET`; параметры передаются в строке запроса. Для кабинетных данных нужна сессия соответствующей демонстрационной роли. Доступ к чужой заявке или переписке проверяется отдельно от входа.

В этом выпуске общие данные доступны только для чтения. `POST`, `PUT`, `PATCH` и `DELETE` закрыты общим серверным контролем до прикладных обработчиков. Исключения для входа и выхода не являются API изменения данных. `HEAD` не заменяет `GET`: часть обработчиков отвечает на него `405`.

## Обработчики и ответы

<table width="100%"><thead><tr><th align="left" width="240">Адрес и метод</th><th align="left" width="160">Доступ</th><th align="left" width="270">Параметры</th><th align="left" width="330">Успешный ответ</th></tr></thead><tbody>
<tr><td align="left" valign="top"><a href="../web/api/autocomplete.php"><code>GET /api/autocomplete.php</code></a></td><td align="left" valign="top">Публичный</td><td align="left" valign="top"><code>q</code> — строка; <code>type</code>: <code>cities</code> или <code>names</code>.</td><td align="left" valign="top">Массив объектов <code>{&quot;value&quot;:&quot;Казань&quot;,&quot;label&quot;:&quot;Казань&quot;}</code>, не более 10 записей. Пустой запрос, неизвестный тип и отсутствие совпадений дают <code>[]</code>.</td></tr>
<tr><td align="left" valign="top"><a href="../web/api/favorites.php"><code>GET /api/favorites.php</code></a></td><td align="left" valign="top">Гость</td><td align="left" valign="top">Без параметров — список; <code>property_id</code> — отдельный объект.</td><td align="left" valign="top"><code>{&quot;favorites&quot;:[...]}</code> либо <code>{&quot;is_favorite&quot;:true}</code>. В списке есть поля объекта, <code>favorite_date</code> и <code>main_image</code>.</td></tr>
<tr><td align="left" valign="top"><a href="../web/api/reviews.php"><code>GET /api/reviews.php</code></a></td><td align="left" valign="top">Публичный список объекта; собственные отзывы — гость</td><td align="left" valign="top"><code>property_id</code> либо <code>guest_reviews=1</code>; <code>page</code>, <code>limit</code> от 1 до 50.</td><td align="left" valign="top"><code>{&quot;success&quot;:true,&quot;reviews&quot;:[...],&quot;pagination&quot;:{&quot;page&quot;:1,&quot;limit&quot;:10,&quot;total&quot;:0,&quot;pages&quot;:0}}</code>. Отзывы содержат текст, рейтинг, дату и сведения об авторе.</td></tr>
<tr><td align="left" valign="top"><a href="../web/api/settings.php"><code>GET /api/settings.php</code></a></td><td align="left" valign="top">Гость или собственник</td><td align="left" valign="top">Нет.</td><td align="left" valign="top"><code>{&quot;success&quot;:true,&quot;settings&quot;:{&quot;pagination_limit&quot;:&quot;12&quot;,&quot;system&quot;:{...},&quot;user&quot;:{...}}}</code>. Значения берутся из настроек роли и системных значений.</td></tr>
<tr><td align="left" valign="top"><a href="../web/api/booking-requests.php"><code>GET /api/booking-requests.php</code></a></td><td align="left" valign="top">Гость или собственник, только свои заявки</td><td align="left" valign="top"><code>id</code> — карточка; для списка <code>page</code>, <code>property_id</code>, <code>status</code>: <code>all</code>, <code>new</code>, <code>in_discussion</code>, <code>confirmed</code>, <code>cancelled</code>, <code>completed</code>.</td><td align="left" valign="top">Карточка: <code>{&quot;success&quot;:true,&quot;request&quot;:{...}}</code>. Список: <code>{&quot;success&quot;:true,&quot;requests&quot;:[...],&quot;pagination&quot;:{&quot;current_page&quot;:1,&quot;total_pages&quot;:1,&quot;total_items&quot;:1,&quot;items_per_page&quot;:12}}</code>. Размер страницы зависит от настроек роли.</td></tr>
<tr><td align="left" valign="top"><a href="../web/api/booking-messages.php"><code>GET /api/booking-messages.php</code></a></td><td align="left" valign="top">Гость или собственник с доступом к заявке</td><td align="left" valign="top"><code>request_id</code> — положительный идентификатор заявки.</td><td align="left" valign="top"><code>{&quot;success&quot;:true,&quot;messages&quot;:[...]}</code>. Сообщения отсортированы по дате; есть поля <code>sender_name</code>, <code>created_formatted</code>, <code>is_mine</code>.</td></tr>
<tr><td align="left" valign="top"><a href="../web/api/chat.php"><code>GET /api/chat.php</code></a></td><td align="left" valign="top">Гость или собственник, только свои диалоги</td><td align="left" valign="top"><code>conversations=1</code> — список; <code>messages=1&amp;conversation_id=1</code> — сообщения.</td><td align="left" valign="top"><code>{&quot;success&quot;:true,&quot;conversations&quot;:[...]}</code> либо <code>{&quot;success&quot;:true,&quot;messages&quot;:[...]}</code>. Чтение не изменяет отметки сообщений.</td></tr>
<tr><td align="left" valign="top"><a href="../web/api/delete-property.php"><code>Закрыт /api/delete-property.php</code></a></td><td align="left" valign="top">Все роли</td><td align="left" valign="top">Не принимаются.</td><td align="left" valign="top">Успешного ответа нет: <code>403</code> до вызова удаления объекта.</td></tr>
</tbody></table>

Примеры показывают форму ответа: многоточия обозначают записи, а не буквальные значения JSON. Поля отзывов `can_edit` и `is_own_review` описывают запись, но не разрешают изменение в демонстрации. Подсказки также возвращают `[]` при внутренней ошибке получения данных; этот ответ не подтверждает доступность хранилища.

## Отказы и ограничения

Общий контроль доступа формирует ответ вида:

```json
{"success":false,"error":"Для просмотра войдите в демонстрационный кабинет.","demo_readonly":true}
```

Прикладной обработчик может вернуть более короткую форму `{"error":"Необходима авторизация"}`. Проверяйте HTTP-статус и поле `error`, а не наличие одинакового набора ключей у всех обработчиков.

<table width="100%"><thead><tr><th width="330" align="left">Статус</th><th width="670" align="left">Причина</th></tr></thead><tbody>
<tr><td align="right" valign="top" width="33%"><code>200</code></td><td align="left" valign="top" width="67%">Успе<wbr>шное чтение; пустой список допу<wbr>стим. Ошибка подска<wbr>зок имеет отде<wbr>льно опи<wbr>санное пове<wbr>дение.</td></tr>
<tr><td align="right" valign="top" width="33%"><code>400</code></td><td align="left" valign="top" width="67%">Нет обя<wbr>зате<wbr>льного иде<wbr>нти<wbr>фика<wbr>тора или вида запроса; неве<wbr>рный формат,<wbr> массив вместо строки,<wbr> слишком длинное зна<wbr>чение или стра<wbr>ница больше 1000.</td></tr>
<tr><td align="right" valign="top" width="33%"><code>401</code></td><td align="left" valign="top" width="67%">Нет нео<wbr>бхо<wbr>димой сессии гостя или собс<wbr>тве<wbr>нника. Публи<wbr>чные подска<wbr>зки и отзывы по <code>prope<wbr>rty_<wbr>id</code> досту<wbr>пны без входа.</td></tr>
<tr><td align="right" valign="top" width="33%"><code>403</code></td><td align="left" valign="top" width="67%">Недо<wbr>ста<wbr>точная роль,<wbr> чужая заявка или пере<wbr>писка,<wbr> опе<wbr>рация изме<wbr>нения либо закры<wbr>тое уда<wbr>ление.</td></tr>
<tr><td align="right" valign="top" width="33%"><code>404</code></td><td align="left" valign="top" width="67%">Неи<wbr>зве<wbr>стный адрес,<wbr> закры<wbr>тый слу<wbr>жебный ресурс или отсу<wbr>тству<wbr>ющая заявка при чтении карто<wbr>чки.</td></tr>
<tr><td align="right" valign="top" width="33%"><code>405</code></td><td align="left" valign="top" width="67%">Метод не подде<wbr>ржан обра<wbr>ботчи<wbr>ком,<wbr> включая <code>HEAD</code> у части адресов. Запись может быть откло<wbr>нена раньше с <code>403</code>.</td></tr>
<tr><td align="left" valign="top" width="33%"><code>500</code> / <code>503</code></td><td align="left" valign="top" width="67%">Ошибка обра<wbr>ботки или недо<wbr>сту<wbr>пность конфи<wbr>гурации/хра<wbr>нилища. При отсу<wbr>тствии закры<wbr>той конфи<wbr>гурации возмо<wbr>жен тексто<wbr>вый <code>503</code>; он не явля<wbr>ется успе<wbr>шным JSON-резу<wbr>льтатом.</td></tr>
</tbody></table>

## Канонические адреса страниц

API не индексируется. `/about` — канонический адрес для `/about.php` и `/pages/about.php`. Каталог использует `/catalog` без поисковых фильтров; карточка — сохранённый безопасный `slug`, а при его отсутствии — `/property?id=…`. Кабинеты сохраняют собственные адреса с запретом индексации. Параметры отслеживания и HTTP-заголовок `Host` не используются для формирования canonical.
