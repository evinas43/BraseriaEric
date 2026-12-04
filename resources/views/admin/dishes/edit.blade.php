@extends('layouts.app')

@section('title', 'Edita el plat')

@section('content')
<h1>Edita «{{ $dish->name }}»</h1>

<form class="card" method="POST" action="{{ route('admin.dishes.update', $dish) }}" enctype="multipart/form-data">
    @method('PUT')
    @include('admin.dishes._form')

    <button class="btn" type="submit">Desa</button>
    <a class="btn btn-secondary" href="{{ route('admin.dishes.index') }}">Cancel·la</a>
</form>
@endsection