<x-header title="{{ $categoryName }}" />

<section class="container section">
    <div class="breadcrumbs">
        <a href="{{ route('home') }}">Главная</a>
        <span>/</span>
        <span>{{ $categoryName }}</span>
    </div>

    <div class="category-head">
        <h1 class="section__title">{{ $categoryName }}</h1>
        <p class="category-head__text">
            Новости о прогрессе в области информационных технологий: искусственный интеллект,
            квантовые вычисления, разработка программного обеспечения.
        </p>
    </div>

    <div class="grid">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="empty">В этой категории пока нет новостей.</p>
        @endforelse
    </div>
</section>

<x-footer />
