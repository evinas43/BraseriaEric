@csrf

<label for="name">Nom</label>
<input id="name" name="name" value="{{ old('name', $category->name) }}" required>
@error('name') <div class="error">{{ $message }}</div> @enderror

<label for="position">Ordre a la carta</label>
<input id="position" type="number" name="position" min="0"
    value="{{ old('position', $category->position ?? 0) }}" required>
@error('position') <div class="error">{{ $message }}</div> @enderror