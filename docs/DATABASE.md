# База данных

Полный SQL-дамп: [demo.sql](../database/demo.sql). Структура: [schema.sql](../database/schema.sql). В поставке 16 таблиц и одно представление: 6870 сохранённых записей и 300 строк представления.


<a id="admins"></a>

## admins

Администраторы. Записей: 1.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>username</code></td><td>varchar(50)</td><td>UNI · NOT NULL</td></tr>
<tr><td><code>password</code></td><td>varchar(255)</td><td>NOT NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
</tbody></table>

<a id="booking_messages"></a>

## booking_messages

Сообщения заявок. Записей: 898.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>booking_request_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>sender_type</code></td><td>enum(&#x27;guest&#x27;,&#x27;owner&#x27;)</td><td>NOT NULL</td></tr>
<tr><td><code>sender_id</code></td><td>int</td><td>NOT NULL</td></tr>
<tr><td><code>message</code></td><td>text</td><td>NOT NULL</td></tr>
<tr><td><code>attachment_path</code></td><td>varchar(500)</td><td>NULL</td></tr>
<tr><td><code>attachment_name</code></td><td>varchar(255)</td><td>NULL</td></tr>
<tr><td><code>is_read</code></td><td>tinyint(1)</td><td>NULL</td></tr>
<tr><td><code>read_at</code></td><td>timestamp</td><td>NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
</tbody></table>

<a id="booking_requests"></a>

## booking_requests

Заявки на размещение. Записей: 300.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>property_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>guest_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>check_in_desired</code></td><td>date</td><td>NOT NULL</td></tr>
<tr><td><code>check_out_desired</code></td><td>date</td><td>NOT NULL</td></tr>
<tr><td><code>guests_count</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>initial_message</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>status</code></td><td>enum(&#x27;new&#x27;,&#x27;in_discussion&#x27;,&#x27;confirmed&#x27;,&#x27;cancelled&#x27;,&#x27;completed&#x27;)</td><td>MUL · NULL</td></tr>
<tr><td><code>unread_by_guest</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>unread_by_owner</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>updated_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td><code>last_message_at</code></td><td>timestamp</td><td>NULL</td></tr>
<tr><td><code>adults_count</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>children_count</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>expires_at</code></td><td>datetime</td><td>MUL · NULL</td></tr>
<tr><td><code>confirmed_at</code></td><td>datetime</td><td>MUL · NULL</td></tr>
<tr><td><code>payment_deadline</code></td><td>datetime</td><td>MUL · NULL</td></tr>
</tbody></table>

<a id="booking_requests_extended"></a>

## booking_requests_extended

Дополнительные поля заявок. Записей: 300.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>NOT NULL</td></tr>
<tr><td><code>property_id</code></td><td>int</td><td>NOT NULL</td></tr>
<tr><td><code>guest_id</code></td><td>int</td><td>NOT NULL</td></tr>
<tr><td><code>check_in_desired</code></td><td>date</td><td>NOT NULL</td></tr>
<tr><td><code>check_out_desired</code></td><td>date</td><td>NOT NULL</td></tr>
<tr><td><code>guests_count</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>initial_message</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>status</code></td><td>enum(&#x27;new&#x27;,&#x27;in_discussion&#x27;,&#x27;confirmed&#x27;,&#x27;cancelled&#x27;,&#x27;completed&#x27;)</td><td>NULL</td></tr>
<tr><td><code>unread_by_guest</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>unread_by_owner</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>updated_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td><code>last_message_at</code></td><td>timestamp</td><td>NULL</td></tr>
<tr><td><code>adults_count</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>children_count</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>expires_at</code></td><td>datetime</td><td>NULL</td></tr>
<tr><td><code>confirmed_at</code></td><td>datetime</td><td>NULL</td></tr>
<tr><td><code>payment_deadline</code></td><td>datetime</td><td>NULL</td></tr>
<tr><td><code>property_name</code></td><td>varchar(255)</td><td>NOT NULL</td></tr>
<tr><td><code>city</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>first_name</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>last_name</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>guest_email</code></td><td>varchar(255)</td><td>NOT NULL</td></tr>
<tr><td><code>guest_phone</code></td><td>varchar(20)</td><td>NOT NULL</td></tr>
<tr><td><code>owner_first_name</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>owner_last_name</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>owner_email</code></td><td>varchar(255)</td><td>NOT NULL</td></tr>
<tr><td><code>check_in_formatted</code></td><td>varchar(10)</td><td>NULL</td></tr>
<tr><td><code>check_out_formatted</code></td><td>varchar(10)</td><td>NULL</td></tr>
<tr><td><code>created_formatted</code></td><td>varchar(21)</td><td>NULL</td></tr>
<tr><td><code>expires_formatted</code></td><td>varchar(21)</td><td>NULL</td></tr>
<tr><td><code>payment_deadline_formatted</code></td><td>varchar(21)</td><td>NULL</td></tr>
<tr><td><code>nights_count</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>total_guests</code></td><td>bigint</td><td>NULL</td></tr>
<tr><td><code>effective_status</code></td><td>varchar(15)</td><td>NULL</td></tr>
</tbody></table>

<a id="bookings"></a>

## bookings

История бронирований. Записей: 300.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>property_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>guest_name</code></td><td>varchar(255)</td><td>NOT NULL</td></tr>
<tr><td><code>guest_email</code></td><td>varchar(255)</td><td>NOT NULL</td></tr>
<tr><td><code>guest_phone</code></td><td>varchar(20)</td><td>NULL</td></tr>
<tr><td><code>check_in</code></td><td>date</td><td>NOT NULL</td></tr>
<tr><td><code>check_out</code></td><td>date</td><td>NOT NULL</td></tr>
<tr><td><code>guests_count</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>total_price</code></td><td>decimal(10,2)</td><td>NOT NULL</td></tr>
<tr><td><code>status</code></td><td>enum(&#x27;pending&#x27;,&#x27;confirmed&#x27;,&#x27;cancelled&#x27;,&#x27;completed&#x27;)</td><td>NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>updated_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td><code>booking_request_id</code></td><td>int</td><td>NULL</td></tr>
</tbody></table>

<a id="chat_conversations"></a>

## chat_conversations

Диалоги. Записей: 300.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>guest_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>property_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>owner_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>status</code></td><td>enum(&#x27;active&#x27;,&#x27;closed&#x27;)</td><td>NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>updated_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td><code>booking_request_id</code></td><td>int</td><td>MUL · NULL</td></tr>
</tbody></table>

<a id="chat_messages"></a>

## chat_messages

Сообщения диалогов. Записей: 898.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>conversation_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>sender_type</code></td><td>enum(&#x27;guest&#x27;,&#x27;owner&#x27;)</td><td>NOT NULL</td></tr>
<tr><td><code>sender_id</code></td><td>int</td><td>NOT NULL</td></tr>
<tr><td><code>message</code></td><td>text</td><td>NOT NULL</td></tr>
<tr><td><code>is_read</code></td><td>tinyint(1)</td><td>NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
</tbody></table>

<a id="favorites"></a>

## favorites

Избранное. Записей: 195.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>guest_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>property_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
</tbody></table>

<a id="guest_reviews"></a>

## guest_reviews

Отзывы гостей. Записей: 52.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>guest_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>property_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>rating</code></td><td>int</td><td>NOT NULL</td></tr>
<tr><td><code>review_text</code></td><td>text</td><td>NOT NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>updated_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>

<a id="guests"></a>

## guests

Гости. Записей: 39.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>first_name</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>last_name</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>middle_name</code></td><td>varchar(100)</td><td>NULL</td></tr>
<tr><td><code>email</code></td><td>varchar(255)</td><td>UNI · NOT NULL</td></tr>
<tr><td><code>phone</code></td><td>varchar(20)</td><td>NOT NULL</td></tr>
<tr><td><code>citizenship</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>passport_series</code></td><td>varchar(10)</td><td>NOT NULL</td></tr>
<tr><td><code>passport_number</code></td><td>varchar(20)</td><td>NOT NULL</td></tr>
<tr><td><code>birth_date</code></td><td>date</td><td>NOT NULL</td></tr>
<tr><td><code>password_hash</code></td><td>varchar(255)</td><td>NOT NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>updated_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td><code>is_active</code></td><td>tinyint(1)</td><td>NULL</td></tr>
</tbody></table>

<a id="owners"></a>

## owners

Собственники. Записей: 4.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>email</code></td><td>varchar(255)</td><td>UNI · NOT NULL</td></tr>
<tr><td><code>password</code></td><td>varchar(255)</td><td>NOT NULL</td></tr>
<tr><td><code>first_name</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>last_name</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>phone</code></td><td>varchar(20)</td><td>NULL</td></tr>
<tr><td><code>company_name</code></td><td>varchar(255)</td><td>NULL</td></tr>
<tr><td><code>inn</code></td><td>varchar(12)</td><td>UNI · NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>updated_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td><code>is_verified</code></td><td>tinyint(1)</td><td>NULL</td></tr>
<tr><td><code>status</code></td><td>enum(&#x27;active&#x27;,&#x27;pending&#x27;,&#x27;blocked&#x27;)</td><td>NULL</td></tr>
</tbody></table>

<a id="properties"></a>

## properties

Объекты размещения. Записей: 313.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>owner_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>name</code></td><td>varchar(255)</td><td>NOT NULL</td></tr>
<tr><td><code>slug</code></td><td>varchar(255)</td><td>UNI · NULL</td></tr>
<tr><td><code>name_en</code></td><td>varchar(255)</td><td>NULL</td></tr>
<tr><td><code>description</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>type</code></td><td>enum(&#x27;hotel&#x27;,&#x27;apartment&#x27;,&#x27;apart-hotel&#x27;,&#x27;guesthouse&#x27;,&#x27;hostel&#x27;,&#x27;villa&#x27;,&#x27;cottage&#x27;,&#x27;camping&#x27;,&#x27;sanatorium&#x27;,&#x27;pension&#x27;)</td><td>NOT NULL</td></tr>
<tr><td><code>official_stars</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>registry_number</code></td><td>varchar(100)</td><td>NULL</td></tr>
<tr><td><code>opening_year</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>floors_count</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>rooms_total</code></td><td>int</td><td>NOT NULL</td></tr>
<tr><td><code>staff_languages</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>has_reception</code></td><td>tinyint(1)</td><td>NULL</td></tr>
<tr><td><code>reception_hours</code></td><td>varchar(50)</td><td>NULL</td></tr>
<tr><td><code>self_checkin_enabled</code></td><td>tinyint(1)</td><td>NULL</td></tr>
<tr><td><code>self_checkin_instructions</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>address</code></td><td>text</td><td>NOT NULL</td></tr>
<tr><td><code>city</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>region</code></td><td>varchar(100)</td><td>NULL</td></tr>
<tr><td><code>latitude</code></td><td>decimal(10,8)</td><td>NULL</td></tr>
<tr><td><code>longitude</code></td><td>decimal(11,8)</td><td>NULL</td></tr>
<tr><td><code>rooms_count</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>price_per_night</code></td><td>decimal(10,2)</td><td>NULL</td></tr>
<tr><td><code>amenities</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>images</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>status</code></td><td>enum(&#x27;draft&#x27;,&#x27;pending&#x27;,&#x27;active&#x27;,&#x27;blocked&#x27;)</td><td>NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>updated_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
<tr><td><code>phones</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>emails</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>website</code></td><td>varchar(500)</td><td>NULL</td></tr>
<tr><td><code>messengers</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>socials</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>address_country</code></td><td>varchar(100)</td><td>NULL</td></tr>
<tr><td><code>address_region</code></td><td>varchar(200)</td><td>NULL</td></tr>
<tr><td><code>address_city</code></td><td>varchar(200)</td><td>NULL</td></tr>
<tr><td><code>address_street</code></td><td>varchar(300)</td><td>NULL</td></tr>
<tr><td><code>address_house</code></td><td>varchar(50)</td><td>NULL</td></tr>
<tr><td><code>address_postal_code</code></td><td>varchar(10)</td><td>NULL</td></tr>
<tr><td><code>distance_to_center</code></td><td>decimal(5,2)</td><td>NULL</td></tr>
<tr><td><code>poi_list</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>nearby_list</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>parking_data</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>price_from_rub</code></td><td>decimal(10,2)</td><td>NULL</td></tr>
<tr><td><code>tourist_tax</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>payment_conditions</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>payment_methods</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>room_categories</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>outlets_count</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>outlets</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>breakfast</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>room_service</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>banquet_catering</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>services_infrastructure</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>short_description</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>full_description</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>gallery</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>checkin_checkout</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>early_late_policy</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>children_extra_beds</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>pets_policy</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>guest_documents</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>cancellation_prepayment</code></td><td>longtext</td><td>NULL</td></tr>
<tr><td><code>deposits_fees</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>source_notes</code></td><td>json</td><td>NULL</td></tr>
</tbody></table>

<a id="property_blocks"></a>

## property_blocks

Десять разделов анкеты объекта. Записей: 3130.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>property_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>block_number</code></td><td>int</td><td>NOT NULL</td></tr>
<tr><td><code>block_data</code></td><td>longtext</td><td>NOT NULL</td></tr>
<tr><td><code>is_completed</code></td><td>tinyint(1)</td><td>NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>updated_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>

<a id="property_images"></a>

## property_images

Фотографии и обложки. Записей: 345.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>property_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>filename</code></td><td>varchar(255)</td><td>NOT NULL</td></tr>
<tr><td><code>original_name</code></td><td>varchar(255)</td><td>NOT NULL</td></tr>
<tr><td><code>file_path</code></td><td>varchar(500)</td><td>NOT NULL</td></tr>
<tr><td><code>file_size</code></td><td>int</td><td>NOT NULL</td></tr>
<tr><td><code>mime_type</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>sort_order</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>caption</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>is_cover</code></td><td>tinyint(1)</td><td>NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>updated_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>

<a id="reviews"></a>

## reviews

Отзывы объектов. Записей: 52.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>property_id</code></td><td>int</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>booking_id</code></td><td>int</td><td>MUL · NULL</td></tr>
<tr><td><code>guest_name</code></td><td>varchar(255)</td><td>NOT NULL</td></tr>
<tr><td><code>rating</code></td><td>int</td><td>NULL</td></tr>
<tr><td><code>comment</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>is_approved</code></td><td>tinyint(1)</td><td>NULL</td></tr>
</tbody></table>

<a id="system_settings"></a>

## system_settings

Параметры сервиса. Записей: 4.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>setting_key</code></td><td>varchar(100)</td><td>UNI · NOT NULL</td></tr>
<tr><td><code>setting_value</code></td><td>text</td><td>NOT NULL</td></tr>
<tr><td><code>description</code></td><td>text</td><td>NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>updated_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>

<a id="user_settings"></a>

## user_settings

Настройки пользователей. Записей: 39.

<table width="100%"><thead><tr><th align="left" width="250">Столбец</th><th align="left" width="450">Тип</th><th align="left" width="300">Ключ и свойства</th></tr></thead><tbody>
<tr><td><code>id</code></td><td>int</td><td>PRI · NOT NULL · auto_increment</td></tr>
<tr><td><code>user_type</code></td><td>enum(&#x27;guest&#x27;,&#x27;owner&#x27;)</td><td>MUL · NOT NULL</td></tr>
<tr><td><code>user_id</code></td><td>int</td><td>NOT NULL</td></tr>
<tr><td><code>setting_key</code></td><td>varchar(100)</td><td>NOT NULL</td></tr>
<tr><td><code>setting_value</code></td><td>text</td><td>NOT NULL</td></tr>
<tr><td><code>created_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED</td></tr>
<tr><td><code>updated_at</code></td><td>timestamp</td><td>NULL · DEFAULT_GENERATED on update CURRENT_TIMESTAMP</td></tr>
</tbody></table>
