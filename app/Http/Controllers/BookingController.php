<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Shift;
use App\Services\ReservationService;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function create(Request $request)
    {
        return view('bookings.create', [
            'shifts' => Shift::where('enabled', true)->orderBy('start_time')->get(),
            'user' => $request->user(),
        ]);
    }

    public function store(Request $request, ReservationService $service)
    {
        $rules = [
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'shift_id' => ['required', 'exists:shifts,id'],
            'guests' => ['required', 'integer', 'min:1'],
        ];

        if (! $request->user()) {
            $rules += [
                'name' => ['required', 'string', 'max:100'],
                'surname' => ['required', 'string', 'max:150'],
                'email' => ['required', 'email', 'max:255'],
                'phone' => ['required', 'regex:/^[0-9+ ]{9,20}$/'],
            ];
        }

        $data = $request->validate($rules);

        $user = $request->user();

        if ($user) {
            $data['user_id'] = $user->id;
            $data['name'] = $user->name;
            $data['surname'] = $user->surname;
            $data['email'] = $user->email;
            $data['phone'] = $user->phone;
        }

        $data['source'] = Reservation::SOURCE_WEB;

        $reservation = $service->book($data);

        return redirect()->route('bookings.show', $reservation)
            ->with('success', 'Reserva confirmada!');
    }

    public function show(Reservation $reservation)
    {
        return view('bookings.show', compact('reservation'));
    }

    public function mine(Request $request)
    {
        $reservations = $request->user()
            ->reservations()
            ->orderByDesc('starts_at')
            ->get();

        return view('bookings.mine', compact('reservations'));
    }
}
