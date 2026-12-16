<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Anna',
            'surname' => 'Admin Prova',
            'email' => 'admin@braseriaeric.test',
            'phone' => '600000001',
            'password' => 'Admin1234',
            'role' => User::ROLE_ADMIN,
        ]);

        $clients = [
            ['Marc', 'Client Prova', 'client@braseriaeric.test', '600000002'],
            ['Laia', 'Puig Soler', 'laia@braseriaeric.test', '600000003'],
            ['Pau', 'Vidal Roca', 'pau@braseriaeric.test', '600000004'],
        ];

        foreach ($clients as $client) {
            User::create([
                'name' => $client[0],
                'surname' => $client[1],
                'email' => $client[2],
                'phone' => $client[3],
                'password' => 'Client1234',
                'role' => User::ROLE_CLIENT,
            ]);
        }

        $this->call(MenuSeeder::class);

        $this->call(TablesAndShiftsSeeder::class);

        $this->call(ReservationSeeder::class);
    }
}
