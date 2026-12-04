@extends('layouts.app')

@section('title', 'Plats')

@section('content')
<h1>Plats</h1>

<a class="btn" href="{{ route('admin.dishes.create') }}">Nou plat</a>

<table>
    <thead>
        <tr>
            <th>Foto</th>
            <th>Nom</th>
            <th>Categoria</th>
            <th>Preu</th>
            <th>Al·lèrgens</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($dishes as $dish)
        <tr>
            <td>
                @if ($dish->photo)
                <img src="{{ asset('storage/' . $dish->photo) }}" alt="{{ $dish->name }}" width="60">
                @endif
            </td>
            <td>{{ $dish->name }}</td>
            <td>{{ $dish->category->name }}</td>
            <td>{{ $dish->formattedPrice() }}</td>
            <td>{{ $dish->allergens ?? '—' }}</td>
            <td>
                <a href="{{ route('admin.dishes.edit', $dish) }}">Edita</a>

                <form class="inline" method="POST"
                    action="{{ route('admin.dishes.destroy', $dish) }}"
                    onsubmit="return confirm('Segur que vols eliminar aquest plat?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Elimina</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">Encara no hi ha plats.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection