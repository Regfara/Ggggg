<x-header title="Журналист" />

<section class="container section">
    <h1 class="section__title">Кабинет журналиста</h1>
    <p class="section__subtitle">Напишите новую статью или отредактируйте существующую. После отправки статья сохранится в базе данных и появится на сайте.</p>

    <div class="layout-2col">
        {{-- Форма написания / редактирования статьи (пока только вёрстка) --}}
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

        {{-- Список статей журналиста для редактирования --}}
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

<x-footer />
