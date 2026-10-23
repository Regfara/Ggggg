# Лабораторная работа №1 — «Веб сайт» (вёрстка)

Новостной сайт на Laravel на тему **«Научный прогресс»** (подкатегории: ИТ, медицина, космос).

## Структура

```
resources
├── css
│   └── app.css
├── js
│   └── app.js
└── views
    ├── components
    │   └── header.blade.php
    ├── index.blade.php
    └── welcome.blade.php
```

- `components/header.blade.php` — компонент с шапкой и подвалом, вызывается на каждой странице: `<x-header title="..."> ... </x-header>`.
- `index.blade.php` — все четыре раздела сайта. Какой показать, решает переменная `$page` из `routes/web.php`.

## Разделы

| Раздел | Адрес |
|---|---|
| Главная — все новости | `/` |
| Категория — одна категория (ИТ) | `/category` |
| Журналист — форма написания и редактирования статьи | `/journalist` |
| Админ — удаление, блокировка, редактирование статей и смена ролей | `/admin` |

## Запуск

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan serve
```

Открыть http://127.0.0.1:8000
