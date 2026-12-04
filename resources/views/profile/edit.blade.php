@extends('layouts.app')

@section('title', 'El meu perfil')

@section('content')
<h1>El meu perfil</h1>

<form class="card" method="POST" action="{{ route('profile.update') }}">
    @csrf
    @method('PUT')

    <label for="name">Nom</label>
    <input id="name" name="name" value="{{ old('name', $user->name) }}" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror

    <label for="surname">Cognoms</label>
    <input id="surname" name="surname" value="{{ old('surname', $user->surname) }}" required>
    @error('surname') <div class="error">{{ $message }}</div> @enderror

    <label for="email">Correu electrònic</label>
    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required>
    @error('email') <div class="error">{{ $message }}</div> @enderror

    <label for="phone">Telèfon</label>
    <input id="phone" name="phone" value="{{ old('phone', $user->phone) }}" required>
    @error('phone') <div class="error">{{ $message }}</div> @enderror

    <h2>Canviar la contrasenya</h2>
    <p class="muted">Deixa-ho en blanc si no la vols canviar.</p>

    <label for="password">Contrasenya nova</label>
    <input id="password" type="password" name="password">
    @error('password') <div class="error">{{ $message }}</div> @enderror

    <label for="password_confirmation">Repeteix la contrasenya nova</label>
    <input id="password_confirmation" type="password" name="password_confirmation">

    <button class="btn" type="submit">Desa els canvis</button>
</form>
@endsection