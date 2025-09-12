<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Household>
 */
class HouseholdFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'household_no' => $this->faker->unique()->randomNumber(6, true), // 6-digit integer
            'address' => $this->faker->address(),
            'head_id' => null, // we’ll assign later
            'total_members' => 0,    // will update after residents are created
        ];
    }
}
