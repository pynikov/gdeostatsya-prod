<p align="center"><img src="docs/assets/gdeostatsya-mark.svg" width="112" alt="ГдеОстаться — знак сервиса"></p>
<h1 align="center">ГдеОстаться</h1>

<p align="center">Путешественники находят жильё для поездки, а собственники просматривают объекты и заявки гостей.</p>

<p align="center">Веб-приложение для поиска жилья · Версия 1.0.0</p>

<p align="center"><a href="https://gdeostatsya.wdsr.ru/"><strong>🚀 Открыть</strong></a> · <a href="docs/DEMO.md"><strong>🔑 Демонстрация</strong></a> · <a href="docs/INSTALL.md"><strong>🛠️ Установка</strong></a> · <a href="docs/INDEX.md"><strong>📚 Документация</strong></a></p>

<a id="sections"></a>

### Разделы

<table align="center" width="100%">
<tr>
<td align="center" width="25%"><a href="#overview"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/01-mobile.svg"><img src="docs/assets/menu/01.svg" width="160" alt="📌 Обзор"></picture></a></td>
<td align="center" width="25%"><a href="#demo"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/demo-mobile.svg"><img src="docs/assets/menu/demo.svg" width="160" alt="🔑 Демо"></picture></a></td>
<td align="center" width="25%"><a href="#install"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/install-mobile.svg"><img src="docs/assets/menu/install.svg" width="160" alt="🛠️ Установка"></picture></a></td>
<td align="center" width="25%"><a href="#screens"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/02-mobile.svg"><img src="docs/assets/menu/02.svg" width="160" alt="💻 Экраны"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#architecture"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/03-mobile.svg"><img src="docs/assets/menu/03.svg" width="160" alt="🧭 Архитектура"></picture></a></td>
<td align="center" width="25%"><a href="#structure"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/04-mobile.svg"><img src="docs/assets/menu/04.svg" width="160" alt="📂 Структура"></picture></a></td>
<td align="center" width="25%"><a href="#public"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/05-mobile.svg"><img src="docs/assets/menu/05.svg" width="160" alt="🌐 Публичная часть"></picture></a></td>
<td align="center" width="25%"><a href="#accounts"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/06-mobile.svg"><img src="docs/assets/menu/06.svg" width="160" alt="👥 Кабинеты"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#admin"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/07-mobile.svg"><img src="docs/assets/menu/07.svg" width="160" alt="🔐 Управление"></picture></a></td>
<td align="center" width="25%"><a href="#components"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/08-mobile.svg"><img src="docs/assets/menu/08.svg" width="160" alt="🔧 Компоненты"></picture></a></td>
<td align="center" width="25%"><a href="#stack"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/09-mobile.svg"><img src="docs/assets/menu/09.svg" width="160" alt="🧰 Технологии"></picture></a></td>
<td align="center" width="25%"><a href="#data"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/10-mobile.svg"><img src="docs/assets/menu/10.svg" width="160" alt="💾 Данные"></picture></a></td>
</tr>
<tr>
<td align="center" width="25%"><a href="#history"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/11-mobile.svg"><img src="docs/assets/menu/11.svg" width="160" alt="🕘 История"></picture></a></td>
<td align="center" width="25%"><a href="#docs"><picture><source media="(max-width:600px)" srcset="docs/assets/menu/12-mobile.svg"><img src="docs/assets/menu/12.svg" width="160" alt="📚 Документация"></picture></a></td>
</tr>
</table>

---

<a id="overview"></a>
<a id="-описание-приложения"></a>

## 📌 Обзор

**ГдеОстаться** — каталог гостиниц, квартир и загородных домов для поездок по России. Посетитель выбирает город и тип жилья, сравнивает объекты, изучает фотографии, удобства, условия проживания и отзывы.

В демонстрации сохранение, загрузка, отправка сообщений и удаление данных закрыты сервером.

**Рабочий путь:** поиск → каталог → карточка объекта → кабинет гостя или собственника.

<table width="100%"><thead><tr><th width="330" align="left">Напра<wbr>вление</th><th width="670" align="left">Соде<wbr>ржание</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Каталог</td><td align="left" valign="top" width="67%">309 публи<wbr>чных объе<wbr>ктов,<wbr> в том числе 300 гости<wbr>ниц; фильтры по городу,<wbr> типу и кате<wbr>гории.</td></tr>
<tr><td align="left" valign="top" width="33%">Поездки</td><td align="left" valign="top" width="67%">История заявок,<wbr> даты,<wbr> стои<wbr>мость,<wbr> статусы и пере<wbr>писка.</td></tr>
<tr><td align="left" valign="top" width="33%">Объекты</td><td align="left" valign="top" width="67%">Карто<wbr>чки собс<wbr>тве<wbr>нника и десять разде<wbr>лов анкеты.</td></tr>
<tr><td align="left" valign="top" width="33%">Обзор сервиса</td><td align="left" valign="top" width="67%">Объекты,<wbr> уча<wbr>стники,<wbr> заявки,<wbr> отзывы и наст<wbr>ройки.</td></tr>
</tbody></table>


[Вход и состав демонстрации](docs/DEMO.md) · [Развёртывание собственной копии](docs/INSTALL.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="demo"></a>
<a id="-демонстрация"></a>

## 🔑 Демонстрация

Выберите роль на странице входа, чтобы посмотреть доступные ей экраны и действия.

<details>
<summary><strong>👥 Роли и доступ · 4 режима</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Роль</th><th width="670" align="left">Доступ</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Посе<wbr>титель</td><td align="left" valign="top" width="67%">Поиск,<wbr> каталог,<wbr> карто<wbr>чки и инфо<wbr>рма<wbr>ционные стра<wbr>ницы.</td></tr>
<tr><td align="left" valign="top" width="33%">Гость</td><td align="left" valign="top" width="67%">Про<wbr>смотр поездок,<wbr> избра<wbr>нного,<wbr> отзывов и соо<wbr>бщений.</td></tr>
<tr><td align="left" valign="top" width="33%">Собс<wbr>твенник</td><td align="left" valign="top" width="67%">Про<wbr>смотр своих объе<wbr>ктов,<wbr> анкет,<wbr> бро<wbr>ниро<wbr>ваний и пока<wbr>зателей.</td></tr>
<tr><td align="left" valign="top" width="33%">Адми<wbr>нистра<wbr>тор</td><td align="left" valign="top" width="67%">Про<wbr>смотр общей ста<wbr>тистики и наст<wbr>роек.</td></tr>
</tbody></table>

</details>

[Условия демонстрационного доступа](docs/DEMO.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="install"></a>
<a id="-установка"></a>

## 🛠️ Установка

[Подготовка базы, настройка приложения и проверка запуска](docs/INSTALL.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="screens"></a>
<a id="-основные-экраны"></a>

## 💻 Основные экраны

На снимках можно пройти путь от поиска жилья до карточки объекта и кабинета участника поездки.

<details>
<summary><strong>💻 Главная страница</strong></summary>

<a href="screenshots/public-home-1440.jpg"><img src="screenshots/public-home-1440.jpg" width="900" alt="ГдеОстаться — Главная страница"></a>

Главная страница. Демонстрационный набор от 8 ноября 2026 года.
</details>

<details>
<summary><strong>💻 Каталог объектов</strong></summary>

<a href="screenshots/public-catalog-1440.jpg"><img src="screenshots/public-catalog-1440.jpg" width="900" alt="ГдеОстаться — Каталог объектов"></a>

Каталог объектов. Демонстрационный набор от 8 ноября 2026 года.
</details>

<details>
<summary><strong>💻 Кабинет гостя</strong></summary>

<a href="screenshots/guest-bookings-1440.jpg"><img src="screenshots/guest-bookings-1440.jpg" width="900" alt="ГдеОстаться — Кабинет гостя"></a>

Кабинет гостя. Демонстрационный набор от 8 ноября 2026 года.
</details>

<details>
<summary><strong>💻 Кабинет собственника</strong></summary>

<a href="screenshots/owner-statistics-1440.jpg"><img src="screenshots/owner-statistics-1440.jpg" width="900" alt="ГдеОстаться — Кабинет собственника"></a>

Кабинет собственника. Демонстрационный набор от 8 ноября 2026 года.
</details>

<details>
<summary><strong>💻 Администратор</strong></summary>

<a href="screenshots/admin-overview-1440.jpg"><img src="screenshots/admin-overview-1440.jpg" width="900" alt="ГдеОстаться — Администратор"></a>

Администратор. Демонстрационный набор от 8 ноября 2026 года.
</details>

[Полный каталог и карта экранов](docs/SCREENSHOTS.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="architecture"></a>
<a id="-архитектура-комплекса"></a>

## 🧭 Архитектура

Публичный каталог жилья и кабинеты гостя, собственника и администратора используют общее PHP-приложение и базу MySQL.

<img src="docs/assets/readme-platform-architecture.svg" width="100%" alt="Роли и компоненты ГдеОстаться">

<img src="docs/assets/readme-server-architecture.svg" width="100%" alt="Браузер, Nginx, PHP-FPM, MySQL и локальные ресурсы">

<details>
<summary><strong>🧭 Компоненты и потоки · 5 компонентов</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Компонент</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Браузер</td><td align="left" valign="top" width="67%">Формы,<wbr> фильтры,<wbr> вкладки и окна.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx</td><td align="left" valign="top" width="67%">HTTPS,<wbr> ста<wbr>тиче<wbr>ские файлы,<wbr> маршру<wbr>тизация и огра<wbr>ничения доступа.</td></tr>
<tr><td align="left" valign="top" width="33%">PHP 8.3</td><td align="left" valign="top" width="67%">Права,<wbr> стра<wbr>ницы,<wbr> JSON API и расчёт пока<wbr>зателей.</td></tr>
<tr><td align="left" valign="top" width="33%">MySQL 8.0</td><td align="left" valign="top" width="67%">Данные объе<wbr>ктов,<wbr> поездок,<wbr> отзывов и уча<wbr>стников.</td></tr>
<tr><td align="left" valign="top" width="33%">Лока<wbr>льные ресурсы</td><td align="left" valign="top" width="67%">Фото<wbr>графии,<wbr> шрифты,<wbr> стили и сце<wbr>нарии инте<wbr>рфейса.</td></tr>
</tbody></table>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="structure"></a>
<a id="-структура-проекта"></a>

## 📂 Структура проекта

Главные точки входа и каталоги показывают, где искать код приложения, конфигурацию и документацию.

<img src="docs/assets/readme-structure.svg" width="100%" alt="Структура проекта: 596 файлов, 27 каталогов">

**596 файлов · 27 каталогов.** Прямые количества относятся только к непосредственным файлам и подкаталогам строки; корень учтён отдельно.

<details>
<summary><strong>📂 Все каталоги и корень · строк: 28</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Каталог</th><th width="250" align="left">Файлов напря<wbr>мую</th><th width="500" align="left">Подка<wbr>талогов напря<wbr>мую</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><a href="."><code>.</code></a></td><td align="right" valign="top" width="25%">10</td><td align="right" valign="top" width="50%">7</td></tr>
<tr><td align="left" valign="top" width="25%"><a href=".github"><code>.github</code></a></td><td align="right" valign="top" width="25%">0</td><td align="right" valign="top" width="50%">1</td></tr>
<tr><td align="left" valign="top" width="25%"><a href=".github/workflows"><code>.github/<wbr>workf<wbr>lows</code></a></td><td align="right" valign="top" width="25%">2</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="database"><code>datab<wbr>ase</code></a></td><td align="right" valign="top" width="25%">3</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="deploy"><code>deploy</code></a></td><td align="right" valign="top" width="25%">3</td><td align="right" valign="top" width="50%">1</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="deploy/errors"><code>deploy/<wbr>errors</code></a></td><td align="right" valign="top" width="25%">8</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs"><code>docs</code></a></td><td align="right" valign="top" width="25%">21</td><td align="right" valign="top" width="50%">2</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/assets"><code>docs/<wbr>assets</code></a></td><td align="right" valign="top" width="25%">8</td><td align="right" valign="top" width="50%">3</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/assets/menu"><code>docs/<wbr>assets/<wbr>menu</code></a></td><td align="right" valign="top" width="25%">28</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/assets/technology-logos"><code>docs/<wbr>assets/<wbr>techn<wbr>ology<wbr>-<wbr>logos</code></a></td><td align="right" valign="top" width="25%">11</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/assets/wdsr"><code>docs/<wbr>assets/<wbr>wdsr</code></a></td><td align="right" valign="top" width="25%">9</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/licenses"><code>docs/<wbr>licen<wbr>ses</code></a></td><td align="right" valign="top" width="25%">4</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="screenshots"><code>scree<wbr>nshot<wbr>s</code></a></td><td align="right" valign="top" width="25%">48</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="tools"><code>tools</code></a></td><td align="right" valign="top" width="25%">10</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web"><code>web</code></a></td><td align="right" valign="top" width="25%">13</td><td align="right" valign="top" width="50%">10</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/admin"><code>web/<wbr>admin</code></a></td><td align="right" valign="top" width="25%">2</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/api"><code>web/<wbr>api</code></a></td><td align="right" valign="top" width="25%">8</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/css"><code>web/<wbr>css</code></a></td><td align="right" valign="top" width="25%">12</td><td align="right" valign="top" width="50%">1</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/css/fonts"><code>web/<wbr>css/<wbr>fonts</code></a></td><td align="right" valign="top" width="25%">13</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/guests"><code>web/<wbr>guests</code></a></td><td align="right" valign="top" width="25%">0</td><td align="right" valign="top" width="50%">1</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/guests/modules"><code>web/<wbr>guests/<wbr>modules</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/icons"><code>web/<wbr>icons</code></a></td><td align="right" valign="top" width="25%">1</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/images"><code>web/<wbr>images</code></a></td><td align="right" valign="top" width="25%">338</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/includes"><code>web/<wbr>inclu<wbr>des</code></a></td><td align="right" valign="top" width="25%">9</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/js"><code>web/js</code></a></td><td align="right" valign="top" width="25%">11</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/owners"><code>web/<wbr>owners</code></a></td><td align="right" valign="top" width="25%">0</td><td align="right" valign="top" width="50%">1</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/owners/modules"><code>web/<wbr>owners/<wbr>modules</code></a></td><td align="right" valign="top" width="25%">8</td><td align="right" valign="top" width="50%">0</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="web/pages"><code>web/<wbr>pages</code></a></td><td align="right" valign="top" width="25%">15</td><td align="right" valign="top" width="50%">0</td></tr>
</tbody></table>

</details>

[Все файлы и назначения](docs/GIT_FILES.md) · [Все каталоги](docs/GIT_DIRECTORIES.md) · [Машинный реестр](docs/GIT_TREE.json)

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="public"></a>
<a id="-публичная-часть"></a>

## 🌐 Публичная часть

Откройте каталог и примените фильтры по городу и типу жилья, чтобы перейти к карточке объекта.

<details>
<summary><strong>🌐 Публичные страницы · 10 разделов</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Стра<wbr>ница</th><th width="250" align="left">Адрес</th><th width="500" align="left">Назна<wbr>чение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Главная</td><td align="left" valign="top" width="25%"><a href="https://gdeostatsya.wdsr.ru/">/</a></td><td align="left" valign="top" width="50%">Поиск жилья,<wbr> преи<wbr>муще<wbr>ства сервиса и переход к каби<wbr>нетам</td></tr>
<tr><td align="left" valign="top" width="25%">О сервисе</td><td align="left" valign="top" width="25%"><a href="https://gdeostatsya.wdsr.ru/about">/about</a></td><td align="left" valign="top" width="50%">Назна<wbr>чение ката<wbr>лога и исто<wbr>чники све<wbr>дений</td></tr>
<tr><td align="left" valign="top" width="25%">Каталог</td><td align="left" valign="top" width="25%"><a href="https://gdeostatsya.wdsr.ru/catalog">/catalog</a></td><td align="left" valign="top" width="50%">Города,<wbr> тип разме<wbr>щения,<wbr> звёзды,<wbr> стои<wbr>мость и стра<wbr>ницы выдачи</td></tr>
<tr><td align="left" valign="top" width="25%">Карто<wbr>чка объекта</td><td align="left" valign="top" width="25%"><a href="https://gdeostatsya.wdsr.ru/property?id=1">/prope<wbr>rty?<wbr>id=<wbr>1</a></td><td align="left" valign="top" width="50%">Опи<wbr>сание,<wbr> фото<wbr>графии,<wbr> распо<wbr>ложение,<wbr> удо<wbr>бства,<wbr> условия и отзывы</td></tr>
<tr><td align="left" valign="top" width="25%">Поиск</td><td align="left" valign="top" width="25%"><a href="https://gdeostatsya.wdsr.ru/search">/search</a></td><td align="left" valign="top" width="50%">Переход к отфи<wbr>льтро<wbr>ванному ката<wbr>логу</td></tr>
<tr><td align="left" valign="top" width="25%">Гостям</td><td align="left" valign="top" width="25%"><a href="https://gdeostatsya.wdsr.ru/guests">/guests</a></td><td align="left" valign="top" width="50%">Подго<wbr>товка поездки и работа с избра<wbr>нным</td></tr>
<tr><td align="left" valign="top" width="25%">Клие<wbr>нтам</td><td align="left" valign="top" width="25%"><a href="https://gdeostatsya.wdsr.ru/clients">/clients</a></td><td align="left" valign="top" width="50%">Поиск разме<wbr>щения для поездок и помощь</td></tr>
<tr><td align="left" valign="top" width="25%">Агентам</td><td align="left" valign="top" width="25%"><a href="https://gdeostatsya.wdsr.ru/agents">/agents</a></td><td align="left" valign="top" width="50%">Подбор объе<wbr>ктов и све<wbr>дения для партнё<wbr>ров</td></tr>
<tr><td align="left" valign="top" width="25%">Вла<wbr>дельцам</td><td align="left" valign="top" width="25%"><a href="https://gdeostatsya.wdsr.ru/owners">/owners</a></td><td align="left" valign="top" width="50%">Инфо<wbr>рмация о разме<wbr>щении объекта и вход в кабинет</td></tr>
<tr><td align="left" valign="top" width="25%">Выбор каби<wbr>нета</td><td align="left" valign="top" width="25%"><a href="https://gdeostatsya.wdsr.ru/login.php">/login.<wbr>php</a></td><td align="left" valign="top" width="50%">Вход гостя,<wbr> собс<wbr>тве<wbr>нника или адми<wbr>нистра<wbr>тора</td></tr>
</tbody></table>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="accounts"></a>
<a id="workspaces"></a>
<a id="-кабинеты-пользователей"></a>

## 👥 Кабинеты пользователей

Кабинет гостя показывает поездки и сообщения, кабинет собственника — объекты и заявки на размещение.

<details>
<summary><strong>👤 Кабинет гостя · 6 вкладок</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Соде<wbr>ржание</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Профиль</td><td align="left" valign="top" width="67%">Имя,<wbr> конта<wbr>кты и све<wbr>дения гостя</td></tr>
<tr><td align="left" valign="top" width="33%">Бро<wbr>ниро<wbr>вания</td><td align="left" valign="top" width="67%">Поездки,<wbr> сроки,<wbr> стои<wbr>мость,<wbr> статусы и соо<wbr>бщения</td></tr>
<tr><td align="left" valign="top" width="33%">Избра<wbr>нное</td><td align="left" valign="top" width="67%">Сохра<wbr>нённые объекты разме<wbr>щения</td></tr>
<tr><td align="left" valign="top" width="33%">Отзывы</td><td align="left" valign="top" width="67%">История оценок и впе<wbr>чатле<wbr>ний о пое<wbr>здках</td></tr>
<tr><td align="left" valign="top" width="33%">Пере<wbr>писка</td><td align="left" valign="top" width="67%">Диалоги по объе<wbr>ктам и заявкам</td></tr>
<tr><td align="left" valign="top" width="33%">Наст<wbr>ройки</td><td align="left" valign="top" width="67%">Пара<wbr>метры списка и уве<wbr>домле<wbr>ний</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>🏨 Кабинет собственника · 6 вкладок</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Соде<wbr>ржание</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Ста<wbr>тистика</td><td align="left" valign="top" width="67%">Объекты,<wbr> заявки,<wbr> суммы бро<wbr>ниро<wbr>ваний,<wbr> оценки и пока<wbr>затели по месяцам</td></tr>
<tr><td align="left" valign="top" width="33%">Профиль объекта</td><td align="left" valign="top" width="67%">Поиск по своим объе<wbr>ктам,<wbr> стра<wbr>ницы списка и запо<wbr>лне<wbr>нность анкет</td></tr>
<tr><td align="left" valign="top" width="33%">Мой профиль</td><td align="left" valign="top" width="67%">Конта<wbr>кты собс<wbr>тве<wbr>нника и данные компа<wbr>нии</td></tr>
<tr><td align="left" valign="top" width="33%">Бро<wbr>ниро<wbr>вания</td><td align="left" valign="top" width="67%">Фильтры заявок,<wbr> статусы,<wbr> гости и чат по заявке</td></tr>
<tr><td align="left" valign="top" width="33%">Отзывы</td><td align="left" valign="top" width="67%">Оценки гостей по объе<wbr>ктам вла<wbr>дельца</td></tr>
<tr><td align="left" valign="top" width="33%">Наст<wbr>ройки</td><td align="left" valign="top" width="67%">Коли<wbr>чество записей на стра<wbr>нице и пара<wbr>метры каби<wbr>нета</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>👥 Анкета объекта · 10 разделов</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Раздел</th><th width="670" align="left">Соде<wbr>ржание</th></tr></thead><tbody>
<tr><td align="right" valign="top" width="33%">1</td><td align="left" valign="top" width="67%">Иде<wbr>нти<wbr>фикация и кла<wbr>сси<wbr>фикация</td></tr>
<tr><td align="right" valign="top" width="33%">2</td><td align="left" valign="top" width="67%">Конта<wbr>кты и каналы связи</td></tr>
<tr><td align="right" valign="top" width="33%">3</td><td align="left" valign="top" width="67%">Адрес,<wbr> карта и окру<wbr>жение</td></tr>
<tr><td align="right" valign="top" width="33%">4</td><td align="left" valign="top" width="67%">Парко<wbr>вка и тра<wbr>нспорт</td></tr>
<tr><td align="right" valign="top" width="33%">5</td><td align="left" valign="top" width="67%">Цены,<wbr> наличие и оплата</td></tr>
<tr><td align="right" valign="top" width="33%">6</td><td align="left" valign="top" width="67%">Номе<wbr>рной фонд</td></tr>
<tr><td align="right" valign="top" width="33%">7</td><td align="left" valign="top" width="67%">Питание и точки F&amp;<wbr>B</td></tr>
<tr><td align="right" valign="top" width="33%">8</td><td align="left" valign="top" width="67%">Услуги и инфра<wbr>стру<wbr>ктура</td></tr>
<tr><td align="right" valign="top" width="33%">9</td><td align="left" valign="top" width="67%">Опи<wbr>сание и медиа</td></tr>
<tr><td align="right" valign="top" width="33%">10</td><td align="left" valign="top" width="67%">Правила и поли<wbr>тики</td></tr>
</tbody></table>

</details>

[Полная карта страниц и форм](docs/ROUTES.md).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="admin"></a>
<a id="administration"></a>
<a id="-административный-раздел"></a>

## 🔐 Администрирование

Администратор просматривает объекты размещения, участников, заявки и отзывы.

<table width="100%"><thead><tr><th width="330" align="left">Раздел</th><th width="670" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="33%">Обзор сервиса</td><td align="left" valign="top" width="67%">Коли<wbr>чество объе<wbr>ктов,<wbr> собс<wbr>тве<wbr>нников,<wbr> гостей,<wbr> заявок,<wbr> отзывов и диа<wbr>логов.</td></tr>
<tr><td align="left" valign="top" width="33%">Наст<wbr>ройки системы</td><td align="left" valign="top" width="67%">Сроки заявок,<wbr> пара<wbr>метры страниц и сводка по ста<wbr>тусам.</td></tr>
</tbody></table>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="components"></a>
<a id="backend"></a>
<a id="-серверная-часть"></a>

## 🔧 Компоненты

Обработчики публичной части и кабинетов получают данные объектов, поездок и сообщений через PHP.

<details>
<summary><strong>🔧 Компоненты серверной части · 6 групп</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Группа</th><th width="250" align="left">Распо<wbr>ложение</th><th width="500" align="left">Задача</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">Маршру<wbr>тизация</td><td align="left" valign="top" width="25%"><code>web/<wbr>router.<wbr>php</code></td><td align="left" valign="top" width="50%">Откры<wbr>тие страниц,<wbr> объе<wbr>ктов и слу<wbr>жебных адресов.</td></tr>
<tr><td align="left" valign="top" width="25%">Доступ</td><td align="left" valign="top" width="25%"><code>web/<wbr>inclu<wbr>des/<wbr>secur<wbr>ity.<wbr>php</code></td><td align="left" valign="top" width="50%">Сессии,<wbr> роли,<wbr> CSRF,<wbr> пара<wbr>метры и режим про<wbr>смотра.</td></tr>
<tr><td align="left" valign="top" width="25%">База</td><td align="left" valign="top" width="25%"><code>web/<wbr>inclu<wbr>des/<wbr>config.<wbr>php</code></td><td align="left" valign="top" width="50%">PDO и отде<wbr>льная конфи<wbr>гурация подклю<wbr>чения.</td></tr>
<tr><td align="left" valign="top" width="25%">Данные инте<wbr>рфейса</td><td align="left" valign="top" width="25%"><code>web/<wbr>api/</code></td><td align="left" valign="top" width="50%">Подска<wbr>зки,<wbr> заявки,<wbr> отзывы и соо<wbr>бщения.</td></tr>
<tr><td align="left" valign="top" width="25%">Пока<wbr>затели</td><td align="left" valign="top" width="25%"><code>web/<wbr>owners/<wbr>modul<wbr>es/</code></td><td align="left" valign="top" width="50%">Ста<wbr>тистика,<wbr> поиск объе<wbr>ктов и стра<wbr>ницы списков.</td></tr>
<tr><td align="left" valign="top" width="25%">Рабочие данные</td><td align="left" valign="top" width="25%"><code>datab<wbr>ase/</code></td><td align="left" valign="top" width="50%">Полный дамп и стру<wbr>ктура 16 таблиц и одного пре<wbr>дста<wbr>вления.</td></tr>
</tbody></table>

</details>

[Все 8 обработчиков API](docs/API.md). Обработка выполняется при HTTP-запросах; отдельные задания cron и таймеры не требуются.

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="stack"></a>
<a id="technologies"></a>
<a id="-технологии-разработки"></a>

## 🧰 Технологии

PHP и MySQL обслуживают каталог жилья и кабинеты. JavaScript переключает вкладки, раскрывает формы и помогает искать объекты.

<p align="center"><picture>
  <source media="(max-width:600px)" srcset="docs/assets/technologies-mobile.svg">
  <img src="docs/assets/technologies.svg" width="1028" alt="Технологии проекта">
</picture></p>

<details>
<summary>Технологии и их применение</summary>

<table width="100%">
<thead><tr><th width="330" align="left">Технология</th><th width="670" align="left">Применение</th></tr></thead>
<tbody>
<tr><td align="left" valign="top" width="33%">PHP 8.3 / PDO MySQL</td><td align="left" valign="top" width="67%">Стра<wbr>ницы,<wbr> доступ к данным,<wbr> сессии и API.</td></tr>
<tr><td align="left" valign="top" width="33%">MySQL 8.0</td><td align="left" valign="top" width="67%">Реля<wbr>ционное хра<wbr>нение данных,<wbr> индексы и связи.</td></tr>
<tr><td align="left" valign="top" width="33%">Java<wbr>Script / HTML5 / CSS3</td><td align="left" valign="top" width="67%">Вкладки,<wbr> поиск,<wbr> мода<wbr>льные окна и ада<wbr>птивная вёрстка.</td></tr>
<tr><td align="left" valign="top" width="33%">Nginx / PHP-<wbr>FPM</td><td align="left" valign="top" width="67%">Веб-сервер и выпо<wbr>лнение при<wbr>ложения.</td></tr>
<tr><td align="left" valign="top" width="33%">Manrope / Inter / Rubik</td><td align="left" valign="top" width="67%">Лока<wbr>льные шрифты инте<wbr>рфейса.</td></tr>
<tr><td align="left" valign="top" width="33%">Git / GitHub / Python 3</td><td align="left" valign="top" width="67%">Хра<wbr>нение исхо<wbr>дников и форми<wbr>рование ката<wbr>логов доку<wbr>мента<wbr>ции.</td></tr>
</tbody></table>

[Источники и лицензии](docs/THIRD_PARTY.md).

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="data"></a>
<a id="database"></a>
<a id="-база-данных"></a>

## 💾 Данные и хранение

Объекты размещения связаны с собственниками, заявками гостей, отзывами и перепиской.

<img src="docs/assets/readme-er.svg" width="100%" alt="Основные связи объектов, пользователей, заявок и сообщений">

<details>
<summary><strong>💾 Таблицы и представление · 17 объектов</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Таблица или пре<wbr>дста<wbr>вление</th><th width="250" align="left">Сто<wbr>лбцов</th><th width="500" align="left">Записей</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#admins"><code>admins</code></a></td><td align="right" valign="top" width="25%">4</td><td align="right" valign="top" width="50%">1</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#booking_messages"><code>booki<wbr>ng_<wbr>messa<wbr>ges</code></a></td><td align="right" valign="top" width="25%">10</td><td align="right" valign="top" width="50%">898</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#booking_requests"><code>booki<wbr>ng_<wbr>reque<wbr>sts</code></a></td><td align="right" valign="top" width="25%">18</td><td align="right" valign="top" width="50%">300</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#booking_requests_extended"><code>booki<wbr>ng_<wbr>reque<wbr>sts_<wbr>exten<wbr>ded</code></a></td><td align="right" valign="top" width="25%">35</td><td align="right" valign="top" width="50%">300</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#bookings"><code>booki<wbr>ngs</code></a></td><td align="right" valign="top" width="25%">13</td><td align="right" valign="top" width="50%">300</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#chat_conversations"><code>chat_<wbr>conve<wbr>rsati<wbr>ons</code></a></td><td align="right" valign="top" width="25%">8</td><td align="right" valign="top" width="50%">300</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#chat_messages"><code>chat_<wbr>messa<wbr>ges</code></a></td><td align="right" valign="top" width="25%">7</td><td align="right" valign="top" width="50%">898</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#favorites"><code>favor<wbr>ites</code></a></td><td align="right" valign="top" width="25%">4</td><td align="right" valign="top" width="50%">195</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#guest_reviews"><code>guest_<wbr>reviews</code></a></td><td align="right" valign="top" width="25%">7</td><td align="right" valign="top" width="50%">52</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#guests"><code>guests</code></a></td><td align="right" valign="top" width="25%">14</td><td align="right" valign="top" width="50%">39</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#owners"><code>owners</code></a></td><td align="right" valign="top" width="25%">12</td><td align="right" valign="top" width="50%">4</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#properties"><code>prope<wbr>rties</code></a></td><td align="right" valign="top" width="25%">66</td><td align="right" valign="top" width="50%">313</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#property_blocks"><code>prope<wbr>rty_<wbr>blocks</code></a></td><td align="right" valign="top" width="25%">7</td><td align="right" valign="top" width="50%">3130</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#property_images"><code>prope<wbr>rty_<wbr>images</code></a></td><td align="right" valign="top" width="25%">12</td><td align="right" valign="top" width="50%">345</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#reviews"><code>reviews</code></a></td><td align="right" valign="top" width="25%">8</td><td align="right" valign="top" width="50%">52</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#system_settings"><code>system_<wbr>setti<wbr>ngs</code></a></td><td align="right" valign="top" width="25%">6</td><td align="right" valign="top" width="50%">4</td></tr>
<tr><td align="left" valign="top" width="25%"><a href="docs/DATABASE.md#user_settings"><code>user_<wbr>setti<wbr>ngs</code></a></td><td align="right" valign="top" width="25%">7</td><td align="right" valign="top" width="50%">39</td></tr>
</tbody></table>

</details>

[Полный каталог столбцов](docs/DATABASE.md) · [Структура SQL](database/schema.sql) · [Полный дамп](database/demo.sql).

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="history"></a>
<a id="-история-изменений"></a>

## 🕘 История изменений

Изменения сгруппированы по выпускам. Для каждого указаны затронутые функции.

<table width="100%"><thead><tr><th width="250" align="left">Дата</th><th width="250" align="left">Версия</th><th width="500" align="left">Выпуск</th></tr></thead><tbody>
<tr><td align="left" valign="top" width="25%">8 ноября 2026</td><td align="right" valign="top" width="25%">1.0.0</td><td align="left" valign="top" width="50%">Первое издание исхо<wbr>дников: каталог,<wbr> три каби<wbr>нета,<wbr> анкеты объе<wbr>ктов,<wbr> демо<wbr>нстра<wbr>ционные поездки и соо<wbr>бщения,<wbr> лока<wbr>льные ресурсы и полный дамп.</td></tr>
</tbody></table>

[Полная история изменений](CHANGELOG.md).



---

[Все подразделы и поля анкеты](docs/OBJECT_FIELDS.md).

<!-- wdsr-attribution:start -->

<hr>

<p align="center">
  <strong><a href="https://wdsr.ru/">Создание сайтов WDSR.RU</a></strong><br>
  © 2026 Общество с ограниченной ответственностью «Веб Девелопмент Систем Рус»<br>
  <strong>ИНН</strong> 5043091883 &nbsp;·&nbsp; <strong>КПП</strong> 504301001 &nbsp;·&nbsp; <strong>ОГРН</strong> 1255000092995
</p>

<p align="center">
  Разработчик<br>
  <strong>Пыников Дмитрий Дмитриевич</strong> &nbsp;·&nbsp; <a href="https://t.me/pynikovdd">@pynikovdd</a>
</p>

<p align="center">
  <a href="https://vk.com/pynikovdd"><img src="docs/assets/wdsr/vk.svg" width="112" height="32" alt="ВКонтакте — @pynikovdd"></a>
  <a href="https://dzen.ru/pynikovdd"><img src="docs/assets/wdsr/dzen.svg" width="112" height="32" alt="Дзен — @pynikovdd"></a>
  <a href="https://t.me/pynikovdd"><img src="docs/assets/wdsr/telegram.svg" width="112" height="32" alt="Telegram — @pynikovdd"></a>
  <a href="https://max.ru/pynikovdd"><img src="docs/assets/wdsr/max.svg" width="112" height="32" alt="MAX — @pynikovdd"></a>
  <a href="https://x.com/pynikovdd"><img src="docs/assets/wdsr/x.svg" width="112" height="32" alt="X — @pynikovdd"></a>
  <a href="https://www.youtube.com/@pynikovdd"><img src="docs/assets/wdsr/youtube.svg" width="112" height="32" alt="YouTube — @pynikovdd"></a>
  <a href="https://rutube.ru/u/pynikovdd/"><img src="docs/assets/wdsr/rutube.svg" width="112" height="32" alt="RUTUBE — @pynikovdd"></a>
</p>

<p align="center"><a href="NOTICE">Сведения о правообладателе</a></p>

<!-- wdsr-attribution:end -->

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="docs"></a>

## 📚 Документация

Начните с руководства пользователя для повседневных задач. Остальные инструкции собраны в оглавлении.

[Руководство пользователя](docs/USER_GUIDE.md) · [Оглавление руководств](docs/INDEX.md)

<p align="right"><a href="#sections">↑ К разделам</a></p>
