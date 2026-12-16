@extends('layouts.app')

@section('title', 'Reserva')

@section('content')
<h1>Fes una reserva</h1>

<form class="card" method="POST" action="{{ route('bookings.store') }}">
    @csrf

    <label for="date">Dia</label>
    <input id="date" type="date" name="date" min="{{ now()->format('Y-m-d') }}" value="{{ old('date') }}" required>
    @error('date') <div class="error">{{ $message }}</div> @enderror

    <label for="shift_id">Torn</label>
    <select id="shift_id" name="shift_id" required>
        <option value="">— Tria un torn —</option>
        @foreach ($shifts as $shift)
        <option value="{{ $shift->id }}" @selected(old('shift_id')==$shift->id)>
            {{ $shift->label() }} ({{ $shift->duration_minutes }} min)
        </option>
        @endforeach
    </select>
    @error('shift_id') <div class="error">{{ $message }}</div> @enderror

    <label for="guests">Comensals</label>
    <input id="guests" type="number" name="guests" min="1" value="{{ old('guests', 2) }}" required>
    @error('guests') <div class="error">{{ $message }}</div> @enderror

    @if ($user)
    <p class="muted">Reservaràs com a {{ $user->fullName() }} ({{ $user->email }} · {{ $user->phone }}).</p>
    @else
    <h2>Les teves dades</h2>

    <label for="name">Nom</label>
    <input id="name" name="name" value="{{ old('name') }}" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror

    <label for="surname">Cognoms</label>
    <input id="surname" name="surname" value="{{ old('surname') }}" required>
    @error('surname') <div class="error">{{ $message }}</div> @enderror

    <label for="email">Correu electrònic</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required>
    @error('email') <div class="error">{{ $message }}</div> @enderror

    <label for="phone">Telèfon</label>
    <input id="phone" name="phone" value="{{ old('phone') }}" required>
    @error('phone') <div class="error">{{ $message }}</div> @enderror
    @endif

    <p class="muted">{{ config('restaurant.opening_hours') }}</p>

    <button class="btn" type="submit">Confirma la reserva</button>
</form>
@endsection