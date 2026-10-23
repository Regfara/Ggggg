{{-- Компонент подвала сайта. Подключается на каждой странице: <x-footer /> --}}
</main>

<footer class="footer">
    <div class="container footer__inner">
        <div>
            <div class="footer__logo">Научный прогресс</div>
            <p class="footer__text">Новости науки и технологий: технологии, медицина, космос.</p>
        </div>

        <nav class="footer__nav">
            <a href="{{ route('home') }}">Главная</a>
            <a href="{{ route('category') }}">Категория</a>
            <a href="{{ route('journalist') }}">Журналист</a>
            <a href="{{ route('admin') }}">Админ</a>
        </nav>

        <div class="footer__copy">&copy; {{ date('Y') }} Научный прогресс. Все права защищены.</div>
    </div>
</footer>

</body>
</html>
