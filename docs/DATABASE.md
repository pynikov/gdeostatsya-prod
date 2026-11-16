# База данных

Полный SQL-дамп: [demo.sql](../database/demo.sql). Структура: [schema.sql](../database/schema.sql). В поставке 16 таблиц и одно представление: 6870 сохранённых записей и 300 строк представления.


<a id="admins"></a>

## admins

Администраторы. Записей: 1.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><code>username</code></td><td align="left" valign="top" width="67%">varchar(50) · UNI · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>password</code></td><td align="left" valign="top" width="67%">varchar(255) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
</tbody></table>

<a id="booking_messages"></a>

## booking_messages

Сообщения заявок. Записей: 898.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="booking_request_id">booki…id</a></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="sender_type">sender type</a></td><td align="left" valign="top" width="67%">enum(&#x27;guest&#x27;, &#x27;owner&#x27;) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>sender_id</code></td><td align="left" valign="top" width="67%">int · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>message</code></td><td align="left" valign="top" width="67%">text · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="attachment_path">attac…th</a></td><td align="left" valign="top" width="67%">varchar(500) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="attachment_name">attac…me</a></td><td align="left" valign="top" width="67%">varchar(255) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_read</code></td><td align="left" valign="top" width="67%">tinyint(1) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>read_at</code></td><td align="left" valign="top" width="67%">timestamp · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
</tbody></table>

<a id="booking_requests"></a>

## booking_requests

Заявки на размещение. Записей: 300.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="property_id">property id</a></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>guest_id</code></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="check_in_desired">check…ed</a></td><td align="left" valign="top" width="67%">date · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="check_out_desired">check…ed</a></td><td align="left" valign="top" width="67%">date · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="guests_count">guest…nt</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="initial_message">initi…ge</a></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%">enum(&#x27;new&#x27;, &#x27;in_discussion&#x27;, &#x27;confirmed&#x27;, &#x27;cancelled&#x27;, &#x27;completed&#x27;) · MUL · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="unread_by_guest">unrea…st</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="unread_by_owner">unrea…er</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="last_message_at">last_…at</a></td><td align="left" valign="top" width="67%">timestamp · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="adults_count">adult…nt</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="children_count">child…nt</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="expires_at">expires at</a></td><td align="left" valign="top" width="67%">datetime · MUL · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="confirmed_at">confi…at</a></td><td align="left" valign="top" width="67%">datetime · MUL · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="payment_deadline">payme…ne</a></td><td align="left" valign="top" width="67%">datetime · MUL · NULL</td></tr>
</tbody></table>

<a id="booking_requests_extended"></a>

## booking_requests_extended

Дополнительные поля заявок. Записей: 300.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="property_id">property id</a></td><td align="left" valign="top" width="67%">int · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>guest_id</code></td><td align="left" valign="top" width="67%">int · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="check_in_desired">check…ed</a></td><td align="left" valign="top" width="67%">date · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="check_out_desired">check…ed</a></td><td align="left" valign="top" width="67%">date · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="guests_count">guest…nt</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="initial_message">initi…ge</a></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%">enum(&#x27;new&#x27;, &#x27;in_discussion&#x27;, &#x27;confirmed&#x27;, &#x27;cancelled&#x27;, &#x27;completed&#x27;) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="unread_by_guest">unrea…st</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="unread_by_owner">unrea…er</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="last_message_at">last_…at</a></td><td align="left" valign="top" width="67%">timestamp · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="adults_count">adult…nt</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="children_count">child…nt</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="expires_at">expires at</a></td><td align="left" valign="top" width="67%">datetime · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="confirmed_at">confi…at</a></td><td align="left" valign="top" width="67%">datetime · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="payment_deadline">payme…ne</a></td><td align="left" valign="top" width="67%">datetime · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="property_name">prope…me</a></td><td align="left" valign="top" width="67%">varchar(255) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>city</code></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="first_name">first name</a></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>last_name</code></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="guest_email">guest email</a></td><td align="left" valign="top" width="67%">varchar(255) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="guest_phone">guest phone</a></td><td align="left" valign="top" width="67%">varchar(20) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="owner_first_name">owner…me</a></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="owner_last_name">owner…me</a></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="owner_email">owner email</a></td><td align="left" valign="top" width="67%">varchar(255) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="check_in_formatted">check…ed</a></td><td align="left" valign="top" width="67%">varchar(10) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="check_out_formatted">check…ed</a></td><td align="left" valign="top" width="67%">varchar(10) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_formatted">creat…ed</a></td><td align="left" valign="top" width="67%">varchar(21) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="expires_formatted">expir…ed</a></td><td align="left" valign="top" width="67%">varchar(21) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="payment_deadline_formatted">payme…ed</a></td><td align="left" valign="top" width="67%">varchar(21) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="nights_count">night…nt</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="total_guests">total…ts</a></td><td align="left" valign="top" width="67%">bigint · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="effective_status">effec…us</a></td><td align="left" valign="top" width="67%">varchar(15) · NULL</td></tr>
</tbody></table>

<a id="bookings"></a>

## bookings

История бронирований. Записей: 300.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="property_id">property id</a></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="guest_name">guest name</a></td><td align="left" valign="top" width="67%">varchar(255) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="guest_email">guest email</a></td><td align="left" valign="top" width="67%">varchar(255) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="guest_phone">guest phone</a></td><td align="left" valign="top" width="67%">varchar(20) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>check_in</code></td><td align="left" valign="top" width="67%">date · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>check_out</code></td><td align="left" valign="top" width="67%">date · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="guests_count">guest…nt</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="total_price">total price</a></td><td align="left" valign="top" width="67%">decimal(10,2) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%">enum(&#x27;pending&#x27;, &#x27;confirmed&#x27;, &#x27;cancelled&#x27;, &#x27;completed&#x27;) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="booking_request_id">booki…id</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
</tbody></table>

<a id="chat_conversations"></a>

## chat_conversations

Диалоги. Записей: 300.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><code>guest_id</code></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="property_id">property id</a></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>owner_id</code></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%">enum(&#x27;active&#x27;, &#x27;closed&#x27;) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="booking_request_id">booki…id</a></td><td align="left" valign="top" width="67%">int · MUL · NULL</td></tr>
</tbody></table>

<a id="chat_messages"></a>

## chat_messages

Сообщения диалогов. Записей: 898.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="conversation_id">conve…id</a></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="sender_type">sender type</a></td><td align="left" valign="top" width="67%">enum(&#x27;guest&#x27;, &#x27;owner&#x27;) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>sender_id</code></td><td align="left" valign="top" width="67%">int · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>message</code></td><td align="left" valign="top" width="67%">text · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_read</code></td><td align="left" valign="top" width="67%">tinyint(1) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
</tbody></table>

<a id="favorites"></a>

## favorites

Избранное. Записей: 195.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><code>guest_id</code></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="property_id">property id</a></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
</tbody></table>

<a id="guest_reviews"></a>

## guest_reviews

Отзывы гостей. Записей: 52.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><code>guest_id</code></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="property_id">property id</a></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>rating</code></td><td align="left" valign="top" width="67%">int · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="review_text">review text</a></td><td align="left" valign="top" width="67%">text · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>

<a id="guests"></a>

## guests

Гости. Записей: 39.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="first_name">first name</a></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>last_name</code></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="middle_name">middle name</a></td><td align="left" valign="top" width="67%">varchar(100) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%">varchar(255) · UNI · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>phone</code></td><td align="left" valign="top" width="67%">varchar(20) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>citizenship</code></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="passport_series">passp…es</a></td><td align="left" valign="top" width="67%">varchar(10) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="passport_number">passp…er</a></td><td align="left" valign="top" width="67%">varchar(20) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="birth_date">birth date</a></td><td align="left" valign="top" width="67%">date · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="password_hash">passw…sh</a></td><td align="left" valign="top" width="67%">varchar(255) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_active</code></td><td align="left" valign="top" width="67%">tinyint(1) · NULL</td></tr>
</tbody></table>

<a id="owners"></a>

## owners

Собственники. Записей: 4.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><code>email</code></td><td align="left" valign="top" width="67%">varchar(255) · UNI · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>password</code></td><td align="left" valign="top" width="67%">varchar(255) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="first_name">first name</a></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>last_name</code></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>phone</code></td><td align="left" valign="top" width="67%">varchar(20) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="company_name">compa…me</a></td><td align="left" valign="top" width="67%">varchar(255) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>inn</code></td><td align="left" valign="top" width="67%">varchar(12) · UNI · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="is_verified">is verified</a></td><td align="left" valign="top" width="67%">tinyint(1) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%">enum(&#x27;active&#x27;, &#x27;pending&#x27;, &#x27;blocked&#x27;) · NULL</td></tr>
</tbody></table>

<a id="properties"></a>

## properties

Объекты размещения. Записей: 313.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><code>owner_id</code></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>name</code></td><td align="left" valign="top" width="67%">varchar(255) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>slug</code></td><td align="left" valign="top" width="67%">varchar(255) · UNI · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>name_en</code></td><td align="left" valign="top" width="67%">varchar(255) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>description</code></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>type</code></td><td align="left" valign="top" width="67%">enum(&#x27;hotel&#x27;, &#x27;apartment&#x27;, &#x27;apart-hotel&#x27;, &#x27;guesthouse&#x27;, &#x27;hostel&#x27;, &#x27;villa&#x27;, &#x27;cottage&#x27;, &#x27;camping&#x27;, &#x27;sanatorium&#x27;, &#x27;pension&#x27;) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="official_stars">offic…rs</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="registry_number">regis…er</a></td><td align="left" valign="top" width="67%">varchar(100) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="opening_year">openi…ar</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="floors_count">floor…nt</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="rooms_total">rooms total</a></td><td align="left" valign="top" width="67%">int · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="staff_languages">staff…es</a></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="has_reception">has_r…on</a></td><td align="left" valign="top" width="67%">tinyint(1) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="reception_hours">recep…rs</a></td><td align="left" valign="top" width="67%">varchar(50) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="self_checkin_enabled">self_…ed</a></td><td align="left" valign="top" width="67%">tinyint(1) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="self_checkin_instructions">self_…ns</a></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>address</code></td><td align="left" valign="top" width="67%">text · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>city</code></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>region</code></td><td align="left" valign="top" width="67%">varchar(100) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>latitude</code></td><td align="left" valign="top" width="67%">decimal(10,8) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>longitude</code></td><td align="left" valign="top" width="67%">decimal(11,8) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="rooms_count">rooms count</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="price_per_night">price…ht</a></td><td align="left" valign="top" width="67%">decimal(10,2) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>amenities</code></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>images</code></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>status</code></td><td align="left" valign="top" width="67%">enum(&#x27;draft&#x27;, &#x27;pending&#x27;, &#x27;active&#x27;, &#x27;blocked&#x27;) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td align="left" valign="top" width="33%"><code>phones</code></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>emails</code></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>website</code></td><td align="left" valign="top" width="67%">varchar(500) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>messengers</code></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>socials</code></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="address_country">addre…ry</a></td><td align="left" valign="top" width="67%">varchar(100) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="address_region">addre…on</a></td><td align="left" valign="top" width="67%">varchar(200) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="address_city">addre…ty</a></td><td align="left" valign="top" width="67%">varchar(200) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="address_street">addre…et</a></td><td align="left" valign="top" width="67%">varchar(300) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="address_house">addre…se</a></td><td align="left" valign="top" width="67%">varchar(50) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="address_postal_code">addre…de</a></td><td align="left" valign="top" width="67%">varchar(10) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="distance_to_center">dista…er</a></td><td align="left" valign="top" width="67%">decimal(5,2) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>poi_list</code></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="nearby_list">nearby list</a></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="parking_data">parki…ta</a></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="price_from_rub">price…ub</a></td><td align="left" valign="top" width="67%">decimal(10,2) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="tourist_tax">tourist tax</a></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="payment_conditions">payme…ns</a></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="payment_methods">payme…ds</a></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="room_categories">room_…es</a></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="outlets_count">outle…nt</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>outlets</code></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>breakfast</code></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="room_service">room_…ce</a></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="banquet_catering">banqu…ng</a></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="services_infrastructure">servi…re</a></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="short_description">short…on</a></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="full_description">full_…on</a></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>gallery</code></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="checkin_checkout">check…ut</a></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="early_late_policy">early…cy</a></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="children_extra_beds">child…ds</a></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="pets_policy">pets policy</a></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="guest_documents">guest…ts</a></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="cancellation_prepayment">cance…nt</a></td><td align="left" valign="top" width="67%">longtext · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="deposits_fees">depos…es</a></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="source_notes">sourc…es</a></td><td align="left" valign="top" width="67%">json · NULL</td></tr>
</tbody></table>

<a id="property_blocks"></a>

## property_blocks

Десять разделов анкеты объекта. Записей: 3130.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="property_id">property id</a></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="block_number">block…er</a></td><td align="left" valign="top" width="67%">int · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="block_data">block data</a></td><td align="left" valign="top" width="67%">longtext · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="is_completed">is_co…ed</a></td><td align="left" valign="top" width="67%">tinyint(1) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>

<a id="property_images"></a>

## property_images

Фотографии и обложки. Записей: 345.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="property_id">property id</a></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>filename</code></td><td align="left" valign="top" width="67%">varchar(255) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="original_name">origi…me</a></td><td align="left" valign="top" width="67%">varchar(255) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>file_path</code></td><td align="left" valign="top" width="67%">varchar(500) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>file_size</code></td><td align="left" valign="top" width="67%">int · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>mime_type</code></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="sort_order">sort order</a></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>caption</code></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>is_cover</code></td><td align="left" valign="top" width="67%">tinyint(1) · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>

<a id="reviews"></a>

## reviews

Отзывы объектов. Записей: 52.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="property_id">property id</a></td><td align="left" valign="top" width="67%">int · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="booking_id">booking id</a></td><td align="left" valign="top" width="67%">int · MUL · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="guest_name">guest name</a></td><td align="left" valign="top" width="67%">varchar(255) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>rating</code></td><td align="left" valign="top" width="67%">int · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>comment</code></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="is_approved">is approved</a></td><td align="left" valign="top" width="67%">tinyint(1) · NULL</td></tr>
</tbody></table>

<a id="system_settings"></a>

## system_settings

Параметры сервиса. Записей: 4.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="setting_key">setting key</a></td><td align="left" valign="top" width="67%">varchar(100) · UNI · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="setting_value">setti…ue</a></td><td align="left" valign="top" width="67%">text · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>description</code></td><td align="left" valign="top" width="67%">text · NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>

<a id="user_settings"></a>

## user_settings

Настройки пользователей. Записей: 39.

<table width="100%"><thead><tr><th width="330" align="left">Столбец</th><th width="670" align="left">Опре&shy;деление</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%"><code>id</code></td><td align="left" valign="top" width="67%">int · PRI · NOT NULL · auto_increment</td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_type</code></td><td align="left" valign="top" width="67%">enum(&#x27;guest&#x27;, &#x27;owner&#x27;) · MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><code>user_id</code></td><td align="left" valign="top" width="67%">int · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="setting_key">setting key</a></td><td align="left" valign="top" width="67%">varchar(100) · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="setting_value">setti…ue</a></td><td align="left" valign="top" width="67%">text · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="created_at">created at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED</td></tr>
<tr><td align="left" valign="top" width="33%"><a href="../database/schema.sql" title="updated_at">updated at</a></td><td align="left" valign="top" width="67%">timestamp · NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>
