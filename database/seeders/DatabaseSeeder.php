<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Hasma',
            'email' => 'hasma@foodtastic.com',
            'password' => bcrypt('test'), // In legacy it was SHA1, but Laravel uses bcrypt.
        ]);

        $this->call([
            ProductSeeder::class,
        ]);
    }
}
