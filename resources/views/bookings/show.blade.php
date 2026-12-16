@extends('layouts.app')

@section('title', 'Reserva ' . $reservation->locator)

@section('content')
<h1>Reserva {{ $reservation->locator }}</h1>

<div class="card">
    <p>Estat: <strong>{{ $reservation->statusLabel() }}</strong></p>
    <p>Dia: {{ $reservation->starts_at->format('d/m/Y') }} · de {{ $reservation->starts_at->format('H:i') }} a {{ $reservation->ends_at->format('H:i') }}</p>
    <p>Comensals: {{ $reservation->guests }} · Taula: {{ $reservation->table_name }}</p>
    <p>A nom de: {{ $reservation->name }} {{ $reservation->surname }} ({{ $reservation->email }} · {{ $reservation->phone }})</p>
</div>

<p class="muted">Guarda't el localitzador <strong>{{ $reservation->locator }}</strong>. Si necessites canviar o anul·lar la reserva, truca'ns al {{ config('restaurant.phone') }}.</p>
@endsection