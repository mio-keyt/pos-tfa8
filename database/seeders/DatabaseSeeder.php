<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Fictional records for the classroom demonstration.
        Customer::firstOrCreate(['email' => 'ana@example.test'], [
            'name' => 'Ana Santos', 'phone' => '09170000001', 'address' => 'Quezon City',
        ]);
        Customer::firstOrCreate(['email' => 'marco@example.test'], [
            'name' => 'Marco Reyes', 'phone' => '09170000002', 'address' => 'Manila',
        ]);
    }
}
