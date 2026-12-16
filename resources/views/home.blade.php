@extends('layouts.app')

@section('title', 'Eclipse Game — игры имеют значение')

@section('content')
@if($featured)
<section class="hero shell">
    <div class="hero-image">
        <img src="{{ asset($featured->cover_path) }}" alt="Обложка материала: {{ $featured->title }}" width="1400" height="900">
        <span class="hero-index">EG / 001</span>
    </div>
    <div class="hero-copy">
        <span class="section-kicker">{{ $featured->category->name }} · Материал дня</span>
        <h1>{{ $featured->title }}</h1>
        <p>{{ $featured->excerpt }}</p>
        <div class="hero-bottom">
            <a class="button button--accent" href="{{ route('articles.show', $featured) }}">Читать материал<x-icon name="arrow" /></a>
            <div class="hero-author"><span>Текст</span><strong>{{ $featured->author->name }}</strong><time datetime="{{ $featured->published_at->toIso8601String() }}">{{ $featured->published_at->translatedFormat('d F, H:i') }}</time></div>
        </div>
    </div>
</section>
@endif

<div class="ticker" aria-label="Темы Eclipse Game"><div class="ticker-track"><span>ИГРЫ КАК ИСКУССТВО</span><i></i><span>СЮЖЕТЫ КАК СИСТЕМЫ</span><i></i><span>МНЕНИЯ БЕЗ ШУМА</span><i></i><span>ИГРЫ КАК ИСКУССТВО</span><i></i><span>СЮЖЕТЫ КАК СИСТЕМЫ</span><i></i><span>МНЕНИЯ БЕЗ ШУМА</span></div></div>

<section class="section shell latest-section">
    <div class="section-heading"><div><span class="section-kicker">СВЕЖИЙ СИГНАЛ</span><h2>Сейчас в ленте</h2></div><p>Обзоры, разборы механик и практические советы — без гонки за громкими заголовками.</p></div>
    <div class="content-with-aside">
        <div>
            <div class="article-grid">
                @forelse($articles as $article)
                    <x-article-card :article="$article" :wide="$loop->first" />
                @empty
                    <div class="empty-state"><x-icon name="file" size="32" /><h3>Лента готовится к запуску</h3><p>Загляните позже или предложите свою тему через личный кабинет.</p></div>
                @endforelse
            </div>
            <x-pagination :paginator="$articles" />
        </div>
        <aside class="community-rail" aria-labelledby="community-title">
            <span class="section-kicker">НАРОДНАЯ ПОВЕСТКА</span>
            <h2 id="community-title">Что написать<br>следующим?</h2>
            <p>Голосуйте за идеи читателей. Редакция забирает самые заметные темы в работу.</p>
            <div class="proposal-rail-list">
                @foreach($popularProposals as $proposal)
                    <a href="{{ auth()->check() ? route('cabinet').'#community' : route('login') }}" class="proposal-rail-item">
                        <span class="proposal-votes"><strong>{{ $proposal->votes_count }}</strong> голосов</span>
                        <h3>{{ $proposal->title }}</h3>
                        <span class="proposal-author">{{ $proposal->user->name }} <x-icon name="arrow-up-right" size="16" /></span>
                    </a>
                @endforeach
            </div>
            <a class="text-link" href="{{ auth()->check() ? route('cabinet') : route('register') }}">{{ auth()->check() ? 'Перейти к голосованию' : 'Присоединиться к сообществу' }}<x-icon name="arrow" size="17" /></a>
        </aside>
    </div>
</section>

<section class="categories-band">
    <div class="shell"><span class="section-kicker">НАВИГАЦИЯ ПО ЖАНРАМ МЫСЛИ</span><div class="category-links">
    @foreach($categories as $category)
        <a href="{{ route('categories.show', $category) }}"><span>{{ $category->name }}</span><x-icon name="arrow-up-right" /></a>
    @endforeach
    </div></div>
</section>
@endsection
