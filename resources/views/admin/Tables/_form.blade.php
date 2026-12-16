@csrf

<label for="name">Nom</label>
<input id="name" name="name" value="{{ old('name', $table->name) }}" placeholder="T07" required>
@error('name') <div class="error">{{ $message }}</div> @enderror

@if (! $table->exists)
<label for="min_capacity">Capacitat mínima</label>
<input id="min_capacity" type="number" name="min_capacity" min="1" value="{{ old('min_capacity') }}" required>
@error('min_capacity') <div class="error">{{ $message }}</div> @enderror

<label for="max_capacity">Capacitat màxima</label>
<input id="max_capacity" type="number" name="max_capacity" min="1" value="{{ old('max_capacity') }}" required>
@error('max_capacity') <div class="error">{{ $message }}</div> @enderror
@else
<p class="muted">Capacitat: {{ $table->capacityLabel() }} persones. No es pot modificar: si cal una altra capacitat, crea una taula nova.</p>
@endif

<label for="location">Ubicació (opcional)</label>
<input id="location" name="location" value="{{ old('location', $table->location) }}" placeholder="Sala, terrassa...">
@error('location') <div class="error">{{ $message }}</div> @enderror

<label>
    <input type="checkbox" name="enabled" value="1" @checked(old('enabled', $table->exists ? $table->enabled : true))>
    Habilitada (es pot assignar automàticament a les reserves)
</label>