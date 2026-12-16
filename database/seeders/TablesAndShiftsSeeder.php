<?php

namespace Database\Seeders;

use App\Models\DiningTable;
use App\Models\Shift;
use Illuminate\Database\Seeder;

class TablesAndShiftsSeeder extends Seeder
{
    public function run(): void
    {
        $tables = [
            ['name' => 'T01', 'min_capacity' => 1, 'max_capacity' => 2, 'location' => 'Sala', 'enabled' => true],
            ['name' => 'T02', 'min_capacity' => 2, 'max_capacity' => 4, 'location' => 'Sala', 'enabled' => true],
            ['name' => 'T03', 'min_capacity' => 2, 'max_capacity' => 4, 'location' => 'Sala', 'enabled' => false],
            ['name' => 'T04', 'min_capacity' => 4, 'max_capacity' => 6, 'location' => 'Sala', 'enabled' => true],
            ['name' => 'T05', 'min_capacity' => 2, 'max_capacity' => 2, 'location' => 'Terrassa', 'enabled' => true],
            ['name' => 'T06', 'min_capacity' => 6, 'max_capacity' => 10, 'location' => 'Reservat', 'enabled' => true],
        ];

        foreach ($tables as $table) {
            DiningTable::create($table);
        }

        Shift::create(['name' => 'Dinar', 'start_time' => '13:00', 'duration_minutes' => 90]);
        Shift::create(['name' => 'Sopar 1', 'start_time' => '20:30', 'duration_minutes' => 90]);
        Shift::create(['name' => 'Sopar 2', 'start_time' => '22:00', 'duration_minutes' => 150]);
    }
}
