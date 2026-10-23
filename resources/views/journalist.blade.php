<x-header title="Журналист" />

<section class="container section">
    <h1 class="section__title">Кабинет журналиста</h1>
    <p class="section__subtitle">Напишите новую статью или отредактируйте свою. Опубликованная статья появится на главной и в своей категории.</p>

    @if (session('success'))
        <div class="alert alert--success">{{ session('success') }}</div>
    @endif

    <div class="layout-2col">
        {{-- Форма создания / редактирования статьи --}}
        <form class="panel form" method="post"
              action="{{ $article ? route('articles.update', $article) : route('articles.store') }}">
            @csrf
            @if ($article)
                @method('PUT')
            @endif

            <h2 class="panel__title">{{ $article ? 'Редактирование статьи' : 'Новая статья' }}</h2>

            <label class="form__field">
                <span class="form__label">Заголовок</span>
                <input class="form__input @error('title') form__input--error @enderror" type="text" name="title"
                       value="{{ old('title', $article?->title) }}" placeholder="Введите заголовок статьи">
                @error('title') <span class="form__error">{{ $message }}</span> @enderror
            </label>

            <label class="form__field">
                <span class="form__label">Категория</span>
                <select class="form__input @error('category_id') form__input--error @enderror" name="category_id">
                    <option value="" disabled @selected(! old('category_id', $article?->category_id))>Выберите категорию</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $article?->category_id) == $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id') <span class="form__error">{{ $message }}</span> @enderror
            </label>

            <label class="form__field">
                <span class="form__label">Текст статьи</span>
                <textarea class="form__input form__textarea @error('body') form__input--error @enderror" name="body"
                          rows="12" placeholder="Полный текст статьи...">{{ old('body', $article?->body) }}</textarea>
                @error('body') <span class="form__error">{{ $message }}</span> @enderror
            </label>

            <div class="form__actions">
                <button class="btn btn--primary" type="submit">
                    {{ $article ? 'Сохранить и опубликовать' : 'Опубликовать' }}
                </button>
                <button class="btn btn--ghost" type="submit" name="draft" value="1">Сохранить черновик</button>
                @if ($article)
                    <a href="{{ route('journalist') }}" class="btn btn--ghost">Отмена</a>
                @endif
            </div>
        </form>

        {{-- Статьи текущего пользователя --}}
        <aside class="panel">
            <h2 class="panel__title">Мои статьи</h2>
            <ul class="my-articles">
                @forelse ($myArticles as $item)
                    <li class="my-articles__item">
                        <div>
                            <div class="my-articles__title">{{ $item->title }}</div>
                            <div class="my-articles__meta">
                                {{ $item->category->name }} · {{ $item->created_at->format('d.m.Y') }}
                                · {{ $item->is_published ? 'опубликована' : 'черновик' }}
                            </div>
                        </div>
                        <a href="{{ route('articles.edit', $item) }}" class="btn btn--small">Изменить</a>
                    </li>
                @empty
                    <li class="empty">У вас пока нет статей.</li>
                @endforelse
            </ul>
        </aside>
    </div>
</section>

<x-footer />
