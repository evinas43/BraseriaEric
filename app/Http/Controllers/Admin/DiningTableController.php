<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DiningTable;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class DiningTableController extends Controller
{
    public function index()
    {
        $tables = DiningTable::orderBy('name')->get();

        return view('admin.tables.index', compact('tables'));
    }

    public function create()
    {
        return view('admin.tables.create', [
            'table' => new DiningTable(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20', 'unique:dining_tables,name'],
            'min_capacity' => ['required', 'integer', 'min:1', 'max:50'],
            'max_capacity' => ['required', 'integer', 'gte:min_capacity', 'max:50'],
            'location' => ['nullable', 'string', 'max:50'],
        ]);

        $data['enabled'] = $request->boolean('enabled');

        DiningTable::create($data);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Taula creada.');
    }

    public function edit(DiningTable $table)
    {
        return view('admin.tables.edit', compact('table'));
    }

    public function update(Request $request, DiningTable $table)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:20', Rule::unique('dining_tables')->ignore($table->id)],
            'location' => ['nullable', 'string', 'max:50'],
        ]);

        $data['enabled'] = $request->boolean('enabled');

        $table->update($data);

        return redirect()->route('admin.tables.index')
            ->with('success', 'Taula actualitzada.');
    }

    public function destroy(DiningTable $table)
    {
        $table->delete();

        return redirect()->route('admin.tables.index')
            ->with('success', 'Taula eliminada.');
    }
}
