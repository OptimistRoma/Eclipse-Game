@extends('layouts.app')
@section('title', 'Личный кабинет — Eclipse Game')
@section('content')
<section class="cabinet-head shell">
    <div><span class="section-kicker">ЛИЧНЫЙ КАБИНЕТ / {{ strtoupper($user->role) }}</span><h1>Привет, {{ $user->name }}.</h1><p>{{ $user->bio ?: 'Здесь живут ваши идеи, голоса и отзывы. Добавьте пару слов о себе в настройках профиля.' }}</p></div>
    <div class="cabinet-head__actions">@if($user->canManageArticles())<a class="button button--outline" href="{{ route('manage.dashboard') }}">Панель редакции<x-icon name="arrow-up-right" /></a>@endif<form action="{{ route('logout') }}" method="POST">@csrf<button class="button button--ghost" type="submit"><x-icon name="logout" />Выйти</button></form></div>
</section>
<section class="cabinet-stats shell" aria-label="Статистика профиля"><div><strong>{{ $myProposals->count() }}</strong><span>заявок отправлено</span></div><div><strong>{{ $myProposals->sum('votes_count') }}</strong><span>голосов получено</span></div><div><strong>{{ $reviewsCount }}</strong><span>отзывов написано</span></div><div><strong>{{ $user->roleLabel() }}</strong><span>уровень доступа</span></div></section>

<section class="cabinet-workspace shell">
    <div class="my-proposals">
        <div class="section-heading section-heading--compact"><div><span class="section-kicker">МОИ ИДЕИ</span><h2>Заявки в редакцию</h2></div></div>
        <div class="my-proposal-list">
        @forelse($myProposals as $proposal)
            <article class="my-proposal"><header><x-status-badge :status="$proposal->status" :label="$proposal->statusLabel()" /><span><x-icon name="star" size="15" />{{ $proposal->votes_count }}</span></header><h3>{{ $proposal->title }}</h3><p>{{ $proposal->summary }}</p><details><summary>Текст заявки<x-icon name="chevron" size="16" /></summary><p>{{ $proposal->body }}</p></details>@if($proposal->moderation_note)<div class="moderation-note"><strong>Комментарий редакции</strong><p>{{ $proposal->moderation_note }}</p></div>@endif<footer>{{ $proposal->created_at->translatedFormat('d M Y, H:i') }}</footer></article>
        @empty
            <div class="empty-state"><x-icon name="file" size="30" /><h3>Пока нет заявок</h3><p>Опишите первую идею в форме справа — она сразу появится здесь со статусом «На рассмотрении».</p></div>
        @endforelse
        </div>
    </div>
    <div class="proposal-form-wrap">
        <form class="form-panel proposal-form" action="{{ route('proposals.store') }}" method="POST">
            @csrf
            <span class="section-kicker">ПРЕДЛОЖИТЬ ТЕМУ</span><h2>Какой истории не хватает?</h2><p>Сформулируйте идею так, чтобы читатели поняли, зачем им голосовать.</p>
            <label class="field"><span>Тема материала</span><input type="text" name="title" value="{{ old('title') }}" required minlength="8" maxlength="140" placeholder="Например: как игры учат без обучения">@error('title')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="field"><span>Коротко об идее</span><textarea name="summary" rows="3" required minlength="20" maxlength="400" placeholder="О чём материал и почему это интересно">{{ old('summary') }}</textarea>@error('summary')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="field"><span>План или начало текста</span><textarea name="body" rows="7" required minlength="80" maxlength="10000" placeholder="Опишите структуру, примеры и собственный взгляд на тему">{{ old('body') }}</textarea>@error('body')<span class="field-error">{{ $message }}</span>@enderror</label>
            <button class="button button--accent button--full" type="submit">Отправить заявку<x-icon name="arrow" /></button><small class="form-note">После публикации заявки другие читатели смогут за неё голосовать.</small>
        </form>
    </div>
</section>

<section class="community-section shell" id="community">
    <div class="section-heading"><div><span class="section-kicker">ГОЛОС СООБЩЕСТВА</span><h2>Заявки читателей</h2></div><p>Поддержите интересную тему. Повторное нажатие отзывает голос; за собственные идеи голосовать нельзя.</p></div>
    <div class="community-table">
        @foreach($communityProposals as $proposal)
            <article class="community-row">
                <form class="vote-form" action="{{ route('proposals.vote', $proposal) }}" method="POST">@csrf<button type="submit" class="vote-button @if($proposal->voted_by_user) is-voted @endif" @disabled($proposal->user_id === $user->id || $proposal->status === 'rejected') aria-label="{{ $proposal->voted_by_user ? 'Отозвать голос' : 'Поддержать заявку' }}"><x-icon name="star" /><strong>{{ $proposal->votes_count }}</strong></button></form>
                <div class="community-row__copy"><div class="meta-line"><span>{{ $proposal->user->name }}</span><x-status-badge :status="$proposal->status" :label="$proposal->statusLabel()" /></div><h3>{{ $proposal->title }}</h3><p>{{ $proposal->summary }}</p><details><summary>Подробнее<x-icon name="chevron" size="15" /></summary><p>{{ $proposal->body }}</p></details></div>
            </article>
        @endforeach
    </div>
    <x-pagination :paginator="$communityProposals" />
</section>

<section class="profile-section shell">
    <details class="profile-details" @if($errors->hasAny(['name','email','bio','password'])) open @endif><summary><span><x-icon name="user" />Настройки профиля</span><x-icon name="chevron" /></summary>
        <form class="profile-form" action="{{ route('profile.update') }}" method="POST">@csrf @method('PATCH')
            <label class="field"><span>Имя</span><input name="name" value="{{ old('name', $user->name) }}" required minlength="2" maxlength="60">@error('name')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="field"><span>Email</span><input type="email" name="email" value="{{ old('email', $user->email) }}" required>@error('email')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="field field--wide"><span>О себе</span><textarea name="bio" rows="3" maxlength="600">{{ old('bio', $user->bio) }}</textarea>@error('bio')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="field"><span>Новый пароль <small>необязательно</small></span><input type="password" name="password" minlength="8" autocomplete="new-password">@error('password')<span class="field-error">{{ $message }}</span>@enderror</label>
            <label class="field"><span>Повтор пароля</span><input type="password" name="password_confirmation" minlength="8" autocomplete="new-password"></label>
            <div class="field--wide"><button class="button button--outline" type="submit">Сохранить профиль</button></div>
        </form>
    </details>
</section>
@endsection
