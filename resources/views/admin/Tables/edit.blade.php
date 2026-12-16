@extends('layouts.app')

@section('title', 'Edita la taula')

@section('content')
<h1>Edita la taula {{ $table->name }}</h1>

<form class="card" method="POST" action="{{ route('admin.tables.update', $table) }}">
    @method('PUT')
    @include('admin.tables._form')

    <button class="btn" type="submit">Desa</button>
    <a class="btn btn-secondary" href="{{ route('admin.tables.index') }}">Cancel·la</a>
</form>

{{-- LLIÇÓ 21: reserves afectades --}}
@endsection