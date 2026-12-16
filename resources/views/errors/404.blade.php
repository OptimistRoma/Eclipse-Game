@extends('layouts.app')
@section('title', 'Страница не найдена — Eclipse Game')
@section('content')
<section class="error-page shell"><span class="error-code">404</span><div><span class="section-kicker">СИГНАЛ ПОТЕРЯН</span><h1>Такой страницы<br>нет в галактике.</h1><p>Возможно, материал ещё не опубликован, адрес изменился или ссылка оказалась неточной.</p><div class="error-actions"><a class="button button--accent" href="{{ route('home') }}">Вернуться на главную<x-icon name="arrow" /></a><a class="button button--outline" href="{{ route('search') }}">Открыть поиск</a></div></div></section>
@endsection
