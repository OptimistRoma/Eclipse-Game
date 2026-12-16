@extends('layouts.manage')
@section('title', 'Новая категория — Eclipse Game')
@section('manage-content')<header class="manage-title"><div><a class="back-link" href="{{ route('manage.categories.index') }}">← Все категории</a><h2>Новая категория</h2></div></header><form action="{{ route('manage.categories.store') }}" method="POST">@csrf @include('manage.categories._form')</form>@endsection
