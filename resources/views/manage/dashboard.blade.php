@extends('layouts.manage')
@section('title', 'Панель редакции — Eclipse Game')
@section('manage-content')
<header class="manage-title"><div><span class="section-kicker">СЕЙЧАС В ECLIPSE</span><h2>Пульс редакции</h2><p>Материалы, реакции читателей и темы, которые ждут решения.</p></div><a class="button button--accent" href="{{ route('manage.articles.create') }}"><x-icon name="plus" />Новый материал</a></header>
<div class="manage-stats"><div><span>Все материалы</span><strong>{{ $articlesCount }}</strong><small>{{ $publishedCount }} опубликовано</small></div><div><span>Заявки на проверке</span><strong>{{ $pendingCount }}</strong><small>требуют внимания</small></div><div><span>Читатели и редакция</span><strong>{{ $usersCount }}</strong><small>учётных записей</small></div><div><span>Отзывы</span><strong>{{ $reviewsCount }}</strong><small>мнений оставлено</small></div></div>
<div class="manage-columns">
<section class="manage-block"><header><h3>Последние материалы</h3><a href="{{ route('manage.articles.index') }}">Все материалы</a></header><div class="compact-list">@foreach($latestArticles as $article)<a href="{{ route('manage.articles.edit', $article) }}"><span class="compact-list__image"><img src="{{ asset($article->cover_path) }}" alt="" width="100" height="64"></span><span><strong>{{ $article->title }}</strong><small>{{ $article->category->name }} · {{ $article->author->name }}</small></span><x-icon name="edit" size="17" /></a>@endforeach</div></section>
<section class="manage-block"><header><h3>Популярные заявки</h3>@if(Auth::user()->isAdmin())<a href="{{ route('manage.proposals.index') }}">К модерации</a>@endif</header><div class="compact-proposals">@foreach($popularProposals as $proposal)<div><span class="vote-count">{{ $proposal->votes_count }}</span><span><strong>{{ $proposal->title }}</strong><small>{{ $proposal->user->name }} · {{ $proposal->statusLabel() }}</small></span></div>@endforeach</div></section>
</div>
@endsection
