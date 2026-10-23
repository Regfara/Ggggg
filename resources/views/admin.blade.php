<x-header title="Админ" />

<section class="container section">
    <h1 class="section__title">Панель администратора</h1>
    <p class="section__subtitle">Управление статьями и ролями пользователей (пока только вёрстка).</p>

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
                    @forelse ($articles as $article)
                        <tr>
                            <td>{{ $article->id }}</td>
                            <td class="table__title">{{ $article->title }}</td>
                            <td>{{ $article->user->login }}</td>
                            <td>{{ $article->category->name }}</td>
                            <td>
                                @if ($article->is_published)
                                    <span class="status status--ok">Опубликована</span>
                                @else
                                    <span class="status status--wait">Черновик</span>
                                @endif
                            </td>
                            <td>
                                <div class="actions">
                                    <button class="btn btn--small" type="button">Редактировать</button>
                                    <button class="btn btn--small btn--warning" type="button">Блокировать</button>
                                    <button class="btn btn--small btn--danger" type="button">Удалить</button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="empty">Статей пока нет.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>

<x-footer />
