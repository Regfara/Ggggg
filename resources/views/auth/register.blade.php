<x-header title="Регистрация" />

<section class="container section">
    <form class="panel form auth" action="{{ route('register') }}" method="post">
        @csrf
        <h1 class="panel__title">Регистрация</h1>

        <label class="form__field">
            <span class="form__label">Логин</span>
            <input class="form__input @error('login') form__input--error @enderror" type="text" name="login"
                   value="{{ old('login') }}" autocomplete="username" autofocus>
            @error('login') <span class="form__error">{{ $message }}</span> @enderror
        </label>

        <label class="form__field">
            <span class="form__label">Пароль</span>
            <input class="form__input @error('password') form__input--error @enderror" type="password" name="password"
                   autocomplete="new-password">
            @error('password') <span class="form__error">{{ $message }}</span> @enderror
        </label>

        <label class="form__field">
            <span class="form__label">Подтверждение пароля</span>
            <input class="form__input" type="password" name="password_confirmation" autocomplete="new-password">
        </label>

        <button class="btn btn--primary" type="submit">Зарегистрироваться</button>
        <p class="auth__hint">Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a></p>
    </form>
</section>

<x-footer />
