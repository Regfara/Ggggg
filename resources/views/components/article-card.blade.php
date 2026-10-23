{{-- Карточка новости. Используется на главной и в категории: <x-article-card :article="$article" /> --}}
@props(['article'])

<article class="card">
    <div class="card__image card__image--{{ $article['slug'] }}">
        <span class="card__tag">{{ $article['category'] }}</span>
    </div>
    <div class="card__body">
        <h3 class="card__title"><a href="#">{{ $article['title'] }}</a></h3>
        <p class="card__excerpt">{{ $article['excerpt'] }}</p>
        <div class="card__meta">
            <span>{{ $article['author'] }}</span>
            <span>{{ $article['date'] }}</span>
        </div>
    </div>
</article>
