@extends('layouts.manage')
@section('title', 'Новый пользователь — Eclipse Game')
@section('manage-content')<header class="manage-title"><div><a class="back-link" href="{{ route('manage.users.index') }}">← Все пользователи</a><h2>Новый пользователь</h2><p>Доступные роли: читатель и редактор.</p></div></header><form action="{{ route('manage.users.store') }}" method="POST">@csrf @include('manage.users._form')</form>@endsection
