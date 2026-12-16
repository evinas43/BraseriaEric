@extends('layouts.app')

@section('title', 'Nova taula')

@section('content')
<h1>Nova taula</h1>

<form class="card" method="POST" action="{{ route('admin.tables.store') }}">
    @include('admin.tables._form')

    <button class="btn" type="submit">Crea</button>
    <a class="btn btn-secondary" href="{{ route('admin.tables.index') }}">Cancel·la</a>
</form>
@endsection