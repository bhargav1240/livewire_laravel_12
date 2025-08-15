<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Employee>
 */
class EmployeeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'email' => $this->faker->unique()->safeEmail(),
            'phone' => $this->faker->phoneNumber(),
            'salary' => $this->faker->randomFloat(2, 30000, 100000),
            'hire_date' => $this->faker->date(),
            'profile_picture' => $this->faker->imageUrl(640, 480, 'people'),
            'status' => $this->faker->randomElement(['active', 'inactive', 'on_leave']),
            'deleted_at' => null, // For soft deletion, set to null initially
        ];
    }
}
