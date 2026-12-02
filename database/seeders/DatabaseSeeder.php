<?php

namespace Database\Seeders;

use App\Models\Business;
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
        $user = User::query()
            ->where('email', 'admin@gmail.com')
            ->first();

        if ($user === null) {
            $business = Business::factory()->createOne();
            $user = User::factory()->create([
                'email' => 'admin@gmail.com',
                'business_id' => $business->getKey(),
            ]);
        }

        $user->assignBusinessOwnerRole();
    }
}
