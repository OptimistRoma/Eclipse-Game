@extends('layouts.manage')
@section('title', 'Редактирование — '.$article->title)
@section('manage-content')
<header class="manage-title"><div><a class="back-link" href="{{ route('manage.articles.index') }}">← Все материалы</a><h2>Редактирование</h2><p>Создано {{ $article->created_at->translatedFormat('d.m.Y H:i') }} · автор {{ $article->author->name }}</p></div>@if(Auth::user()->isAdmin())<form action="{{ route('manage.articles.destroy', $article) }}" method="POST" data-confirm="Удалить материал без возможности восстановления?">@csrf @method('DELETE')<button class="button button--danger" type="submit"><x-icon name="trash" />Удалить</button></form>@endif</header>
<form action="{{ route('manage.articles.update', $article) }}" method="POST">@csrf @method('PUT') @include('manage.articles._form')</form>
@endsection
