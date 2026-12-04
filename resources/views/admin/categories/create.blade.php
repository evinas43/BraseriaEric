@extends('layouts.app')

@section('title', 'Nova categoria')

@section('content')
<h1>Nova categoria</h1>

<form class="card" method="POST" action="{{ route('admin.categories.store') }}">
    @include('admin.categories._form')

    <button class="btn" type="submit">Crea</button>
    <a class="btn btn-secondary" href="{{ route('admin.categories.index') }}">Cancel·la</a>
</form>
@endsection