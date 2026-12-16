@csrf

<label for="name">Nom (opcional)</label>
<input id="name" name="name" value="{{ old('name', $shift->name) }}" placeholder="Dinar, Sopar 1...">
@error('name') <div class="error">{{ $message }}</div> @enderror

@if (! $shift->exists)
<label for="start_time">Hora d'inici</label>
<input id="start_time" type="time" name="start_time" value="{{ old('start_time') }}" required>
@error('start_time') <div class="error">{{ $message }}</div> @enderror

<label for="duration_minutes">Durada (minuts)</label>
<input id="duration_minutes" type="number" name="duration_minutes" min="15" max="720" value="{{ old('duration_minutes', 90) }}" required>
@error('duration_minutes') <div class="error">{{ $message }}</div> @enderror
@else
<p class="muted">
    Inici {{ substr($shift->start_time, 0, 5) }} · {{ $shift->duration_minutes }} min · final {{ $shift->endLabel() }}.
    No es pot modificar: per canviar l'horari, deshabilita aquest torn i crea'n un de nou.
</p>
@endif

<label>
    <input type="checkbox" name="enabled" value="1" @checked(old('enabled', $shift->exists ? $shift->enabled : true))>
    Habilitat (admet reserves noves)
</label>
@error('enabled') <div class="error">{{ $message }}</div> @enderror