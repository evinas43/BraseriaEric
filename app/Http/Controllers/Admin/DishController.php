<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Dish;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DishController extends Controller
{
    public function index()
    {
        $dishes = Dish::with('category')->orderBy('name')->get();

        return view('admin.dishes.index', compact('dishes'));
    }

    public function create()
    {
        return view('admin.dishes.create', [
            'dish' => new Dish(),
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validateDish($request);

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('dishes', 'public');
        } else {
            unset($data['photo']);
        }

        Dish::create($data);

        return redirect()->route('admin.dishes.index')
            ->with('success', 'Plat creat.');
    }

    public function edit(Dish $dish)
    {
        return view('admin.dishes.edit', [
            'dish' => $dish,
            'categories' => Category::orderBy('position')->get(),
        ]);
    }

    public function update(Request $request, Dish $dish)
    {
        $data = $this->validateDish($request);

        if ($request->hasFile('photo')) {
            if ($dish->photo) {
                Storage::disk('public')->delete($dish->photo);
            }
            $data['photo'] = $request->file('photo')->store('dishes', 'public');
        } else {
            unset($data['photo']);
        }

        $dish->update($data);

        return redirect()->route('admin.dishes.index')
            ->with('success', 'Plat actualitzat.');
    }

    public function destroy(Dish $dish)
    {
        if ($dish->photo) {
            Storage::disk('public')->delete($dish->photo);
        }

        $dish->delete();

        return redirect()->route('admin.dishes.index')
            ->with('success', 'Plat eliminat.');
    }

    private function validateDish(Request $request): array
    {
        return $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:1000'],
            'price' => ['required', 'numeric', 'min:0', 'max:9999.99'],
            'allergens' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);
    }
}
