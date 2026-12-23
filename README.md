# travelsoft.reviews
Модуль "Оставьте отзыв" для BitrixFramework

Для установки модуля папку с файлами необходимо скопировать в /local/modules или клонировать
репозиторий
```
git clone https://github.com/dimabresky/travelsoft.reviews.git
```

Шаблоны включают микроразметку для индексации

## Зависимости фронтенда

В шаблоне `bootstrap` подключены плагины из каталога `plugins/` (Bootstrap 3, Fancybox, Raty, Readmore).
В комплекте поставляется **jQuery 3.7.1** (`plugins/jquery-3.7.1.min.js`, официальный minify с [code.jquery.com](https://code.jquery.com/), без изменений).

Модуль не подключает свою копию, только если на странице уже загружено расширение Bitrix `jquery3` / `jquery3_src` **и** файл этого расширения — jQuery **3.5.0 или новее**. На ядре main до 22.100 `jquery3` указывает на 3.3.1 (уязвима к CVE-2020-11022, CVE-2020-11023, CVE-2019-11358), поэтому в этом случае всё равно подключается 3.7.1.

`plugins/jquery-3.2.1.min.js` оставлен как совместимый alias: это та же сборка 3.7.1. Уже скопированные в `/local/components/travelsoft/reviews/` шаблоны продолжат открывать старый путь, пока шаблоны не будут скопированы заново (переустановка модуля или ручное копирование `install/components`). После обновления файлов модуля рекомендуется скопировать шаблоны повторно.

Вывод отзывов

![Вывод отзывов](https://github.com/dimabresky/travelsoft.reviews/raw/master/reviews-view.png)

Форма добавления отзыва

![Форма добавления отзыва](https://github.com/dimabresky/travelsoft.reviews/raw/master/reviews-form-add-view.png)

Галерея отзыва

![Галерея отзыва](https://github.com/dimabresky/travelsoft.reviews/raw/master/reviews-gallery-view.png)
