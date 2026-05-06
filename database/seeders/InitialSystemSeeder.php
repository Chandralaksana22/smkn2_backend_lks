<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Instalment;
use App\Models\AvailableMonth;
use App\Models\Regional;
use App\Models\Validator as ValidatorModel;
use Illuminate\Database\Seeder;

class InitialSystemSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Regional
        $reg1 = Regional::create(['province' => 'DKI Jakarta', 'district' => 'Central Jakarta']);
        Regional::create(['province' => 'Jawa Barat', 'district' => 'Bandung']);

        // 2. Society (Untuk Login)
        \App\Models\Society::create([
            'id_card_number' => '12345678',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'name' => 'Doni Rianto',
            'born_date' => '1974-10-22',
            'gender' => 'male',
            'address' => 'Ki. Raya Setiabudhi No. 790',
            'regional_id' => $reg1->id,
        ]);

        // 2. Validator
        ValidatorModel::create(['role' => 'validator', 'name' => 'Eva Mandasari']);

        // 3. Brand & Mobil
        $toyota = Brand::create(['brand' => 'Toyota']);
        $honda = Brand::create(['brand' => 'Honda']);

        // Mobil 1
        $car1 = Instalment::create([
            'brand_id' => $toyota->id,
            'car' => 'Toyota FT 86',
            'description' => 'Toyota FT 86 car is the best',
            'price' => 900000000,
        ]);

        AvailableMonth::create(['instalment_id' => $car1->id, 'month' => 12, 'description' => '12 Months', 'nominal' => 75000000]);
        AvailableMonth::create(['instalment_id' => $car1->id, 'month' => 24, 'description' => '24 Months', 'nominal' => 37500000]);

        // Mobil 2
        $car2 = Instalment::create([
            'brand_id' => $honda->id,
            'car' => 'Honda Civic Type R',
            'description' => 'Unleash the speed',
            'price' => 1200000000,
        ]);

        AvailableMonth::create(['instalment_id' => $car2->id, 'month' => 12, 'description' => '12 Months', 'nominal' => 100000000]);
        AvailableMonth::create(['instalment_id' => $car2->id, 'month' => 36, 'description' => '36 Months', 'nominal' => 33000000]);

        echo "Seeding completed successfully using InitialSystemSeeder!\n";
    }
}
