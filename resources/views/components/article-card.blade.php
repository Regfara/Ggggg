{{-- Карточка статьи: заголовок, категория, автор, дата. <x-article-card :article="$article" /> --}}
@props(['article'])

<article class="card">
    <div class="card__image card__image--{{ $article->category->slug }}">
        <a href="{{ route('category', $article->category->slug) }}" class="card__tag">{{ $article->category->name }}</a>
    </div>
    <div class="card__body">
        <h3 class="card__title">{{ $article->title }}</h3>
        <p class="card__excerpt">{{ \Illuminate\Support\Str::limit($article->body, 150) }}</p>
        <div class="card__meta">
            {{-- Автор берётся через связь статьи с пользователем (user_id) --}}
            <span>Автор: {{ $article->user->login }}</span>
            <span>{{ $article->created_at->format('d.m.Y') }}</span>
        </div>
    </div>
</article>
