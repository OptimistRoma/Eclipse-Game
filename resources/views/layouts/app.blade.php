<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#0c1202">
    <meta name="description" content="Eclipse Game — русскоязычное издание об играх, индустрии и людях, которые их создают.">
    <title>@yield('title', 'Eclipse Game — игры имеют значение')</title>
    <link rel="icon" href="{{ asset('images/favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('styles')
</head>
<body class="@yield('body-class')">
<div class="scroll-progress" data-scroll-progress aria-hidden="true"></div>
<a class="skip-link" href="#main-content">Перейти к содержанию</a>
<header class="site-header" data-header>
    <div class="header-inner shell">
        <a class="brand" href="{{ route('home') }}" aria-label="Eclipse Game — на главную">
            <span class="brand-mark" aria-hidden="true"><span></span></span>
            <span class="brand-word">ECLIPSE<span>GAME</span></span>
        </a>
        <nav class="desktop-nav" aria-label="Основная навигация">
            <a href="{{ route('categories.show', 'news') }}">Новости</a>
            <a href="{{ route('categories.show', 'reviews') }}">Обзоры</a>
            <a href="{{ route('categories.show', 'guides') }}">Гайды</a>
            <a href="{{ route('categories.show', 'industry') }}">Индустрия</a>
        </nav>
        <form class="header-search" action="{{ route('search') }}" method="GET" role="search">
            <label class="sr-only" for="header-query">Поиск по материалам</label>
            <input id="header-query" name="q" type="search" value="{{ request('q') }}" placeholder="Найти материал" minlength="2">
            <button type="submit" class="icon-button" aria-label="Найти"><x-icon name="search" size="18" /></button>
        </form>
        <div class="header-actions">
            @auth
                <a class="account-link" href="{{ route('cabinet') }}"><x-icon name="user" size="18" /><span>{{ Str::limit(Auth::user()->name, 14) }}</span></a>
            @else
                <a class="login-link" href="{{ route('login') }}">Войти</a>
            @endauth
            <button class="menu-toggle icon-button" type="button" aria-label="Открыть меню" aria-expanded="false" aria-controls="mobile-menu" data-menu-toggle><x-icon name="menu" /></button>
        </div>
    </div>
    <div class="mobile-menu" id="mobile-menu" hidden data-mobile-menu>
        <nav class="shell" aria-label="Мобильная навигация">
            <a href="{{ route('home') }}">Главная</a>
            <a href="{{ route('categories.show', 'news') }}">Новости</a>
            <a href="{{ route('categories.show', 'reviews') }}">Обзоры</a>
            <a href="{{ route('categories.show', 'guides') }}">Гайды</a>
            <a href="{{ route('categories.show', 'industry') }}">Индустрия</a>
            @auth
                <a href="{{ route('cabinet') }}">Личный кабинет</a>
                @if(Auth::user()->canManageArticles())<a href="{{ route('manage.dashboard') }}">Панель редакции</a>@endif
            @else
                <a href="{{ route('login') }}">Войти</a>
                <a href="{{ route('register') }}">Создать аккаунт</a>
            @endauth
            <form action="{{ route('search') }}" method="GET" class="mobile-search">
                <label class="sr-only" for="mobile-query">Поиск по материалам</label>
                <input id="mobile-query" name="q" type="search" placeholder="Найти материал" value="{{ request('q') }}">
                <button class="button button--accent" type="submit">Найти</button>
            </form>
        </nav>
    </div>
</header>

<div class="flash-stack shell" aria-live="polite">
    @if(session('success'))
        <div class="flash flash--success"><x-icon name="check" /><span>{{ session('success') }}</span><button type="button" class="icon-button" data-dismiss aria-label="Закрыть уведомление"><x-icon name="close" size="18" /></button></div>
    @endif
    @if(session('error'))
        <div class="flash flash--error"><x-icon name="alert" /><span>{{ session('error') }}</span><button type="button" class="icon-button" data-dismiss aria-label="Закрыть уведомление"><x-icon name="close" size="18" /></button></div>
    @endif
</div>

<main id="main-content">@yield('content')</main>

<footer class="site-footer">
    <div class="shell footer-top">
        <div><span class="section-kicker">ECLIPSE GAME / 2026</span><p class="footer-manifesto">Не просто проходим.<br>Разбираемся, как устроены игры.</p></div>
        <div class="footer-links"><span class="footer-label">Читать</span><a href="{{ route('categories.show', 'news') }}">Новости</a><a href="{{ route('categories.show', 'reviews') }}">Обзоры</a><a href="{{ route('categories.show', 'guides') }}">Гайды</a><a href="{{ route('categories.show', 'industry') }}">Индустрия</a></div>
        <div class="footer-links"><span class="footer-label">Участвовать</span>@auth<a href="{{ route('cabinet') }}">Предложить тему</a><a href="{{ route('cabinet') }}">Личный кабинет</a>@else<a href="{{ route('register') }}">Создать аккаунт</a><a href="{{ route('login') }}">Войти</a>@endauth<a href="{{ route('search') }}">Поиск по архиву</a></div>
    </div>
    <div class="shell footer-word" aria-hidden="true">ECLIPSE</div>
    <div class="shell footer-bottom"><span>Учебный проект игрового интернет-издания</span><span>Тексты на русском · Сделано с интересом к играм</span></div>
</footer>
<script src="{{ asset('js/app.js') }}" defer></script>
@stack('scripts')
</body>
</html>
