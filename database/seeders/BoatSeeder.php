<?php

namespace Database\Seeders;

use App\Models\Boat;
use Illuminate\Database\Seeder;

class BoatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $boats = [
            [
                'name' => 'Harmony of the Seas',
                'company_id' => 2,
                'capacity' => 6780,
            ],
            [
                'name' => 'MSC Meraviglia',
                'company_id' => 3,
                'capacity' => 5700,
            ],
            [
                'name' => 'Costa Smeralda',
                'company_id' => 1,
                'capacity' => 6600,
            ],
        ];

        foreach ($boats as $data) {
            $boat = new Boat;
            $boat->name = $data['name'];
            $boat->company_id = $data['company_id'];
            $boat->capacity = $data['capacity'];
            $boat->save();
        }
    }
}
