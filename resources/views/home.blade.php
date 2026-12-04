@extends('layouts.app')

@section('title', 'Inici')

@section('content')
<section class="card">
    <h1>{{ $restaurant['name'] }}</h1>
    <p><strong>{{ $restaurant['type'] }}</strong></p>
    <p>{{ $restaurant['description'] }}</p>
    <a class="btn" href="{{ route('menu') }}">Consulta la nostra carta</a>
</section>

<section class="card">
    <h2>On som i com contactar</h2>
    <p>{{ $restaurant['address'] }}</p>
    <p>Telèfon: {{ $restaurant['phone'] }} · Correu: {{ $restaurant['email'] }}</p>
    <p>{{ $restaurant['opening_hours'] }}</p>
    <a class="btn" href="{{ route('menu') }}">Consulta la nostra carta</a>
</section>
@endsection