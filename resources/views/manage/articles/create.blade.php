@extends('layouts.manage')
@section('title', 'Новый материал — Eclipse Game')
@section('manage-content')
<header class="manage-title"><div><a class="back-link" href="{{ route('manage.articles.index') }}">← Все материалы</a><h2>Новый материал</h2><p>Заполните основные поля. Сохраните черновик или сразу опубликуйте статью.</p></div></header>
<form action="{{ route('manage.articles.store') }}" method="POST">@csrf @include('manage.articles._form')</form>
@endsection
