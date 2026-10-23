# Лабораторная работа №2 — «Веб сайт»

Новостной сайт на Laravel, тема «Научный прогресс». Статьи и пользователи хранятся в базе данных.

## Что сделано

- Регистрация и вход только по логину и паролю, пароль хранится в хешированном виде, логин уникальный, есть выход из аккаунта.
- **Главная** — все опубликованные статьи из базы, от новых к старым, с пагинацией. В карточке: заголовок, категория, автор, дата.
- **Категория** — статьи одной категории (по умолчанию «Технологии»). Любая другая открывается по адресу `/category/medicine`, `/category/space`.
- **Журналист** — создание и редактирование своих статей: заголовок, категория, текст. После сохранения статья появляется на главной и в своей категории. Можно сохранить черновик.
- **Админ** — список статей из базы (пока только вёрстка).
- Шапка и подвал вынесены в отдельные компоненты `components/header.blade.php` и `components/footer.blade.php` и подключаются на каждой странице.

## Файлы

```
app/Http/Controllers/ArticleController.php
app/Http/Controllers/AuthController.php
app/Models/Article.php
app/Models/Category.php
app/Models/User.php
database/factories/UserFactory.php
database/migrations/0001_01_01_000000_create_users_table.php
database/migrations/2026_10_23_000001_create_categories_table.php
database/migrations/2026_10_23_000002_create_articles_table.php
database/seeders/DatabaseSeeder.php
routes/web.php
resources/css/app.css
resources/views/components/header.blade.php
resources/views/components/footer.blade.php
resources/views/components/article-card.blade.php
resources/views/auth/login.blade.php
resources/views/auth/register.blade.php
resources/views/index.blade.php
resources/views/category.blade.php
resources/views/journalist.blade.php
resources/views/admin.blade.php
```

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

3. Скопировать папки `app`, `database`, `routes`, `resources` из репозитория в папку `news` с заменой файлов.

Windows:

```bash
xcopy /E /Y Ggggg\app app\
xcopy /E /Y Ggggg\database database\
xcopy /E /Y Ggggg\routes routes\
xcopy /E /Y Ggggg\resources resources\
```

Linux / macOS:

```bash
cp -r Ggggg/app Ggggg/database Ggggg/routes Ggggg/resources .
```

4. Создать таблицы и заполнить тестовыми данными (категории, пользователь, статьи):

```bash
php artisan migrate:fresh --seed
```

5. Запустить сервер:

```bash
php artisan serve
```

6. Открыть в браузере http://127.0.0.1:8000

Тестовый пользователь: логин `journalist`, пароль `password`. Можно зарегистрировать своего.

По умолчанию используется база SQLite (файл `database/database.sqlite`). Для MySQL поменять в `.env` строки `DB_CONNECTION`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` и снова выполнить шаг 4.

## Разделы

| Адрес | Раздел |
|---|---|
| `/` | Главная |
| `/category` | Категория «Технологии» |
| `/journalist` | Журналист (нужен вход) |
| `/admin` | Админ |
| `/register` | Регистрация |
| `/login` | Вход |

## Ошибка «no such table: articles»

Значит, таблицы ещё не созданы. В терминале остановить сервер (Ctrl + C) и выполнить:

```bash
cd C:\Users\User\Desktop\Ggggg-main\news
php artisan migrate:fresh --seed
php artisan serve
```

На вопрос о подтверждении ответить `yes`. Затем обновить страницу http://127.0.0.1:8000
