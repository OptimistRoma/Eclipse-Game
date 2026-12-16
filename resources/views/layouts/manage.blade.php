@extends('layouts.app')
@section('body-class', 'manage-page')
@section('content')
<div class="manage-shell shell">
    <aside class="manage-sidebar">
        <div><span class="section-kicker">РЕДАКЦИЯ</span><h1>Рабочий стол</h1><p>{{ Auth::user()->roleLabel() }} · {{ Auth::user()->name }}</p></div>
        <nav aria-label="Навигация по панели редакции"><a @class(['active'=>request()->routeIs('manage.dashboard')]) href="{{ route('manage.dashboard') }}"><x-icon name="grid" />Обзор</a><a @class(['active'=>request()->routeIs('manage.articles.*')]) href="{{ route('manage.articles.index') }}"><x-icon name="file" />Материалы</a>@if(Auth::user()->isAdmin())<a @class(['active'=>request()->routeIs('manage.proposals.*')]) href="{{ route('manage.proposals.index') }}"><x-icon name="message" />Модерация</a><a @class(['active'=>request()->routeIs('manage.categories.*')]) href="{{ route('manage.categories.index') }}"><x-icon name="grid" />Категории</a><a @class(['active'=>request()->routeIs('manage.users.*')]) href="{{ route('manage.users.index') }}"><x-icon name="users" />Пользователи</a>@endif</nav>
        <a class="manage-back" href="{{ route('home') }}"><x-icon name="arrow-up-right" />Вернуться на сайт</a>
    </aside>
    <div class="manage-content">@yield('manage-content')</div>
</div>
@endsection
