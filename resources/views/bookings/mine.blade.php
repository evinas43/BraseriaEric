@extends('layouts.app')

@section('title', 'Les meves reserves')

@section('content')
<h1>Les meves reserves</h1>

<table>
    <thead>
        <tr>
            <th>Localitzador</th>
            <th>Dia i hora</th>
            <th>Comensals</th>
            <th>Estat</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($reservations as $reservation)
        <tr>
            <td><a href="{{ route('bookings.show', $reservation) }}">{{ $reservation->locator }}</a></td>
            <td>{{ $reservation->starts_at->format('d/m/Y H:i') }}</td>
            <td>{{ $reservation->guests }}</td>
            <td>{{ $reservation->statusLabel() }}</td>
        </tr>
        @empty
        <tr>
            <td colspan="4">Encara no has fet cap reserva.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection