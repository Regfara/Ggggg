<x-header title="Вход" />

<section class="container section">
    <form class="panel form auth" action="{{ route('login') }}" method="post">
        @csrf
        <h1 class="panel__title">Вход</h1>

        <label class="form__field">
            <span class="form__label">Логин</span>
            <input class="form__input @error('login') form__input--error @enderror" type="text" name="login"
                   value="{{ old('login') }}" autocomplete="username" autofocus>
            @error('login') <span class="form__error">{{ $message }}</span> @enderror
        </label>

        <label class="form__field">
            <span class="form__label">Пароль</span>
            <input class="form__input @error('password') form__input--error @enderror" type="password" name="password"
                   autocomplete="current-password">
            @error('password') <span class="form__error">{{ $message }}</span> @enderror
        </label>

        <label class="form__check">
            <input type="checkbox" name="remember" value="1"> Запомнить меня
        </label>

        <button class="btn btn--primary" type="submit">Войти</button>
        <p class="auth__hint">Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a></p>
    </form>
</section>

<x-footer />
