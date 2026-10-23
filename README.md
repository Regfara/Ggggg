# Лабораторная работа №1 — «Веб сайт» (вёрстка)

Новостной сайт на Laravel на тему **«Научный прогресс»** (подкатегории: ИТ, медицина, космос).

## Разделы

| Раздел | Адрес | Шаблон |
|---|---|---|
| Главная — все новости | `/` | `resources/views/index.blade.php` |
| Категория — одна категория (ИТ) | `/category` | `resources/views/category.blade.php` |
| Журналист — форма написания/редактирования статьи | `/journalist` | `resources/views/journalist.blade.php` |
| Админ — удаление, блокировка, редактирование статей и смена ролей | `/admin` | `resources/views/admin.blade.php` |

## Компоненты

Шапка и подвал вынесены в отдельные компоненты и вызываются на каждой странице отдельно:

```
resources/views/components/
├── header.blade.php        <x-header title="..." />
├── footer.blade.php        <x-footer />
└── article-card.blade.php  <x-article-card :article="$article" />
```

Стили: `public/css/style.css`. Маршруты: `routes/web.php` (пока с тестовыми данными, без базы данных).

## Запуск

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Открыть http://127.0.0.1:8000
