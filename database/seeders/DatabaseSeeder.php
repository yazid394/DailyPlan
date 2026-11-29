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
        $user = User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'email_verified_at' => now(),
                // Hashed automatically by the User model's `hashed` cast.
                'password' => 'password',
            ],
        );

        $user->preference()->firstOrCreate();
        $user->stat()->firstOrCreate();

        $this->call(RecurringScheduleSeeder::class);
    }
}
