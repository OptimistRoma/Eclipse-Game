@extends('layouts.manage')
@section('title', 'Модерация заявок — Eclipse Game')
@section('manage-content')
<header class="manage-title"><div><span class="section-kicker">СООБЩЕСТВО → РЕДАКЦИЯ</span><h2>Модерация заявок</h2><p>Оценивайте не только популярность, но и ясность замысла. Решение и комментарий сразу появятся у автора.</p></div></header>
<nav class="filter-tabs" aria-label="Фильтр заявок"><a @class(['active'=>$currentStatus === '']) href="{{ route('manage.proposals.index') }}">Все</a>@foreach($statuses as $key => $label)<a @class(['active'=>$currentStatus === $key]) href="{{ route('manage.proposals.index', ['status'=>$key]) }}">{{ $label }}</a>@endforeach</nav>
<div class="moderation-list">
@forelse($proposals as $proposal)
<article class="moderation-card"><header><div><div class="meta-line"><span>Заявка #{{ $proposal->id }}</span><span>{{ $proposal->user->name }}</span><span>{{ $proposal->created_at->translatedFormat('d.m.Y H:i') }}</span></div><h3>{{ $proposal->title }}</h3></div><div class="moderation-score"><strong>{{ $proposal->votes_count }}</strong><span>голосов</span></div></header><p class="moderation-summary">{{ $proposal->summary }}</p><details><summary>Полный текст заявки<x-icon name="chevron" size="16" /></summary><p>{{ $proposal->body }}</p></details>
<form class="moderation-form" action="{{ route('manage.proposals.update', $proposal) }}" method="POST">@csrf @method('PATCH')<label class="field"><span>Решение</span><select name="status" required>@foreach($statuses as $key => $label)<option value="{{ $key }}" @selected(old('status', $proposal->status) === $key)>{{ $label }}</option>@endforeach</select></label><label class="field moderation-note-field"><span>Комментарий автору <small>обязателен при отклонении</small></span><textarea name="moderation_note" rows="2" maxlength="1000" placeholder="Что учесть при подготовке материала">{{ old('moderation_note', $proposal->moderation_note) }}</textarea></label><button class="button button--outline" type="submit">Сохранить решение</button></form>
@if($proposal->reviewer)<footer>Последнее решение: {{ $proposal->reviewer->name }} · {{ $proposal->reviewed_at?->diffForHumans() }}</footer>@endif</article>
@empty<div class="empty-state"><x-icon name="check" size="30" /><h3>В этой вкладке пусто</h3><p>Выберите другой статус или вернитесь ко всем заявкам.</p></div>@endforelse
</div><x-pagination :paginator="$proposals" />
@endsection
