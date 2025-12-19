<?php

namespace Database\Seeders;

use App\Models\Currency;
use App\Models\Transaction;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Currency::create([
            'name' => 'US Dollar',
            'symbol' => '$',
        ]);

        Currency::create([
            'name' => 'Philippine Peso',
            'symbol' => '₱',
        ]);
        Currency::create([
            'name' => 'Euro',
            'symbol' => '€',
        ]);
        Currency::create([
            'name' => 'Japanese Yen',
            'symbol' => '¥',
        ]);
        Currency::create([
            'name' => 'British Pound',
            'symbol' => '£',
        ]);

        $user = User::factory()->create([
            'name' => 'John Doe',
            'email' => 'johndoe@gmail.com',
            'password' => bcrypt('johndoe123'),
        ]);

        User::factory(10)->create();

        Transaction::factory(25)->for($user)->create();
    }
}
