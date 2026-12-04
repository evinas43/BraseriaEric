@extends('layouts.app')

@section('title', 'Registre')

@section('content')
<h1>Crea el teu compte</h1>

<form class="card" method="POST" action="{{ route('register') }}">
    @csrf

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

    <label for="password">Contrasenya</label>
    <input id="password" type="password" name="password" required>
    @error('password') <div class="error">{{ $message }}</div> @enderror

    <label for="password_confirmation">Repeteix la contrasenya</label>
    <input id="password_confirmation" type="password" name="password_confirmation" required>

    <button class="btn" type="submit">Registra't</button>
</form>
@endsection