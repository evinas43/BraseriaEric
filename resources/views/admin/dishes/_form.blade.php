@csrf

<label for="category_id">Categoria</label>
<select id="category_id" name="category_id" required>
    <option value="">— Tria una categoria —</option>
    @foreach ($categories as $category)
    <option value="{{ $category->id }}" @selected(old('category_id', $dish->category_id) == $category->id)>
        {{ $category->name }}
    </option>
    @endforeach
</select>
@error('category_id') <div class="error">{{ $message }}</div> @enderror

<label for="name">Nom</label>
<input id="name" name="name" value="{{ old('name', $dish->name) }}" maxlength="150" required>
@error('name') <div class="error">{{ $message }}</div> @enderror

<label for="description">Descripció</label>
<textarea id="description" name="description" rows="3" maxlength="1000" required>{{ old('description', $dish->description) }}</textarea>
@error('description') <div class="error">{{ $message }}</div> @enderror

<label for="price">Preu (€)</label>
<input id="price" type="number" name="price" step="0.01" min="0" max="9999.99"
    value="{{ old('price', $dish->price) }}" required>
@error('price') <div class="error">{{ $message }}</div> @enderror

<label for="allergens">Al·lèrgens i informació alimentària (opcional)</label>
<textarea id="allergens" name="allergens" rows="2" maxlength="500">{{ old('allergens', $dish->allergens) }}</textarea>
@error('allergens') <div class="error">{{ $message }}</div> @enderror

<label for="photo">Foto (opcional, màxim 2 MB)</label>
@if ($dish->photo)
<p><img src="{{ asset('storage/' . $dish->photo) }}" alt="{{ $dish->name }}" width="120"></p>
<p class="muted">Si en tries una de nova, substituirà l'actual.</p>
@endif
<input id="photo" type="file" name="photo" accept="image/*">
@error('photo') <div class="error">{{ $message }}</div> @enderror
