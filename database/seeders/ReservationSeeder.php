<?php

namespace Database\Seeders;

use App\Models\DiningTable;
use App\Models\Reservation;
use App\Models\Shift;
use App\Models\User;
use App\Services\ReservationService;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(ReservationService $service): void
    {
        // El primer dia obert a partir de demà
        $date = now()->addDay();
        while ($date->dayOfWeekIso === (int) config('restaurant.closed_day')) {
            $date->addDay();
        }
        $day = $date->format('Y-m-d');

        $client = User::where('email', 'client@braseriaeric.test')->first();
        $lunch = Shift::where('name', 'Dinar')->first();
        $dinner = Shift::where('name', 'Sopar 1')->first();

        $service->book([
            'date' => $day,
            'shift_id' => $dinner->id,
            'guests' => 2,
            'user_id' => $client->id,
            'name' => $client->name,
            'surname' => $client->surname,
            'email' => $client->email,
            'phone' => $client->phone,
        ]);

        $service->book([
            'date' => $day,
            'shift_id' => $lunch->id,
            'guests' => 4,
            'name' => 'Joan',
            'surname' => 'Serra Mas',
            'email' => 'joan@exemple.test',
            'phone' => '611111111',
        ]);

        $service->book([
            'date' => $day,
            'shift_id' => $dinner->id,
            'guests' => 5,
            'source' => Reservation::SOURCE_PLATFORM,
            'name' => 'Núria',
            'surname' => 'Font Pla',
            'email' => 'nuria@exemple.test',
            'phone' => '622222222',
        ]);

        // Una reserva passada, per provar el "no presentat" i l'històric (Sprint 3)
        $table = DiningTable::where('name', 'T02')->first();
        $start = now()->subDays(2)->setTime(20, 30);

        Reservation::create([
            'locator' => $service->generateLocator(),
            'user_id' => $client->id,
            'shift_id' => $dinner->id,
            'dining_table_id' => $table->id,
            'starts_at' => $start,
            'ends_at' => $start->copy()->addMinutes(90),
            'guests' => 3,
            'table_name' => $table->name,
            'table_min_capacity' => $table->min_capacity,
            'table_max_capacity' => $table->max_capacity,
            'shift_name' => $dinner->name,
            'name' => $client->name,
            'surname' => $client->surname,
            'email' => $client->email,
            'phone' => $client->phone,
            'status' => Reservation::STATUS_CONFIRMED,
            'source' => Reservation::SOURCE_WEB,
        ]);
    }
}
