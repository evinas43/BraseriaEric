@extends('layouts.app')

@section('title', 'Nou plat')

@section('content')
<h1>Nou plat</h1>

<form class="card" method="POST" action="{{ route('admin.dishes.store') }}" enctype="multipart/form-data">
    @include('admin.dishes._form')

    <button class="btn" type="submit">Crea</button>
    <a class="btn btn-secondary" href="{{ route('admin.dishes.index') }}">Cancel·la</a>
</form>
@endsection