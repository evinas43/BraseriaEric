@extends('layouts.app')

@section('title', 'Edita el client')

@section('content')
<h1>Edita {{ $client->fullName() }}</h1>

<form class="card" method="POST" action="{{ route('admin.clients.update', $client) }}">
    @csrf
    @method('PUT')

    <label for="name">Nom</label>
    <input id="name" name="name" value="{{ old('name', $client->name) }}" required>
    @error('name') <div class="error">{{ $message }}</div> @enderror

    <label for="surname">Cognoms</label>
    <input id="surname" name="surname" value="{{ old('surname', $client->surname) }}" required>
    @error('surname') <div class="error">{{ $message }}</div> @enderror

    <label for="email">Correu electrònic</label>
    <input id="email" type="email" name="email" value="{{ old('email', $client->email) }}" required>
    @error('email') <div class="error">{{ $message }}</div> @enderror

    <label for="phone">Telèfon</label>
    <input id="phone" name="phone" value="{{ old('phone', $client->phone) }}" required>
    @error('phone') <div class="error">{{ $message }}</div> @enderror

    <button class="btn" type="submit">Desa</button>
    <a class="btn btn-secondary" href="{{ route('admin.clients.index') }}">Cancel·la</a>
</form>
@endsection