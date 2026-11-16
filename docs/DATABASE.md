# База данных

Полный SQL-дамп: [demo.sql](../database/demo.sql). Структура: [schema.sql](../database/schema.sql). В поставке 16 таблиц и одно представление: 6870 сохранённых записей и 300 строк представления.


<a id="admins"></a>

## admins

Администраторы. Записей: 1.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>usern<wbr>ame</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>50)</td><td align="left" valign="top" width="50%">UNI · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>passw<wbr>ord</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
</tbody></table>

<a id="booking_messages"></a>

## booking_messages

Сообщения заявок. Записей: 898.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>booki<wbr>ng_<wbr>reque<wbr>st_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>sender_<wbr>type</code></td><td align="left" valign="top" width="25%">enum<wbr>(<wbr>&#x27;guest&#x27;,<wbr>&#x27;owner&#x27;)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>sender_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>message</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>attac<wbr>hment<wbr>_<wbr>path</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>500)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>attac<wbr>hment<wbr>_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>read</code></td><td align="left" valign="top" width="25%">tinyint<wbr>(<wbr>1)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>read_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
</tbody></table>

<a id="booking_requests"></a>

## booking_requests

Заявки на размещение. Записей: 300.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prope<wbr>rty_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guest_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>check_<wbr>in_<wbr>desired</code></td><td align="left" valign="top" width="25%">date</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>check_<wbr>out_<wbr>desired</code></td><td align="left" valign="top" width="25%">date</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guests_<wbr>count</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>initi<wbr>al_<wbr>message</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>status</code></td><td align="left" valign="top" width="25%">enum<wbr>(<wbr>&#x27;new&#x27;,<wbr>&#x27;in_<wbr>discu<wbr>ssion&#x27;,<wbr>&#x27;confi<wbr>rmed&#x27;,<wbr>&#x27;cance<wbr>lled&#x27;,<wbr>&#x27;compl<wbr>eted&#x27;)</td><td align="left" valign="top" width="50%">MUL · NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>unread_<wbr>by_<wbr>guest</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>unread_<wbr>by_<wbr>owner</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED on update CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</td></tr>
<tr><td align="left" valign="top" width="25%"><code>last_<wbr>messa<wbr>ge_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>adults_<wbr>count</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>child<wbr>ren_<wbr>count</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>expir<wbr>es_<wbr>at</code></td><td align="left" valign="top" width="25%">datet<wbr>ime</td><td align="left" valign="top" width="50%">MUL · NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>confi<wbr>rmed_<wbr>at</code></td><td align="left" valign="top" width="25%">datet<wbr>ime</td><td align="left" valign="top" width="50%">MUL · NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>payme<wbr>nt_<wbr>deadl<wbr>ine</code></td><td align="left" valign="top" width="25%">datet<wbr>ime</td><td align="left" valign="top" width="50%">MUL · NULL</td></tr>
</tbody></table>

<a id="booking_requests_extended"></a>

## booking_requests_extended

Дополнительные поля заявок. Записей: 300.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prope<wbr>rty_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guest_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>check_<wbr>in_<wbr>desired</code></td><td align="left" valign="top" width="25%">date</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>check_<wbr>out_<wbr>desired</code></td><td align="left" valign="top" width="25%">date</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guests_<wbr>count</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>initi<wbr>al_<wbr>message</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>status</code></td><td align="left" valign="top" width="25%">enum<wbr>(<wbr>&#x27;new&#x27;,<wbr>&#x27;in_<wbr>discu<wbr>ssion&#x27;,<wbr>&#x27;confi<wbr>rmed&#x27;,<wbr>&#x27;cance<wbr>lled&#x27;,<wbr>&#x27;compl<wbr>eted&#x27;)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>unread_<wbr>by_<wbr>guest</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>unread_<wbr>by_<wbr>owner</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED on update CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</td></tr>
<tr><td align="left" valign="top" width="25%"><code>last_<wbr>messa<wbr>ge_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>adults_<wbr>count</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>child<wbr>ren_<wbr>count</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>expir<wbr>es_<wbr>at</code></td><td align="left" valign="top" width="25%">datet<wbr>ime</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>confi<wbr>rmed_<wbr>at</code></td><td align="left" valign="top" width="25%">datet<wbr>ime</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>payme<wbr>nt_<wbr>deadl<wbr>ine</code></td><td align="left" valign="top" width="25%">datet<wbr>ime</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prope<wbr>rty_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>city</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>first_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>last_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guest_<wbr>email</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guest_<wbr>phone</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>20)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>owner_<wbr>first_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>owner_<wbr>last_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>owner_<wbr>email</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>check_<wbr>in_<wbr>forma<wbr>tted</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>10)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>check_<wbr>out_<wbr>forma<wbr>tted</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>10)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>forma<wbr>tted</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>21)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>expir<wbr>es_<wbr>forma<wbr>tted</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>21)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>payme<wbr>nt_<wbr>deadl<wbr>ine_<wbr>forma<wbr>tted</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>21)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>nights_<wbr>count</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>total_<wbr>guests</code></td><td align="left" valign="top" width="25%">bigint</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>effec<wbr>tive_<wbr>status</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>15)</td><td align="left" valign="top" width="50%">NULL</td></tr>
</tbody></table>

<a id="bookings"></a>

## bookings

История бронирований. Записей: 300.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prope<wbr>rty_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guest_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guest_<wbr>email</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guest_<wbr>phone</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>20)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>check_<wbr>in</code></td><td align="left" valign="top" width="25%">date</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>check_<wbr>out</code></td><td align="left" valign="top" width="25%">date</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guests_<wbr>count</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>total_<wbr>price</code></td><td align="left" valign="top" width="25%">decimal<wbr>(<wbr>10,<wbr>2)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>status</code></td><td align="left" valign="top" width="25%">enum<wbr>(<wbr>&#x27;pending&#x27;,<wbr>&#x27;confi<wbr>rmed&#x27;,<wbr>&#x27;cance<wbr>lled&#x27;,<wbr>&#x27;compl<wbr>eted&#x27;)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED on update CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</td></tr>
<tr><td align="left" valign="top" width="25%"><code>booki<wbr>ng_<wbr>reque<wbr>st_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
</tbody></table>

<a id="chat_conversations"></a>

## chat_conversations

Диалоги. Записей: 300.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guest_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prope<wbr>rty_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>owner_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>status</code></td><td align="left" valign="top" width="25%">enum<wbr>(<wbr>&#x27;active&#x27;,<wbr>&#x27;closed&#x27;)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED on update CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</td></tr>
<tr><td align="left" valign="top" width="25%"><code>booki<wbr>ng_<wbr>reque<wbr>st_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NULL</td></tr>
</tbody></table>

<a id="chat_messages"></a>

## chat_messages

Сообщения диалогов. Записей: 898.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>conve<wbr>rsati<wbr>on_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>sender_<wbr>type</code></td><td align="left" valign="top" width="25%">enum<wbr>(<wbr>&#x27;guest&#x27;,<wbr>&#x27;owner&#x27;)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>sender_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>message</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>read</code></td><td align="left" valign="top" width="25%">tinyint<wbr>(<wbr>1)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
</tbody></table>

<a id="favorites"></a>

## favorites

Избранное. Записей: 195.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guest_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prope<wbr>rty_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
</tbody></table>

<a id="guest_reviews"></a>

## guest_reviews

Отзывы гостей. Записей: 52.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guest_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prope<wbr>rty_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>rating</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>review_<wbr>text</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED on update CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</td></tr>
</tbody></table>

<a id="guests"></a>

## guests

Гости. Записей: 39.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>first_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>last_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>middle_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>email</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">UNI · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>phone</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>20)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>citiz<wbr>enshi<wbr>p</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>passp<wbr>ort_<wbr>series</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>10)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>passp<wbr>ort_<wbr>number</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>20)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>birth_<wbr>date</code></td><td align="left" valign="top" width="25%">date</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>passw<wbr>ord_<wbr>hash</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED on update CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>active</code></td><td align="left" valign="top" width="25%">tinyint<wbr>(<wbr>1)</td><td align="left" valign="top" width="50%">NULL</td></tr>
</tbody></table>

<a id="owners"></a>

## owners

Собственники. Записей: 4.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>email</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">UNI · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>passw<wbr>ord</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>first_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>last_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>phone</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>20)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>compa<wbr>ny_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>inn</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>12)</td><td align="left" valign="top" width="50%">UNI · NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED on update CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>verif<wbr>ied</code></td><td align="left" valign="top" width="25%">tinyint<wbr>(<wbr>1)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>status</code></td><td align="left" valign="top" width="25%">enum<wbr>(<wbr>&#x27;active&#x27;,<wbr>&#x27;pending&#x27;,<wbr>&#x27;blocked&#x27;)</td><td align="left" valign="top" width="50%">NULL</td></tr>
</tbody></table>

<a id="properties"></a>

## properties

Объекты размещения. Записей: 313.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>owner_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>slug</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">UNI · NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>name_<wbr>en</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>type</code></td><td align="left" valign="top" width="25%">enum<wbr>(<wbr>&#x27;hotel&#x27;,<wbr>&#x27;apart<wbr>ment&#x27;,<wbr>&#x27;apart-<wbr>hotel&#x27;,<wbr>&#x27;guest<wbr>house&#x27;,<wbr>&#x27;hostel&#x27;,<wbr>&#x27;villa&#x27;,<wbr>&#x27;cottage&#x27;,<wbr>&#x27;camping&#x27;,<wbr>&#x27;sanat<wbr>orium&#x27;,<wbr>&#x27;pension&#x27;)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>offic<wbr>ial_<wbr>stars</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>regis<wbr>try_<wbr>number</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>openi<wbr>ng_<wbr>year</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>floors_<wbr>count</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>rooms_<wbr>total</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>staff_<wbr>langu<wbr>ages</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>has_<wbr>recep<wbr>tion</code></td><td align="left" valign="top" width="25%">tinyint<wbr>(<wbr>1)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>recep<wbr>tion_<wbr>hours</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>50)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>self_<wbr>check<wbr>in_<wbr>enabled</code></td><td align="left" valign="top" width="25%">tinyint<wbr>(<wbr>1)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>self_<wbr>check<wbr>in_<wbr>instr<wbr>uctio<wbr>ns</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>address</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>city</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>region</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>latit<wbr>ude</code></td><td align="left" valign="top" width="25%">decimal<wbr>(<wbr>10,<wbr>8)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>longi<wbr>tude</code></td><td align="left" valign="top" width="25%">decimal<wbr>(<wbr>11,<wbr>8)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>rooms_<wbr>count</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>price_<wbr>per_<wbr>night</code></td><td align="left" valign="top" width="25%">decimal<wbr>(<wbr>10,<wbr>2)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>ameni<wbr>ties</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>images</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>status</code></td><td align="left" valign="top" width="25%">enum<wbr>(<wbr>&#x27;draft&#x27;,<wbr>&#x27;pending&#x27;,<wbr>&#x27;active&#x27;,<wbr>&#x27;blocked&#x27;)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED on update CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</td></tr>
<tr><td align="left" valign="top" width="25%"><code>phones</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>emails</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>website</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>500)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>messe<wbr>ngers</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>socials</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>addre<wbr>ss_<wbr>country</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>addre<wbr>ss_<wbr>region</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>200)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>addre<wbr>ss_<wbr>city</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>200)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>addre<wbr>ss_<wbr>street</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>300)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>addre<wbr>ss_<wbr>house</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>50)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>addre<wbr>ss_<wbr>postal_<wbr>code</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>10)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>dista<wbr>nce_<wbr>to_<wbr>center</code></td><td align="left" valign="top" width="25%">decimal<wbr>(<wbr>5,<wbr>2)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>poi_<wbr>list</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>nearby_<wbr>list</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>parki<wbr>ng_<wbr>data</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>price_<wbr>from_<wbr>rub</code></td><td align="left" valign="top" width="25%">decimal<wbr>(<wbr>10,<wbr>2)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>touri<wbr>st_<wbr>tax</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>payme<wbr>nt_<wbr>condi<wbr>tions</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>payme<wbr>nt_<wbr>methods</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>room_<wbr>categ<wbr>ories</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>outle<wbr>ts_<wbr>count</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>outlets</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>break<wbr>fast</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>room_<wbr>service</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>banqu<wbr>et_<wbr>cater<wbr>ing</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>servi<wbr>ces_<wbr>infra<wbr>struc<wbr>ture</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>short_<wbr>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>full_<wbr>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>gallery</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>check<wbr>in_<wbr>check<wbr>out</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>early_<wbr>late_<wbr>policy</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>child<wbr>ren_<wbr>extra_<wbr>beds</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>pets_<wbr>policy</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guest_<wbr>docum<wbr>ents</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>cance<wbr>llati<wbr>on_<wbr>prepa<wbr>yment</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>depos<wbr>its_<wbr>fees</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>source_<wbr>notes</code></td><td align="left" valign="top" width="25%">json</td><td align="left" valign="top" width="50%">NULL</td></tr>
</tbody></table>

<a id="property_blocks"></a>

## property_blocks

Десять разделов анкеты объекта. Записей: 3130.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prope<wbr>rty_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>block_<wbr>number</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>block_<wbr>data</code></td><td align="left" valign="top" width="25%">longt<wbr>ext</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>compl<wbr>eted</code></td><td align="left" valign="top" width="25%">tinyint<wbr>(<wbr>1)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED on update CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</td></tr>
</tbody></table>

<a id="property_images"></a>

## property_images

Фотографии и обложки. Записей: 345.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prope<wbr>rty_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>filen<wbr>ame</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>origi<wbr>nal_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>file_<wbr>path</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>500)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>file_<wbr>size</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>mime_<wbr>type</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>sort_<wbr>order</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>caption</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>cover</code></td><td align="left" valign="top" width="25%">tinyint<wbr>(<wbr>1)</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED on update CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</td></tr>
</tbody></table>

<a id="reviews"></a>

## reviews

Отзывы объектов. Записей: 52.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>prope<wbr>rty_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>booki<wbr>ng_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">MUL · NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>guest_<wbr>name</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>255)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>rating</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>comment</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>is_<wbr>appro<wbr>ved</code></td><td align="left" valign="top" width="25%">tinyint<wbr>(<wbr>1)</td><td align="left" valign="top" width="50%">NULL</td></tr>
</tbody></table>

<a id="system_settings"></a>

## system_settings

Параметры сервиса. Записей: 4.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>setti<wbr>ng_<wbr>key</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">UNI · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>setti<wbr>ng_<wbr>value</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>descr<wbr>iptio<wbr>n</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED on update CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</td></tr>
</tbody></table>

<a id="user_settings"></a>

## user_settings

Настройки пользователей. Записей: 39.

<table width="100%"><thead><tr><th width="250" align="left">Столбец</th><th width="250" align="left">Тип</th><th width="500" align="left">Ключ и свой<wbr>ства</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><code>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">PRI · NOT NULL · auto_<wbr>incre<wbr>ment</td></tr>
<tr><td align="left" valign="top" width="25%"><code>user_<wbr>type</code></td><td align="left" valign="top" width="25%">enum<wbr>(<wbr>&#x27;guest&#x27;,<wbr>&#x27;owner&#x27;)</td><td align="left" valign="top" width="50%">MUL · NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>user_<wbr>id</code></td><td align="left" valign="top" width="25%">int</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>setti<wbr>ng_<wbr>key</code></td><td align="left" valign="top" width="25%">varchar<wbr>(<wbr>100)</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>setti<wbr>ng_<wbr>value</code></td><td align="left" valign="top" width="25%">text</td><td align="left" valign="top" width="50%">NOT NULL</td></tr>
<tr><td align="left" valign="top" width="25%"><code>creat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED</td></tr>
<tr><td align="left" valign="top" width="25%"><code>updat<wbr>ed_<wbr>at</code></td><td align="left" valign="top" width="25%">times<wbr>tamp</td><td align="left" valign="top" width="50%">NULL · DEFAU<wbr>LT_<wbr>GENER<wbr>ATED on update CURRE<wbr>NT_<wbr>TIMES<wbr>TAMP</td></tr>
</tbody></table>
