<x-header title="Главная" />

<section class="hero">
    <div class="container">
        <h1 class="hero__title">Новости науки и технологий</h1>
        <p class="hero__text">Самое важное из мира технологий, медицины и космоса — каждый день.</p>
    </div>
</section>

<section class="container section">
    <div class="section__head">
        <h2 class="section__title">Все новости</h2>
        <div class="filters">
            <a href="{{ route('home') }}" class="filters__item filters__item--active">Все</a>
            @foreach ($categories as $category)
                <a href="{{ route('category', $category->slug) }}" class="filters__item">{{ $category->name }}</a>
            @endforeach
        </div>
    </div>

    <div class="grid">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="empty">Статей пока нет. Напишите первую в разделе «Журналист».</p>
        @endforelse
    </div>

    <div class="pagination-wrap">
        {{ $articles->links('pagination::bootstrap-4') }}
    </div>
</section>

<x-footer />
