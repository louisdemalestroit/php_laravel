<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Room;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        Room::create(['name' => 'Salle Turing']);
        Room::create(['name' => 'Salle Lovelace']);
        Room::create(['name' => 'Salle Hopper']);
    }
}