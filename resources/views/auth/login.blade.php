@extends('layouts.app')

@section('title', 'Inicia sessió')

@section('content')
<h1>Inicia sessió</h1>

<form class="card" method="POST" action="{{ route('login') }}">
    @csrf

    <label for="email">Correu electrònic</label>
    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
    @error('email') <div class="error">{{ $message }}</div> @enderror

    <label for="password">Contrasenya</label>
    <input id="password" type="password" name="password" required>

    <label><input type="checkbox" name="remember"> Recorda'm</label>

    <button class="btn" type="submit">Entra</button>
</form>

<p>No tens compte? <a href="{{ route('register') }}">Registra't</a></p>
@endsection     