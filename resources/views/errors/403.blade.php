@extends('layouts.app')
@section('title', 'Доступ запрещён — Eclipse Game')
@section('content')
<section class="error-page shell"><span class="error-code">403</span><div><span class="section-kicker">ДОСТУП ОГРАНИЧЕН</span><h1>Эта зона<br>не для всех.</h1><p>У вашей учётной записи нет прав для просмотра панели редакции. Публичные материалы и личный кабинет по-прежнему доступны.</p><div class="error-actions"><a class="button button--accent" href="{{ route('home') }}">На главную<x-icon name="arrow" /></a>@guest<a class="button button--outline" href="{{ route('login') }}">Войти в другой аккаунт</a>@else<a class="button button--outline" href="{{ route('cabinet') }}">В личный кабинет</a>@endguest</div></div></section>
@endsection
