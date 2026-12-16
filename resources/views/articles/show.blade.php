@extends('layouts.app')
@section('title', $article->title.' — Eclipse Game')
@section('content')
<article class="article-page">
    <header class="article-hero shell">
        <div class="article-hero__meta"><a href="{{ route('categories.show', $article->category) }}">{{ $article->category->name }}</a><span>EG / {{ str_pad($article->id, 3, '0', STR_PAD_LEFT) }}</span></div>
        <h1>{{ $article->title }}</h1>
        <p class="article-lead">{{ $article->excerpt }}</p>
        <div class="article-byline"><div class="avatar">{{ mb_substr($article->author->name, 0, 1) }}</div><div><strong>{{ $article->author->name }}</strong><span>{{ $article->author->bio ?: 'Автор Eclipse Game' }}</span></div><time datetime="{{ $article->published_at?->toIso8601String() }}">{{ $article->published_at?->translatedFormat('d F Y, H:i') }}</time></div>
        @if($article->status !== 'published')<div class="draft-notice">Черновик виден только редакции. Для читателей материал пока недоступен.</div>@endif
    </header>
    <figure class="article-cover shell"><img src="{{ asset($article->cover_path) }}" alt="Обложка статьи: {{ $article->title }}" width="1600" height="900"><figcaption><span>ECLIPSE GAME / ORIGINAL STORY</span><span><x-icon name="eye" size="16" />{{ number_format($article->views, 0, '.', ' ') }} прочтений</span></figcaption></figure>
    <div class="article-layout shell">
        <aside class="article-score"><span class="section-kicker">ОЦЕНКА ЧИТАТЕЛЕЙ</span><div><x-icon name="star" size="24" /><strong>{{ number_format($article->averageRating(), 1) }}</strong><span>/ 5</span></div><p>{{ $article->reviews_count }} {{ trans_choice('отзыв|отзыва|отзывов', $article->reviews_count) }}</p><a href="#reviews">К отзывам</a></aside>
        <div class="article-content">
            @foreach(preg_split('/\R{2,}/', trim($article->content)) as $paragraph)
                <p>{{ $paragraph }}</p>
            @endforeach
            <div class="article-end"><span></span><strong>КОНЕЦ МАТЕРИАЛА</strong><span></span></div>
        </div>
    </div>
</article>

<section class="reviews-section shell" id="reviews">
    <div class="section-heading"><div><span class="section-kicker">ПОСЛЕ ТИТРОВ</span><h2>Отзывы читателей</h2></div><p>Оценивайте не только игру, но и делитесь собственным опытом. Один читатель — один развёрнутый отзыв.</p></div>
    <div class="reviews-layout">
        <div class="review-list">
            @forelse($article->reviews->sortByDesc('created_at') as $review)
                <article class="review"><header><div class="avatar">{{ mb_substr($review->user->name, 0, 1) }}</div><div><strong>{{ $review->user->name }}</strong><time datetime="{{ $review->created_at->toIso8601String() }}">{{ $review->created_at->diffForHumans() }}</time></div><span class="review-rating" aria-label="Оценка {{ $review->rating }} из 5">{{ $review->rating }}.0 <x-icon name="star" size="15" /></span></header><p>{{ $review->body }}</p></article>
            @empty
                <div class="empty-state"><x-icon name="message" size="30" /><h3>Здесь пока тихо</h3><p>Станьте первым, кто поделится мнением об этом материале.</p></div>
            @endforelse
        </div>
        <div class="review-form-wrap">
        @auth
            @if($userReview)
                <div class="your-review"><span class="section-kicker">ВАШ ОТЗЫВ</span><div class="your-review__rating">{{ $userReview->rating }}.0 <x-icon name="star" /></div><p>{{ $userReview->body }}</p><small>Спасибо! Ваш голос уже учитывается в рейтинге.</small></div>
            @else
                <form class="form-panel" action="{{ route('reviews.store', $article) }}" method="POST">
                    @csrf
                    <span class="section-kicker">ДОБАВИТЬ МНЕНИЕ</span><h3>Что скажете?</h3>
                    <fieldset class="rating-input"><legend>Ваша оценка</legend><div>
                    @for($i = 1; $i <= 5; $i++)<input type="radio" name="rating" id="rating-{{ $i }}" value="{{ $i }}" @checked(old('rating') == $i) @required(true)><label for="rating-{{ $i }}" title="{{ $i }} из 5">{{ $i }}<x-icon name="star" size="14" /></label>@endfor
                    </div></fieldset>
                    @error('rating')<span class="field-error">{{ $message }}</span>@enderror
                    <label class="field"><span>Отзыв</span><textarea name="body" rows="5" minlength="10" maxlength="1500" required placeholder="Что оказалось полезным? С чем не согласны?">{{ old('body') }}</textarea>@error('body')<span class="field-error">{{ $message }}</span>@enderror</label>
                    <button class="button button--accent" type="submit">Опубликовать отзыв<x-icon name="arrow" /></button>
                </form>
            @endif
        @else
            <div class="login-prompt"><x-icon name="message" size="28" /><h3>Присоединяйтесь к разговору</h3><p>Войдите, чтобы оставить отзыв и поставить оценку материалу.</p><a class="button button--accent" href="{{ route('login') }}">Войти и оценить<x-icon name="arrow" /></a></div>
        @endauth
        </div>
    </div>
</section>

@if($related->isNotEmpty())<section class="section shell related-section"><div class="section-heading"><div><span class="section-kicker">ПРОДОЛЖИТЬ</span><h2>Похожие материалы</h2></div></div><div class="article-grid">@foreach($related as $item)<x-article-card :article="$item" />@endforeach</div></section>@endif
@endsection
