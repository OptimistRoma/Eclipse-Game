@extends('layouts.app')
@section('title', 'Регистрация — Eclipse Game')
@section('content')
<section class="auth-page shell">
    <div class="auth-editorial"><span class="section-kicker">СТАТЬ ЧАСТЬЮ ECLIPSE</span><h1>У хороших игр<br>есть продолжение.</h1><p>Создайте аккаунт, чтобы голосовать за темы, оставлять отзывы и отправлять собственные идеи редакции.</p><div class="auth-orbit" aria-hidden="true"><span></span></div></div>
    <div class="auth-form-wrap">
        <form class="auth-form" action="{{ route('register') }}" method="POST">
            @csrf
            <span class="section-kicker">НОВЫЙ ЧИТАТЕЛЬ</span><h2>Создать аккаунт</h2><p>Уже с нами? <a href="{{ route('login') }}">Войдите</a>.</p>
            <label class="field"><span>Имя или никнейм</span><input type="text" name="name" value="{{ old('name') }}" required minlength="2" maxlength="60" autocomplete="name" autofocus placeholder="Например, EclipseReader">@error('name')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="field"><span>Email</span><input type="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="you@example.com">@error('email')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="field"><span>Пароль</span><input type="password" name="password" required minlength="8" autocomplete="new-password" placeholder="Минимум 8 символов, буквы и цифры">@error('password')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="field"><span>Повторите пароль</span><input type="password" name="password_confirmation" required minlength="8" autocomplete="new-password" placeholder="Ещё раз"></label>
            <button class="button button--accent button--full" type="submit">Создать аккаунт<x-icon name="arrow" /></button>
            <small class="form-note">Регистрируясь, вы соглашаетесь поддерживать уважительную дискуссию.</small>
        </form>
    </div>
</section>
@endsection
