@extends('layouts.app')

@section('title', 'Edita la categoria')

@section('content')
<h1>Edita «{{ $category->name }}»</h1>

<form class="card" method="POST" action="{{ route('admin.categories.update', $category) }}">
    @method('PUT')
    @include('admin.categories._form')

    <button class="btn" type="submit">Desa</button>
    <a class="btn btn-secondary" href="{{ route('admin.categories.index') }}">Cancel·la</a>
</form>
@endsection