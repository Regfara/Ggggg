{{-- Все разделы сайта. Какой раздел показать, определяет переменная $page из routes/web.php --}}
@php
    $titles = [
        'home' => 'Главная',
        'category' => 'Информационные технологии',
        'journalist' => 'Журналист',
        'admin' => 'Админ',
    ];
@endphp

<x-header :title="$titles[$page]">

{{-- ================= ГЛАВНАЯ ================= --}}
@if ($page === 'home')
    <section class="hero">
        <div class="container">
            <h1 class="hero__title">Новости науки и технологий</h1>
            <p class="hero__text">Самое важное из мира информационных технологий, медицины и космоса — каждый день.</p>
        </div>
    </section>

    <section class="container section">
        <div class="section__head">
            <h2 class="section__title">Все новости</h2>
            <div class="filters">
                <a href="{{ route('home') }}" class="filters__item filters__item--active">Все</a>
                <a href="{{ route('category') }}" class="filters__item">ИТ</a>
                <a href="#" class="filters__item">Медицина</a>
                <a href="#" class="filters__item">Космос</a>
            </div>
        </div>

        <div class="grid">
            @foreach ($articles as $article)
                <article class="card">
                    <div class="card__image card__image--{{ $article['slug'] }}">
                        <span class="card__tag">{{ $article['category'] }}</span>
                    </div>
                    <div class="card__body">
                        <h3 class="card__title"><a href="#">{{ $article['title'] }}</a></h3>
                        <p class="card__excerpt">{{ $article['excerpt'] }}</p>
                        <div class="card__meta">
                            <span>{{ $article['author'] }}</span>
                            <span>{{ $article['date'] }}</span>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
@endif

{{-- ================= КАТЕГОРИЯ ================= --}}
@if ($page === 'category')
    <section class="container section">
        <div class="breadcrumbs">
            <a href="{{ route('home') }}">Главная</a>
            <span>/</span>
            <span>Информационные технологии</span>
        </div>

        <div class="category-head">
            <h1 class="section__title">Информационные технологии</h1>
            <p class="category-head__text">
                Новости о прогрессе в области информационных технологий: искусственный интеллект,
                квантовые вычисления, разработка программного обеспечения.
            </p>
        </div>

        <div class="grid">
            @foreach ($articles as $article)
                @if ($article['slug'] === 'it')
                    <article class="card">
                        <div class="card__image card__image--{{ $article['slug'] }}">
                            <span class="card__tag">{{ $article['category'] }}</span>
                        </div>
                        <div class="card__body">
                            <h3 class="card__title"><a href="#">{{ $article['title'] }}</a></h3>
                            <p class="card__excerpt">{{ $article['excerpt'] }}</p>
                            <div class="card__meta">
                                <span>{{ $article['author'] }}</span>
                                <span>{{ $article['date'] }}</span>
                            </div>
                        </div>
                    </article>
                @endif
            @endforeach
        </div>
    </section>
@endif

{{-- ================= ЖУРНАЛИСТ ================= --}}
@if ($page === 'journalist')
    <section class="container section">
        <h1 class="section__title">Кабинет журналиста</h1>
        <p class="section__subtitle">Напишите новую статью или отредактируйте существующую. После отправки статья сохранится в базе данных и появится на сайте.</p>

        <div class="layout-2col">
            <form class="panel form" action="#" method="post" enctype="multipart/form-data">
                @csrf
                <h2 class="panel__title">Новая статья</h2>

                <label class="form__field">
                    <span class="form__label">Заголовок</span>
                    <input class="form__input" type="text" name="title" placeholder="Введите заголовок статьи" required>
                </label>

                <div class="form__row">
                    <label class="form__field">
                        <span class="form__label">Категория</span>
                        <select class="form__input" name="category" required>
                            <option value="" disabled selected>Выберите категорию</option>
                            <option value="it">Информационные технологии</option>
                            <option value="medicine">Медицина</option>
                            <option value="space">Космос</option>
                        </select>
                    </label>

                    <label class="form__field">
                        <span class="form__label">Дата публикации</span>
                        <input class="form__input" type="date" name="published_at">
                    </label>
                </div>

                <label class="form__field">
                    <span class="form__label">Краткое описание</span>
                    <textarea class="form__input" name="excerpt" rows="2" placeholder="Пара предложений для карточки новости"></textarea>
                </label>

                <label class="form__field">
                    <span class="form__label">Текст статьи</span>
                    <textarea class="form__input form__textarea" name="body" rows="10" placeholder="Текст статьи..." required></textarea>
                </label>

                <label class="form__field">
                    <span class="form__label">Обложка</span>
                    <input class="form__input" type="file" name="image" accept="image/*">
                </label>

                <div class="form__actions">
                    <button class="btn btn--primary" type="submit">Отправить на публикацию</button>
                    <button class="btn btn--ghost" type="submit" name="draft" value="1">Сохранить черновик</button>
                </div>
            </form>

            <aside class="panel">
                <h2 class="panel__title">Мои статьи</h2>
                <ul class="my-articles">
                    @foreach ($articles as $article)
                        <li class="my-articles__item">
                            <div>
                                <div class="my-articles__title">{{ $article['title'] }}</div>
                                <div class="my-articles__meta">{{ $article['category'] }} · {{ $article['date'] }}</div>
                            </div>
                            <a href="#" class="btn btn--small">Редактировать</a>
                        </li>
                    @endforeach
                </ul>
            </aside>
        </div>
    </section>
@endif

{{-- ================= АДМИН ================= --}}
@if ($page === 'admin')
    <section class="container section">
        <h1 class="section__title">Панель администратора</h1>
        <p class="section__subtitle">Управление статьями и ролями пользователей.</p>

        <div class="panel">
            <h2 class="panel__title">Статьи</h2>
            <div class="table-wrap">
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Заголовок</th>
                            <th>Автор</th>
                            <th>Категория</th>
                            <th>Статус</th>
                            <th>Действия</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($articles as $article)
                            <tr>
                                <td>{{ $article['id'] }}</td>
                                <td class="table__title">{{ $article['title'] }}</td>
                                <td>{{ $article['author'] }}</td>
                                <td>{{ $article['category'] }}</td>
                                <td>
                                    @if ($article['status'] === 'Опубликована')
                                        <span class="status status--ok">{{ $article['status'] }}</span>
                                    @elseif ($article['status'] === 'Заблокирована')
                                        <span class="status status--blocked">{{ $article['status'] }}</span>
                                    @else
                                        <span class="status status--wait">{{ $article['status'] }}</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="#" class="btn btn--small">Редактировать</a>
                                        <form action="#" method="post">
                                            @csrf
                                            <button class="btn btn--small btn--warning" type="submit">
                                                {{ $article['status'] === 'Заблокирована' ? 'Разблокировать' : 'Блокировать' }}
                                            </button>
                                        </form>
                                        <form action="#" method="post">
                                            @csrf
                                            @method('DELETE')
                                            <button class="btn btn--small btn--danger" type="submit">Удалить</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="panel">
            <h2 class="panel__title">Роли пользователей</h2>
            <form action="#" method="post">
                @csrf
                <div class="table-wrap">
                    <table class="table">
                        <thead>
                            <tr>
                                <th>Пользователь</th>
                                <th>Email</th>
                                <th>Роль</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $i => $user)
                                <tr>
                                    <td>{{ $user['name'] }}</td>
                                    <td>{{ $user['email'] }}</td>
                                    <td>
                                        <select class="form__input form__input--small" name="roles[{{ $i }}]">
                                            <option value="user" @selected($user['role'] === 'user')>Пользователь</option>
                                            <option value="journalist" @selected($user['role'] === 'journalist')>Журналист</option>
                                            <option value="admin" @selected($user['role'] === 'admin')>Администратор</option>
                                        </select>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="form__actions">
                    <button class="btn btn--primary" type="submit">Сохранить роли</button>
                </div>
            </form>
        </div>
    </section>
@endif

</x-header>
