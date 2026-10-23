<x-header :title="$category->name" />

<section class="container section">
    <div class="breadcrumbs">
        <a href="{{ route('home') }}">Главная</a>
        <span>/</span>
        <span>{{ $category->name }}</span>
    </div>

    <div class="section__head">
        <h1 class="section__title">{{ $category->name }}</h1>
        <div class="filters">
            @foreach ($categories as $item)
                <a href="{{ route('category', $item->slug) }}"
                   class="filters__item {{ $item->id === $category->id ? 'filters__item--active' : '' }}">{{ $item->name }}</a>
            @endforeach
        </div>
    </div>

    <div class="grid">
        @forelse ($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <p class="empty">В этой категории пока нет статей.</p>
        @endforelse
    </div>

    <div class="pagination-wrap">
        {{ $articles->links('pagination::bootstrap-4') }}
    </div>
</section>

<x-footer />
