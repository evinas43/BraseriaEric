@extends('layouts.app')

@section('title', 'Torns')

@section('content')
<h1>Torns</h1>

<a class="btn" href="{{ route('admin.shifts.create') }}">Nou torn</a>

<table>
    <thead>
        <tr>
            <th>Nom</th>
            <th>Inici</th>
            <th>Durada</th>
            <th>Final</th>
            <th>Estat</th>
            <th>Accions</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($shifts as $shift)
        <tr>
            <td>{{ $shift->name ?? '—' }}</td>
            <td>{{ substr($shift->start_time, 0, 5) }}</td>
            <td>{{ $shift->duration_minutes }} min</td>
            <td>{{ $shift->endLabel() }}</td>
            <td>{{ $shift->enabled ? 'Habilitat' : 'Deshabilitat' }}</td>
            <td>
                <a href="{{ route('admin.shifts.edit', $shift) }}">Edita</a>

                <form class="inline" method="POST"
                    action="{{ route('admin.shifts.destroy', $shift) }}"
                    onsubmit="return confirm('Segur que vols eliminar aquest torn?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger" type="submit">Elimina</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">Encara no hi ha torns.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection