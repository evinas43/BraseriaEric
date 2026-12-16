@extends('layouts.app')

@section('title', 'Nou torn')

@section('content')
<h1>Nou torn</h1>

<form class="card" method="POST" action="{{ route('admin.shifts.store') }}">
    @include('admin.shifts._form')

    <button class="btn" type="submit">Crea</button>
    <a class="btn btn-secondary" href="{{ route('admin.shifts.index') }}">Cancel·la</a>
</form>
@endsection
