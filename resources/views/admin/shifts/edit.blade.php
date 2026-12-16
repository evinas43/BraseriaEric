@extends('layouts.app')

@section('title', 'Edita el torn')

@section('content')
<h1>Edita el torn {{ $shift->label() }}</h1>

<form class="card" method="POST" action="{{ route('admin.shifts.update', $shift) }}">
    @method('PUT')
    @include('admin.shifts._form')

    <button class="btn" type="submit">Desa</button>
    <a class="btn btn-secondary" href="{{ route('admin.shifts.index') }}">Cancel·la</a>
</form>

{{-- LLIÇÓ 21: reserves afectades --}}
@endsection
