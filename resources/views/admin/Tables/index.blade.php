@extends('layouts.app')

@section('title', 'Taules')

@section('content')
<h1>Taules</h1>

<a class="btn" href="{{ route('admin.tables.create') }}">Nova taula</a>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Capacitat</th>
            <th>Ubicació</th>
            <th>Estat</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($tables as $table)
        <tr>
            <td>{{ $table->name }}</td>
            <td>{{ $table->capacityLabel() }} persones</td>
            <td>{{ $table->location ?? '—' }}</td>
            <td>{{ $table->enabled ? 'Habilitada' : 'Deshabilitada' }}</td>
            <td>
                <a href="{{ route('admin.tables.edit', $table) }}">Edita</a>

                <form class="inline" method="POST"
                    action="{{ route('admin.tables.destroy', $table) }}"
                    onsubmit="return confirm('Segur que vols eliminar aquesta taula?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Elimina</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Encara no hi ha taules.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection