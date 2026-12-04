@extends('layouts.app')

@section('title', 'Clients')

@section('content')
<h1>Clients registrats</h1>

<table>
    <thead>
        <tr>
            <th>Cognoms, nom</th>
            <th>Correu</th>
            <th>Telèfon</th>
            <th>Alta</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($clients as $client)
        <tr>
            <td>{{ $client->surname }}, {{ $client->name }}</td>
            <td>{{ $client->email }}</td>
            <td>{{ $client->phone }}</td>
            <td>{{ $client->created_at->format('d/m/Y') }}</td>
            <td>
                <a href="{{ route('admin.clients.edit', $client) }}">Edita</a>

                <form class="inline" method="POST"
                    action="{{ route('admin.clients.destroy', $client) }}"
                    onsubmit="return confirm('Segur que vols eliminar aquest compte?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Elimina</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5">Encara no hi ha clients registrats.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection