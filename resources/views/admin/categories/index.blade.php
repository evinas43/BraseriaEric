@extends('layouts.app')

@section('title', 'Categories')

@section('content')
    <h1>Categories</h1>

    <a class="btn" href="{{ route('admin.categories.create') }}">Nova categoria</a>

    <table>
        <thead>
            <tr>
                <th>Ordre</th>
                <th>Nom</th>
                <th>Plats</th>
                <th>Accions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($categories as $category)
                <tr>
                    <td>{{ $category->position }}</td>
                    <td>{{ $category->name }}</td>
                    <td>{{ $category->dishes_count }}</td>
                    <td>
                        <a href="{{ route('admin.categories.edit', $category) }}">Edita</a>

                        <form class="inline" method="POST"
                              action="{{ route('admin.categories.destroy', $category) }}"
                              onsubmit="return confirm('Segur que vols eliminar aquesta categoria?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger" type="submit">Elimina</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Encara no hi ha categories.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
@endsection
