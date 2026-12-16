<?php

namespace App\Services;

use App\Models\DiningTable;
use App\Models\Reservation;
use App\Models\Shift;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ReservationService
{
    /**
     * Inici i final reals d'una reserva: la data triada + l'hora i la durada del torn.
     */
    public function interval(string $date, Shift $shift): array
    {
        $start = Carbon::parse($date . ' ' . $shift->start_time);
        $end = $start->copy()->addMinutes($shift->duration_minutes);

        return [$start, $end];
    }

    /**
     * Regles de data i torn. Si alguna falla, llança una ValidationException.
     */
    public function checkBookable(Shift $shift, Carbon $start): void
    {
        if (! $shift->enabled) {
            throw ValidationException::withMessages(['shift_id' => 'Aquest torn no admet reserves.']);
        }

        if ($start->dayOfWeekIso === (int) config('restaurant.closed_day')) {
            throw ValidationException::withMessages(['date' => 'Aquest dia el restaurant està tancat.']);
        }

        if ($start->lessThanOrEqualTo(now())) {
            throw ValidationException::withMessages(['date' => 'Aquest torn ja ha començat o ja ha passat.']);
        }
    }

    /**
     * Una taula és lliure si no té cap reserva confirmada que se solapi amb l'interval.
     */
    public function isTableFree(DiningTable $table, Carbon $start, Carbon $end, ?int $ignoreReservationId = null): bool
    {
        return ! Reservation::where('dining_table_id', $table->id)
            ->where('status', Reservation::STATUS_CONFIRMED)
            ->where('starts_at', '<', $end)
            ->where('ends_at', '>', $start)
            ->when($ignoreReservationId, fn ($query) => $query->where('id', '!=', $ignoreReservationId))
            ->exists();
    }

    /**
     * La taula habilitada i lliure amb la capacitat màxima més petita on hi cap el grup.
     */
    public function findBestTable(int $guests, Carbon $start, Carbon $end): ?DiningTable
    {
        $candidates = DiningTable::where('enabled', true)
            ->where('min_capacity', '<=', $guests)
            ->where('max_capacity', '>=', $guests)
            ->orderBy('max_capacity')
            ->orderBy('name')
            ->lockForUpdate()
            ->get();

        foreach ($candidates as $table) {
            if ($this->isTableFree($table, $start, $end)) {
                return $table;
            }
        }

        return null;
    }

    /**
     * Crea una reserva confirmada o llança una ValidationException.
     * $data: date, shift_id, guests, name, surname, email, phone i, opcionals, user_id i source.
     */
    public function book(array $data): Reservation
    {
        $shift = Shift::findOrFail($data['shift_id']);
        [$start, $end] = $this->interval($data['date'], $shift);

        $this->checkBookable($shift, $start);

        return DB::transaction(function () use ($data, $shift, $start, $end) {
            $table = $this->findBestTable((int) $data['guests'], $start, $end);

            if (! $table) {
                throw ValidationException::withMessages([
                    'guests' => 'No queda cap taula disponible per a aquest torn i aquest nombre de comensals.',
                ]);
            }

            return Reservation::create([
                'locator' => $this->generateLocator(),
                'user_id' => $data['user_id'] ?? null,
                'shift_id' => $shift->id,
                'dining_table_id' => $table->id,
                'starts_at' => $start,
                'ends_at' => $end,
                'guests' => $data['guests'],
                'table_name' => $table->name,
                'table_min_capacity' => $table->min_capacity,
                'table_max_capacity' => $table->max_capacity,
                'shift_name' => $shift->name,
                'name' => $data['name'],
                'surname' => $data['surname'],
                'email' => $data['email'],
                'phone' => $data['phone'],
                'status' => Reservation::STATUS_CONFIRMED,
                'source' => $data['source'] ?? Reservation::SOURCE_WEB,
            ]);
        });
    }

    public function generateLocator(): string
    {
        do {
            $locator = Str::upper(Str::random(8));
        } while (Reservation::where('locator', $locator)->exists());

        return $locator;
    }
}
