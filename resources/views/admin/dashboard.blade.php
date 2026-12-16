@extends('layouts.app')

@section('title', 'Administració')

@section('content')
<h1>Administració</h1>

<div class="card">
    <p>Clients registrats: <strong>{{ $clientsCount }}</strong></p>
    <p>Categories: <strong>{{ $categoriesCount }}</strong></p>
    <p>Plats: <strong>{{ $dishesCount }}</strong></p>
</div>

<p>
    <a class="btn" href="{{ route('admin.categories.index') }}">Gestiona les categories</a>
    <a class="btn" href="{{ route('admin.dishes.index') }}">Gestiona els plats</a>
    <a class="btn" href="{{ route('admin.clients.index') }}">Gestiona els clients</a>
    <a class="btn" href="{{ route('admin.tables.index') }}">Gestiona les taules</a>
    <a class="btn" href="{{ route('admin.shifts.index') }}">Gestiona els torns</a>



</p>

@endsection