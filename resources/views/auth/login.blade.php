@extends('layouts.app')
@section('title', 'Вход — Eclipse Game')
@section('content')
<section class="auth-page shell">
    <div class="auth-editorial"><span class="section-kicker">СВОИ ПРАВИЛА / СВОЯ ПОВЕСТКА</span><h1>Вернитесь<br>в разговор.</h1><p>Оценивайте материалы, предлагайте темы и помогайте редакции замечать действительно интересное.</p><div class="auth-orbit" aria-hidden="true"><span></span></div></div>
    <div class="auth-form-wrap">
        <form class="auth-form" action="{{ route('login') }}" method="POST">
            @csrf
            <span class="section-kicker">ЛИЧНЫЙ КАБИНЕТ</span><h2>С возвращением</h2><p>Нет аккаунта? <a href="{{ route('register') }}">Зарегистрируйтесь</a>.</p>
            <label class="field"><span>Email</span><input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="you@example.com">@error('email')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="field"><span>Пароль</span><input type="password" name="password" required autocomplete="current-password" placeholder="Ваш пароль">@error('password')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="checkbox"><input type="checkbox" name="remember" value="1"><span>Запомнить меня на этом устройстве</span></label>
            <button class="button button--accent button--full" type="submit">Войти<x-icon name="arrow" /></button>
            <div class="demo-credentials"><strong>Для знакомства с проектом</strong><span>Читатель: reader@eclipse.test / Reader12345</span><span>Редактор: editor@eclipse.test / Editor12345</span></div>
        </form>
    </div>
</section>
@endsection
