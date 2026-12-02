<?php

namespace Database\Seeders;

use App\Models\Business;
use App\Models\User;
use ErrorException;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $name = (string) $this->command->ask('Enter user name: ', 'John Doe');
        $email = (string) $this->command->ask('Enter user email: ', 'john@gmail.com');

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new ErrorException('Invalid email please try again');
        }

        $password = (string) $this->command->secret('Enter user password: ');

        $user = User::query()
            ->where('name', $name)
            ->where('email', $email)
            ->first();

        if ($user === null) {
            $business = Business::factory()->createOne();
            $user = User::factory()->create([
                'name' => $name,
                'email' => $email,
                'password' => Hash::make($password),
                'business_id' => $business->getKey(),
            ]);
        }

        $user->assignBusinessOwnerRole();

        $this->command->info('User created successfully');
    }
}
