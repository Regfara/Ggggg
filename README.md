# Лабораторная работа №1 — «Веб сайт»

Новостной сайт на Laravel, тема «Научный прогресс».

## Как запустить

Нужны PHP 8.2+ и Composer.

1. Создать проект Laravel:

```bash
composer create-project laravel/laravel news
cd news
```

2. Скачать этот репозиторий:

```bash
git clone https://github.com/Regfara/Ggggg
```

3. Скопировать папку `resources` из репозитория в папку `news` с заменой файлов.

Windows:

```bash
xcopy /E /Y Ggggg\resources resources\
```

Linux / macOS:

```bash
cp -r Ggggg/resources/. resources/
```

4. Заменить содержимое `routes/web.php`:

```php
<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'index');
Route::view('/category', 'index');
Route::view('/journalist', 'index');
Route::view('/admin', 'index');
```

5. Запустить сервер:

```bash
php artisan serve
```

6. Открыть в браузере http://127.0.0.1:8000

## Разделы

- `/` — Главная
- `/category` — Категория
- `/journalist` — Журналист
- `/admin` — Админ
