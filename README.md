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

<table width="100%"><thead><tr><th width="330" align="left">Направление</th><th width="670" align="left">Содержание</th></tr></thead><tbody>
<tr><td align="left" valign="top">Каталог</td><td align="left" valign="top">309 публичных объектов, в том числе 300 гостиниц; фильтры по городу, типу и категории.</td></tr>
<tr><td align="left" valign="top">Поездки</td><td align="left" valign="top">История заявок, даты, стоимость, статусы и переписка.</td></tr>
<tr><td align="left" valign="top">Объекты</td><td align="left" valign="top">Карточки собственника и десять разделов анкеты.</td></tr>
<tr><td align="left" valign="top">Обзор сервиса</td><td align="left" valign="top">Объекты, участники, заявки, отзывы и настройки.</td></tr>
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
<tr><td align="left" valign="top">Посетитель</td><td align="left" valign="top">Поиск, каталог, карточки и информационные страницы.</td></tr>
<tr><td align="left" valign="top">Гость</td><td align="left" valign="top">Просмотр поездок, избранного, отзывов и сообщений.</td></tr>
<tr><td align="left" valign="top">Собственник</td><td align="left" valign="top">Просмотр своих объектов, анкет, бронирований и показателей.</td></tr>
<tr><td align="left" valign="top">Администратор</td><td align="left" valign="top">Просмотр общей статистики и настроек.</td></tr>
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
<tr><td align="left" valign="top">Браузер</td><td align="left" valign="top">Формы, фильтры, вкладки и окна.</td></tr>
<tr><td align="left" valign="top">Nginx</td><td align="left" valign="top">HTTPS, статические файлы, маршрутизация и ограничения доступа.</td></tr>
<tr><td align="left" valign="top">PHP 8.3</td><td align="left" valign="top">Права, страницы, JSON API и расчёт показателей.</td></tr>
<tr><td align="left" valign="top">MySQL 8.0</td><td align="left" valign="top">Данные объектов, поездок, отзывов и участников.</td></tr>
<tr><td align="left" valign="top">Локальные ресурсы</td><td align="left" valign="top">Фотографии, шрифты, стили и сценарии интерфейса.</td></tr>
</tbody></table>

</details>

<p align="right"><a href="#sections">↑ К разделам</a></p>

---

<a id="structure"></a>
<a id="-структура-проекта"></a>

## 📂 Структура проекта

Главные точки входа и каталоги показывают, где искать код приложения, конфигурацию и документацию.

<img src="docs/assets/readme-structure.svg" width="100%" alt="Структура проекта: 595 файлов, 27 каталогов">

**595 файлов · 27 каталогов.** Прямые количества относятся только к непосредственным файлам и подкаталогам строки; корень учтён отдельно.

<details>
<summary><strong>📂 Все каталоги и корень · строк: 28</strong></summary>

<table width="100%"><thead><tr><th width="250" align="left">Каталог</th><th width="250" align="left">Файлов напрямую</th><th width="500" align="left">Подкаталогов напрямую</th></tr></thead><tbody>
<tr><td align="left" valign="top"><a href="."><code>.</code></a></td><td align="right" valign="top">10</td><td align="right" valign="top">7</td></tr>
<tr><td align="left" valign="top"><a href=".github"><code>.github</code></a></td><td align="right" valign="top">0</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><a href=".github/workflows"><code>.github/workflows</code></a></td><td align="right" valign="top">2</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="database"><code>database</code></a></td><td align="right" valign="top">3</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="deploy"><code>deploy</code></a></td><td align="right" valign="top">3</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><a href="deploy/errors"><code>deploy/errors</code></a></td><td align="right" valign="top">8</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="docs"><code>docs</code></a></td><td align="right" valign="top">21</td><td align="right" valign="top">2</td></tr>
<tr><td align="left" valign="top"><a href="docs/assets"><code>docs/assets</code></a></td><td align="right" valign="top">8</td><td align="right" valign="top">3</td></tr>
<tr><td align="left" valign="top"><a href="docs/assets/menu"><code>docs/assets/menu</code></a></td><td align="right" valign="top">28</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="docs/assets/technology-logos"><code>docs/assets/technology-logos</code></a></td><td align="right" valign="top">11</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="docs/assets/wdsr"><code>docs/assets/wdsr</code></a></td><td align="right" valign="top">9</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="docs/licenses"><code>docs/licenses</code></a></td><td align="right" valign="top">4</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="screenshots"><code>screenshots</code></a></td><td align="right" valign="top">48</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="tools"><code>tools</code></a></td><td align="right" valign="top">9</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="web"><code>web</code></a></td><td align="right" valign="top">13</td><td align="right" valign="top">10</td></tr>
<tr><td align="left" valign="top"><a href="web/admin"><code>web/admin</code></a></td><td align="right" valign="top">2</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="web/api"><code>web/api</code></a></td><td align="right" valign="top">8</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="web/css"><code>web/css</code></a></td><td align="right" valign="top">12</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><a href="web/css/fonts"><code>web/css/fonts</code></a></td><td align="right" valign="top">13</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="web/guests"><code>web/guests</code></a></td><td align="right" valign="top">0</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><a href="web/guests/modules"><code>web/guests/modules</code></a></td><td align="right" valign="top">1</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="web/icons"><code>web/icons</code></a></td><td align="right" valign="top">1</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="web/images"><code>web/images</code></a></td><td align="right" valign="top">338</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="web/includes"><code>web/includes</code></a></td><td align="right" valign="top">9</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="web/js"><code>web/js</code></a></td><td align="right" valign="top">11</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="web/owners"><code>web/owners</code></a></td><td align="right" valign="top">0</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><a href="web/owners/modules"><code>web/owners/modules</code></a></td><td align="right" valign="top">8</td><td align="right" valign="top">0</td></tr>
<tr><td align="left" valign="top"><a href="web/pages"><code>web/pages</code></a></td><td align="right" valign="top">15</td><td align="right" valign="top">0</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Страница</th><th width="250" align="left">Адрес</th><th width="500" align="left">Назначение</th></tr></thead><tbody>
<tr><td align="left" valign="top">Главная</td><td align="left" valign="top"><a href="https://gdeostatsya.wdsr.ru/">/</a></td><td align="left" valign="top">Поиск жилья, преимущества сервиса и переход к кабинетам</td></tr>
<tr><td align="left" valign="top">О сервисе</td><td align="left" valign="top"><a href="https://gdeostatsya.wdsr.ru/about">/about</a></td><td align="left" valign="top">Назначение каталога и источники сведений</td></tr>
<tr><td align="left" valign="top">Каталог</td><td align="left" valign="top"><a href="https://gdeostatsya.wdsr.ru/catalog">/catalog</a></td><td align="left" valign="top">Города, тип размещения, звёзды, стоимость и страницы выдачи</td></tr>
<tr><td align="left" valign="top">Карточка объекта</td><td align="left" valign="top"><a href="https://gdeostatsya.wdsr.ru/property?id=1">/property?id=1</a></td><td align="left" valign="top">Описание, фотографии, расположение, удобства, условия и отзывы</td></tr>
<tr><td align="left" valign="top">Поиск</td><td align="left" valign="top"><a href="https://gdeostatsya.wdsr.ru/search">/search</a></td><td align="left" valign="top">Переход к отфильтрованному каталогу</td></tr>
<tr><td align="left" valign="top">Гостям</td><td align="left" valign="top"><a href="https://gdeostatsya.wdsr.ru/guests">/guests</a></td><td align="left" valign="top">Подготовка поездки и работа с избранным</td></tr>
<tr><td align="left" valign="top">Клиентам</td><td align="left" valign="top"><a href="https://gdeostatsya.wdsr.ru/clients">/clients</a></td><td align="left" valign="top">Поиск размещения для поездок и помощь</td></tr>
<tr><td align="left" valign="top">Агентам</td><td align="left" valign="top"><a href="https://gdeostatsya.wdsr.ru/agents">/agents</a></td><td align="left" valign="top">Подбор объектов и сведения для партнёров</td></tr>
<tr><td align="left" valign="top">Владельцам</td><td align="left" valign="top"><a href="https://gdeostatsya.wdsr.ru/owners">/owners</a></td><td align="left" valign="top">Информация о размещении объекта и вход в кабинет</td></tr>
<tr><td align="left" valign="top">Выбор кабинета</td><td align="left" valign="top"><a href="https://gdeostatsya.wdsr.ru/login.php">/login.php</a></td><td align="left" valign="top">Вход гостя, собственника или администратора</td></tr>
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

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Содержание</th></tr></thead><tbody>
<tr><td align="left" valign="top">Профиль</td><td align="left" valign="top">Имя, контакты и сведения гостя</td></tr>
<tr><td align="left" valign="top">Бронирования</td><td align="left" valign="top">Поездки, сроки, стоимость, статусы и сообщения</td></tr>
<tr><td align="left" valign="top">Избранное</td><td align="left" valign="top">Сохранённые объекты размещения</td></tr>
<tr><td align="left" valign="top">Отзывы</td><td align="left" valign="top">История оценок и впечатлений о поездках</td></tr>
<tr><td align="left" valign="top">Переписка</td><td align="left" valign="top">Диалоги по объектам и заявкам</td></tr>
<tr><td align="left" valign="top">Настройки</td><td align="left" valign="top">Параметры списка и уведомлений</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>🏨 Кабинет собственника · 6 вкладок</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Вкладка</th><th width="670" align="left">Содержание</th></tr></thead><tbody>
<tr><td align="left" valign="top">Статистика</td><td align="left" valign="top">Объекты, заявки, суммы бронирований, оценки и показатели по месяцам</td></tr>
<tr><td align="left" valign="top">Профиль объекта</td><td align="left" valign="top">Поиск по своим объектам, страницы списка и заполненность анкет</td></tr>
<tr><td align="left" valign="top">Мой профиль</td><td align="left" valign="top">Контакты собственника и данные компании</td></tr>
<tr><td align="left" valign="top">Бронирования</td><td align="left" valign="top">Фильтры заявок, статусы, гости и чат по заявке</td></tr>
<tr><td align="left" valign="top">Отзывы</td><td align="left" valign="top">Оценки гостей по объектам владельца</td></tr>
<tr><td align="left" valign="top">Настройки</td><td align="left" valign="top">Количество записей на странице и параметры кабинета</td></tr>
</tbody></table>

</details>
<details>
<summary><strong>👥 Анкета объекта · 10 разделов</strong></summary>

<table width="100%"><thead><tr><th width="330" align="left">Раздел</th><th width="670" align="left">Содержание</th></tr></thead><tbody>
<tr><td align="right" valign="top">1</td><td align="left" valign="top">Идентификация и классификация</td></tr>
<tr><td align="right" valign="top">2</td><td align="left" valign="top">Контакты и каналы связи</td></tr>
<tr><td align="right" valign="top">3</td><td align="left" valign="top">Адрес, карта и окружение</td></tr>
<tr><td align="right" valign="top">4</td><td align="left" valign="top">Парковка и транспорт</td></tr>
<tr><td align="right" valign="top">5</td><td align="left" valign="top">Цены, наличие и оплата</td></tr>
<tr><td align="right" valign="top">6</td><td align="left" valign="top">Номерной фонд</td></tr>
<tr><td align="right" valign="top">7</td><td align="left" valign="top">Питание и точки F&amp;B</td></tr>
<tr><td align="right" valign="top">8</td><td align="left" valign="top">Услуги и инфраструктура</td></tr>
<tr><td align="right" valign="top">9</td><td align="left" valign="top">Описание и медиа</td></tr>
<tr><td align="right" valign="top">10</td><td align="left" valign="top">Правила и политики</td></tr>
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
<tr><td align="left" valign="top">Обзор сервиса</td><td align="left" valign="top">Количество объектов, собственников, гостей, заявок, отзывов и диалогов.</td></tr>
<tr><td align="left" valign="top">Настройки системы</td><td align="left" valign="top">Сроки заявок, параметры страниц и сводка по статусам.</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Группа</th><th width="250" align="left">Расположение</th><th width="500" align="left">Задача</th></tr></thead><tbody>
<tr><td align="left" valign="top">Маршрутизация</td><td align="left" valign="top"><code>web/router.php</code></td><td align="left" valign="top">Открытие страниц, объектов и служебных адресов.</td></tr>
<tr><td align="left" valign="top">Доступ</td><td align="left" valign="top"><code>web/includes/security.php</code></td><td align="left" valign="top">Сессии, роли, CSRF, параметры и режим просмотра.</td></tr>
<tr><td align="left" valign="top">База</td><td align="left" valign="top"><code>web/includes/config.php</code></td><td align="left" valign="top">PDO и отдельная конфигурация подключения.</td></tr>
<tr><td align="left" valign="top">Данные интерфейса</td><td align="left" valign="top"><code>web/api/</code></td><td align="left" valign="top">Подсказки, заявки, отзывы и сообщения.</td></tr>
<tr><td align="left" valign="top">Показатели</td><td align="left" valign="top"><code>web/owners/modules/</code></td><td align="left" valign="top">Статистика, поиск объектов и страницы списков.</td></tr>
<tr><td align="left" valign="top">Рабочие данные</td><td align="left" valign="top"><code>database/</code></td><td align="left" valign="top">Полный дамп и структура 16 таблиц и одного представления.</td></tr>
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
<tr><td align="left" valign="top">PHP 8.3 / PDO MySQL</td><td align="left" valign="top">Страницы, доступ к данным, сессии и API.</td></tr>
<tr><td align="left" valign="top">MySQL 8.0</td><td align="left" valign="top">Реляционное хранение данных, индексы и связи.</td></tr>
<tr><td align="left" valign="top">JavaScript / HTML5 / CSS3</td><td align="left" valign="top">Вкладки, поиск, модальные окна и адаптивная вёрстка.</td></tr>
<tr><td align="left" valign="top">Nginx / PHP-FPM</td><td align="left" valign="top">Веб-сервер и выполнение приложения.</td></tr>
<tr><td align="left" valign="top">Manrope / Inter / Rubik</td><td align="left" valign="top">Локальные шрифты интерфейса.</td></tr>
<tr><td align="left" valign="top">Git / GitHub / Python 3</td><td align="left" valign="top">Хранение исходников и формирование каталогов документации.</td></tr>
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

<table width="100%"><thead><tr><th width="250" align="left">Таблица или представление</th><th width="250" align="left">Столбцов</th><th width="500" align="left">Записей</th></tr></thead><tbody>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#admins"><code>admins</code></a></td><td align="right" valign="top">4</td><td align="right" valign="top">1</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#booking_messages"><code>booking_messages</code></a></td><td align="right" valign="top">10</td><td align="right" valign="top">898</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#booking_requests"><code>booking_requests</code></a></td><td align="right" valign="top">18</td><td align="right" valign="top">300</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#booking_requests_extended"><code>booking_requests_extended</code></a></td><td align="right" valign="top">35</td><td align="right" valign="top">300</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#bookings"><code>bookings</code></a></td><td align="right" valign="top">13</td><td align="right" valign="top">300</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#chat_conversations"><code>chat_conversations</code></a></td><td align="right" valign="top">8</td><td align="right" valign="top">300</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#chat_messages"><code>chat_messages</code></a></td><td align="right" valign="top">7</td><td align="right" valign="top">898</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#favorites"><code>favorites</code></a></td><td align="right" valign="top">4</td><td align="right" valign="top">195</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#guest_reviews"><code>guest_reviews</code></a></td><td align="right" valign="top">7</td><td align="right" valign="top">52</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#guests"><code>guests</code></a></td><td align="right" valign="top">14</td><td align="right" valign="top">39</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#owners"><code>owners</code></a></td><td align="right" valign="top">12</td><td align="right" valign="top">4</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#properties"><code>properties</code></a></td><td align="right" valign="top">66</td><td align="right" valign="top">313</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#property_blocks"><code>property_blocks</code></a></td><td align="right" valign="top">7</td><td align="right" valign="top">3130</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#property_images"><code>property_images</code></a></td><td align="right" valign="top">12</td><td align="right" valign="top">345</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#reviews"><code>reviews</code></a></td><td align="right" valign="top">8</td><td align="right" valign="top">52</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#system_settings"><code>system_settings</code></a></td><td align="right" valign="top">6</td><td align="right" valign="top">4</td></tr>
<tr><td align="left" valign="top"><a href="docs/DATABASE.md#user_settings"><code>user_settings</code></a></td><td align="right" valign="top">7</td><td align="right" valign="top">39</td></tr>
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
<tr><td align="left" valign="top">8 ноября 2026</td><td align="right" valign="top">1.0.0</td><td align="left" valign="top">Первое издание исходников: каталог, три кабинета, анкеты объектов, демонстрационные поездки и сообщения, локальные ресурсы и полный дамп.</td></tr>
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
