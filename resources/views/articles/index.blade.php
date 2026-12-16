@extends('layouts.app')
@section('title', $heading.' — Eclipse Game')
@section('content')
<section class="archive-head shell">
    <span class="section-kicker">АРХИВ / ECLIPSE GAME</span>
    <h1>{{ $heading }}</h1>
    <p>{{ $description }}</p>
    @isset($query)<a class="text-link" href="{{ route('search') }}">Сбросить запрос<x-icon name="close" size="16" /></a>@endisset
</section>
<section class="section shell section--tight">
    <div class="article-grid article-grid--archive">
        @forelse($articles as $article)
            <x-article-card :article="$article" />
        @empty
            <div class="empty-state"><x-icon name="search" size="32" /><h2>Ничего не найдено</h2><p>Попробуйте более короткий запрос или выберите категорию в меню.</p><a class="button button--accent" href="{{ route('home') }}">Вернуться на главную</a></div>
        @endforelse
    </div>
    <x-pagination :paginator="$articles" />
</section>
@endsection
