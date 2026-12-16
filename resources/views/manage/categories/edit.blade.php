@extends('layouts.manage')
@section('title', 'Редактирование категории — Eclipse Game')
@section('manage-content')<header class="manage-title"><div><a class="back-link" href="{{ route('manage.categories.index') }}">← Все категории</a><h2>{{ $category->name }}</h2></div></header><form action="{{ route('manage.categories.update', $category) }}" method="POST">@csrf @method('PUT') @include('manage.categories._form')</form>@endsection
