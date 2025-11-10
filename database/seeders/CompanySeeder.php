<?php

namespace Database\Seeders;

use App\Models\Company;
use Illuminate\Database\Seeder;

class CompanySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $companies = [
            [
                'name' => 'Costa',
                'logo' => null,
                'code' => 'COS',
                'priority' => 1,
                'is_visible' => true,
            ],
            [
                'name' => 'Royal Caribbean',
                'logo' => null,
                'code' => 'RCC',
                'priority' => 2,
                'is_visible' => true,
            ],
            [
                'name' => 'MSC',
                'logo' => null,
                'code' => 'MSC',
                'priority' => 3,
                'is_visible' => true,
            ],
            [
                'name' => 'Norwegian',
                'logo' => null,
                'code' => 'NCL',
                'priority' => 4,
                'is_visible' => true,
            ],
        ];

        foreach ($companies as $data) {
            $company = new Company;
            $company->name = $data['name'];
            $company->logo = $data['logo'];
            $company->code = $data['code'];
            $company->priority = $data['priority'];
            $company->is_visible = $data['is_visible'];
            $company->save();
        }
    }
}
