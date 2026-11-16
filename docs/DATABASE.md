# База данных

Полный SQL-дамп: [demo.sql](../database/demo.sql). Структура: [schema.sql](../database/schema.sql). В поставке 16 таблиц и одно представление: 6870 сохранённых записей и 300 строк представления.


<a id="admins"></a>

## admins

Администраторы. Записей: 1.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>username</code></td><td align="left" valign="top">varchar(50)</td><td align="left" valign="top">UNI · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>password</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
</tbody></table>

<a id="booking_messages"></a>

## booking_messages

Сообщения заявок. Записей: 898.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>booking_request_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>sender_type</code></td><td align="left" valign="top">enum(&#x27;guest&#x27;,&#x27;owner&#x27;)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>sender_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>message</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>attachment_path</code></td><td align="left" valign="top">varchar(500)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>attachment_name</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>is_read</code></td><td align="left" valign="top">tinyint(1)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>read_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
</tbody></table>

<a id="booking_requests"></a>

## booking_requests

Заявки на размещение. Записей: 300.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>property_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>guest_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>check_in_desired</code></td><td align="left" valign="top">date</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>check_out_desired</code></td><td align="left" valign="top">date</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>guests_count</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>initial_message</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">enum(&#x27;new&#x27;,&#x27;in_discussion&#x27;,&#x27;confirmed&#x27;,&#x27;cancelled&#x27;,&#x27;completed&#x27;)</td><td align="left" valign="top">MUL · NULL</td></tr>
<tr><td align="left" valign="top"><code>unread_by_guest</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>unread_by_owner</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top"><code>last_message_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>adults_count</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>children_count</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>expires_at</code></td><td align="left" valign="top">datetime</td><td align="left" valign="top">MUL · NULL</td></tr>
<tr><td align="left" valign="top"><code>confirmed_at</code></td><td align="left" valign="top">datetime</td><td align="left" valign="top">MUL · NULL</td></tr>
<tr><td align="left" valign="top"><code>payment_deadline</code></td><td align="left" valign="top">datetime</td><td align="left" valign="top">MUL · NULL</td></tr>
</tbody></table>

<a id="booking_requests_extended"></a>

## booking_requests_extended

Дополнительные поля заявок. Записей: 300.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>property_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>guest_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>check_in_desired</code></td><td align="left" valign="top">date</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>check_out_desired</code></td><td align="left" valign="top">date</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>guests_count</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>initial_message</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">enum(&#x27;new&#x27;,&#x27;in_discussion&#x27;,&#x27;confirmed&#x27;,&#x27;cancelled&#x27;,&#x27;completed&#x27;)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>unread_by_guest</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>unread_by_owner</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top"><code>last_message_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>adults_count</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>children_count</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>expires_at</code></td><td align="left" valign="top">datetime</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>confirmed_at</code></td><td align="left" valign="top">datetime</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>payment_deadline</code></td><td align="left" valign="top">datetime</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>property_name</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>city</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>first_name</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>last_name</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>guest_email</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>guest_phone</code></td><td align="left" valign="top">varchar(20)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>owner_first_name</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>owner_last_name</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>owner_email</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>check_in_formatted</code></td><td align="left" valign="top">varchar(10)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>check_out_formatted</code></td><td align="left" valign="top">varchar(10)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>created_formatted</code></td><td align="left" valign="top">varchar(21)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>expires_formatted</code></td><td align="left" valign="top">varchar(21)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>payment_deadline_formatted</code></td><td align="left" valign="top">varchar(21)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>nights_count</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>total_guests</code></td><td align="left" valign="top">bigint</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>effective_status</code></td><td align="left" valign="top">varchar(15)</td><td align="left" valign="top">NULL</td></tr>
</tbody></table>

<a id="bookings"></a>

## bookings

История бронирований. Записей: 300.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>property_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>guest_name</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>guest_email</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>guest_phone</code></td><td align="left" valign="top">varchar(20)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>check_in</code></td><td align="left" valign="top">date</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>check_out</code></td><td align="left" valign="top">date</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>guests_count</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>total_price</code></td><td align="left" valign="top">decimal(10,2)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">enum(&#x27;pending&#x27;,&#x27;confirmed&#x27;,&#x27;cancelled&#x27;,&#x27;completed&#x27;)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top"><code>booking_request_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
</tbody></table>

<a id="chat_conversations"></a>

## chat_conversations

Диалоги. Записей: 300.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>guest_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>property_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>owner_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">enum(&#x27;active&#x27;,&#x27;closed&#x27;)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top"><code>booking_request_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NULL</td></tr>
</tbody></table>

<a id="chat_messages"></a>

## chat_messages

Сообщения диалогов. Записей: 898.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>conversation_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>sender_type</code></td><td align="left" valign="top">enum(&#x27;guest&#x27;,&#x27;owner&#x27;)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>sender_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>message</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>is_read</code></td><td align="left" valign="top">tinyint(1)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
</tbody></table>

<a id="favorites"></a>

## favorites

Избранное. Записей: 195.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>guest_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>property_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
</tbody></table>

<a id="guest_reviews"></a>

## guest_reviews

Отзывы гостей. Записей: 52.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>guest_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>property_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>rating</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>review_text</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>

<a id="guests"></a>

## guests

Гости. Записей: 39.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>first_name</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>last_name</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>middle_name</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>email</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">UNI · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>phone</code></td><td align="left" valign="top">varchar(20)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>citizenship</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>passport_series</code></td><td align="left" valign="top">varchar(10)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>passport_number</code></td><td align="left" valign="top">varchar(20)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>birth_date</code></td><td align="left" valign="top">date</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>password_hash</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top"><code>is_active</code></td><td align="left" valign="top">tinyint(1)</td><td align="left" valign="top">NULL</td></tr>
</tbody></table>

<a id="owners"></a>

## owners

Собственники. Записей: 4.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>email</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">UNI · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>password</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>first_name</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>last_name</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>phone</code></td><td align="left" valign="top">varchar(20)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>company_name</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>inn</code></td><td align="left" valign="top">varchar(12)</td><td align="left" valign="top">UNI · NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top"><code>is_verified</code></td><td align="left" valign="top">tinyint(1)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">enum(&#x27;active&#x27;,&#x27;pending&#x27;,&#x27;blocked&#x27;)</td><td align="left" valign="top">NULL</td></tr>
</tbody></table>

<a id="properties"></a>

## properties

Объекты размещения. Записей: 313.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>owner_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>name</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>slug</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">UNI · NULL</td></tr>
<tr><td align="left" valign="top"><code>name_en</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>description</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>type</code></td><td align="left" valign="top">enum(&#x27;hotel&#x27;,&#x27;apartment&#x27;,&#x27;apart-hotel&#x27;,&#x27;guesthouse&#x27;,&#x27;hostel&#x27;,&#x27;villa&#x27;,&#x27;cottage&#x27;,&#x27;camping&#x27;,&#x27;sanatorium&#x27;,&#x27;pension&#x27;)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>official_stars</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>registry_number</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>opening_year</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>floors_count</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>rooms_total</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>staff_languages</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>has_reception</code></td><td align="left" valign="top">tinyint(1)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>reception_hours</code></td><td align="left" valign="top">varchar(50)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>self_checkin_enabled</code></td><td align="left" valign="top">tinyint(1)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>self_checkin_instructions</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>address</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>city</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>region</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>latitude</code></td><td align="left" valign="top">decimal(10,8)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>longitude</code></td><td align="left" valign="top">decimal(11,8)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>rooms_count</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>price_per_night</code></td><td align="left" valign="top">decimal(10,2)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>amenities</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>images</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>status</code></td><td align="left" valign="top">enum(&#x27;draft&#x27;,&#x27;pending&#x27;,&#x27;active&#x27;,&#x27;blocked&#x27;)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top"><code>phones</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>emails</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>website</code></td><td align="left" valign="top">varchar(500)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>messengers</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>socials</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>address_country</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>address_region</code></td><td align="left" valign="top">varchar(200)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>address_city</code></td><td align="left" valign="top">varchar(200)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>address_street</code></td><td align="left" valign="top">varchar(300)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>address_house</code></td><td align="left" valign="top">varchar(50)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>address_postal_code</code></td><td align="left" valign="top">varchar(10)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>distance_to_center</code></td><td align="left" valign="top">decimal(5,2)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>poi_list</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>nearby_list</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>parking_data</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>price_from_rub</code></td><td align="left" valign="top">decimal(10,2)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>tourist_tax</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>payment_conditions</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>payment_methods</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>room_categories</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>outlets_count</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>outlets</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>breakfast</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>room_service</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>banquet_catering</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>services_infrastructure</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>short_description</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>full_description</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>gallery</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>checkin_checkout</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>early_late_policy</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>children_extra_beds</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>pets_policy</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>guest_documents</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>cancellation_prepayment</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>deposits_fees</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>source_notes</code></td><td align="left" valign="top">json</td><td align="left" valign="top">NULL</td></tr>
</tbody></table>

<a id="property_blocks"></a>

## property_blocks

Десять разделов анкеты объекта. Записей: 3130.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>property_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>block_number</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>block_data</code></td><td align="left" valign="top">longtext</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>is_completed</code></td><td align="left" valign="top">tinyint(1)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>

<a id="property_images"></a>

## property_images

Фотографии и обложки. Записей: 345.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>property_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>filename</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>original_name</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>file_path</code></td><td align="left" valign="top">varchar(500)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>file_size</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>mime_type</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>sort_order</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>caption</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>is_cover</code></td><td align="left" valign="top">tinyint(1)</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>

<a id="reviews"></a>

## reviews

Отзывы объектов. Записей: 52.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>property_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>booking_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">MUL · NULL</td></tr>
<tr><td align="left" valign="top"><code>guest_name</code></td><td align="left" valign="top">varchar(255)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>rating</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>comment</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>is_approved</code></td><td align="left" valign="top">tinyint(1)</td><td align="left" valign="top">NULL</td></tr>
</tbody></table>

<a id="system_settings"></a>

## system_settings

Параметры сервиса. Записей: 4.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>setting_key</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">UNI · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>setting_value</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>description</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>

<a id="user_settings"></a>

## user_settings

Настройки пользователей. Записей: 39.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свойства</th></tr></thead><tbody>
<tr><td align="left" valign="top"><code>id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top"><code>user_type</code></td><td align="left" valign="top">enum(&#x27;guest&#x27;,&#x27;owner&#x27;)</td><td align="left" valign="top">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>user_id</code></td><td align="left" valign="top">int</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>setting_key</code></td><td align="left" valign="top">varchar(100)</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>setting_value</code></td><td align="left" valign="top">text</td><td align="left" valign="top">NOT NULL</td></tr>
<tr><td align="left" valign="top"><code>created_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top"><code>updated_at</code></td><td align="left" valign="top">timestamp</td><td align="left" valign="top">NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>
