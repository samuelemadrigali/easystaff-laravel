<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;

class CompanyDestinationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $mediterranean = Destination::find(1);
        $mediterranean->companies()->attach([1]);

        $caribbean = Destination::find(2);
        $caribbean->companies()->attach([1, 2, 3]);

        $norwegian = Destination::find(3);
        $norwegian->companies()->attach([1, 4]);
    }
}
