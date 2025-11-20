<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\VaultEntry;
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
        User::factory()
        ->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password')
        ])->each(function ($user) {
            $user->vaultEntries()->saveMany(VaultEntry::factory()->count(5)->make());
        });
    }
}
