<?php

namespace Database\Factories;

use App\Enums\BusinessStatusEnum;
use App\Models\Business;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Business>
 */
class BusinessFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $name = fake()->company(),
            'slug' => Str::slug($name),
            'email' => fake()->companyEmail(),
            'phone' => fake()->phoneNumber(),
            'address' => fake()->address(),
            'currency' => fake()->randomElement(['PHP', 'USD']),
            'logo' => null,
            'status' => BusinessStatusEnum::default(),
        ];
    }
}
