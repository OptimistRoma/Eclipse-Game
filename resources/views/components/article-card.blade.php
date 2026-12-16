@props(['article', 'wide' => false])
<article {{ $attributes->class(['article-card', 'article-card--wide' => $wide]) }}>
    <a class="article-card__image image-link" href="{{ route('articles.show', $article) }}">
        <img src="{{ asset($article->cover_path) }}" alt="Обложка: {{ $article->title }}" loading="lazy" width="800" height="500">
        <span class="article-card__category">{{ $article->category->name }}</span>
    </a>
    <div class="article-card__body">
        <div class="meta-line"><time datetime="{{ $article->published_at->toIso8601String() }}">{{ $article->published_at->translatedFormat('d MMMM') }}</time><span>{{ $article->author->name }}</span></div>
        <h3><a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a></h3>
        <p>{{ $article->excerpt }}</p>
        <div class="article-card__footer">
            <span class="rating"><x-icon name="star" size="16" />{{ number_format($article->averageRating(), 1) }} <span>({{ $article->reviews_count }})</span></span>
            <span><x-icon name="eye" size="16" />{{ number_format($article->views, 0, '.', ' ') }}</span>
            <a class="read-link" href="{{ route('articles.show', $article) }}" aria-label="Читать: {{ $article->title }}"><x-icon name="arrow-up-right" /></a>
        </div>
    </div>
</article>
