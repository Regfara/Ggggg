<x-header title="Админ" />

<section class="container section">
    <h1 class="section__title">Панель администратора</h1>
    <p class="section__subtitle">Управление статьями и ролями пользователей.</p>

    {{-- Управление статьями: редактировать, блокировать, удалять --}}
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
                                @php
                                    $statusClass = match ($article['status']) {
                                        'Опубликована' => 'status--ok',
                                        'Заблокирована' => 'status--blocked',
                                        default => 'status--wait',
                                    };
                                @endphp
                                <span class="status {{ $statusClass }}">{{ $article['status'] }}</span>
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

    {{-- Форма изменения ролей пользователей --}}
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

<x-footer />
