<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Shift;
use Illuminate\Http\Request;

class ShiftController extends Controller
{
    public function index()
    {
        $shifts = Shift::orderBy('start_time')->get();

        return view('admin.shifts.index', compact('shifts'));
    }

    public function create()
    {
        return view('admin.shifts.create', [
            'shift' => new Shift(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:50'],
            'start_time' => ['required', 'date_format:H:i'],
            'duration_minutes' => ['required', 'integer', 'min:15', 'max:720'],
        ]);

        $data['enabled'] = $request->boolean('enabled');

        $shift = new Shift($data);

        if ($shift->enabled) {
            $conflict = $this->findOverlap($shift);

            if ($conflict) {
                return back()->withInput()
                    ->withErrors(['start_time' => 'Se solapa amb el torn ' . $conflict->label() . '.']);
            }
        }

        $shift->save();

        return redirect()->route('admin.shifts.index')
            ->with('success', 'Torn creat.');
    }

    public function edit(Shift $shift)
    {
        return view('admin.shifts.edit', compact('shift'));
    }

    public function update(Request $request, Shift $shift)
    {
        $data = $request->validate([
            'name' => ['nullable', 'string', 'max:50'],
        ]);

        $data['enabled'] = $request->boolean('enabled');

        $shift->fill($data);

        if ($shift->enabled) {
            $conflict = $this->findOverlap($shift);

            if ($conflict) {
                return back()->withInput()
                    ->withErrors(['enabled' => 'No es pot habilitar: se solapa amb el torn ' . $conflict->label() . '.']);
            }
        }

        $shift->save();

        return redirect()->route('admin.shifts.index')
            ->with('success', 'Torn actualitzat.');
    }

    public function destroy(Shift $shift)
    {
        $shift->delete();

        return redirect()->route('admin.shifts.index')
            ->with('success', 'Torn eliminat.');
    }

    private function findOverlap(Shift $shift): ?Shift
    {
        return Shift::where('enabled', true)
            ->where('id', '!=', $shift->id ?? 0)
            ->get()
            ->first(fn(Shift $other) => $shift->overlapsWith($other));
    }
}
