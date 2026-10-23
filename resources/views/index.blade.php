<x-header title="Главная" />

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
            <x-article-card :article="$article" />
        @endforeach
    </div>
</section>

<x-footer />
