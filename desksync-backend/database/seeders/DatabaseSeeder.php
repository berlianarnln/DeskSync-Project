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
            'name' => 'Manager DeskSync',
            'email' => 'manager@desksync.com',
            'password' => bcrypt('password'),
            'role' => 'manager',
        ]);

        User::factory()->create([
            'name' => 'Member One',
            'email' => 'member1@desksync.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        User::factory()->create([
            'name' => 'Member Two',
            'email' => 'member2@desksync.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);

        User::factory()->create([
            'name' => 'Member Three',
            'email' => 'member3@desksync.com',
            'password' => bcrypt('password'),
            'role' => 'member',
        ]);
    }
}
