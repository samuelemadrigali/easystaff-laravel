<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class DestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $destinations = [
            [
                'name' => 'Mediterranean Cruise',
                'description' => 'Experience the beauty of the Mediterranean with stops in Italy, Greece, and Spain.',
            ],
            [
                'name' => 'Caribbean Adventure',
                'description' => 'Explore the vibrant cultures and stunning beaches of the Caribbean islands.',
            ],
            [
                'name' => 'Norwegian Fjords',
                'description' => 'Discover the breathtaking fjords of Norway with scenic landscapes and charming villages.',
            ],
        ];

        foreach ($destinations as $destination) {
            $newDestination = new Destination;
            $newDestination->name = $destination['name'];
            $newDestination->description = $destination['description'];
            $newDestination->save();
        }
    }
}
