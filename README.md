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
В комплекте поставляется **jQuery 3.7.1** (`plugins/jquery-3.7.1.min.js`, официальный minify с [code.jquery.com](https://code.jquery.com/)).
Если на странице уже загружено расширение Bitrix `jquery3`, модуль **не** подключает свою копию, чтобы не понижать версию jQuery на сайте.

Вывод отзывов

![Вывод отзывов](https://github.com/dimabresky/travelsoft.reviews/raw/master/reviews-view.png)

Форма добавления отзыва

![Форма добавления отзыва](https://github.com/dimabresky/travelsoft.reviews/raw/master/reviews-form-add-view.png)

Галерея отзыва

![Галерея отзыва](https://github.com/dimabresky/travelsoft.reviews/raw/master/reviews-gallery-view.png)
