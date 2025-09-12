<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Household;
class ResidentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'household_no'     => Household::inRandomOrder()->value('household_no'),
            'first_name'       => $this->faker->firstName,
            'last_name'        => $this->faker->lastName,
            'middle_name'      => $this->faker->lastName, // or initials
            'gender'           => $this->faker->randomElement(['Male', 'Female']),
            'birthdate'        => $this->faker->date('Y-m-d', '2010-01-01'),
            'civil_status'     => $this->faker->randomElement(['Single', 'Married', 'Widowed', 'Divorced']),
            'relation_to_head' => $this->faker->randomElement(['Head', 'Spouse', 'Child', 'Relative', 'Other']),
            'occupation'       => $this->faker->jobTitle,
            'education_level'  => $this->faker->randomElement(['Elementary', 'High School', 'College', 'Postgraduate']),
            'address'          => $this->faker->address,
            'email'            => $this->faker->unique()->safeEmail,
            'phone'            => $this->faker->phoneNumber,
            'is_voter'         => $this->faker->boolean,
            'is_pwd'           => $this->faker->boolean,
        ];
    }
}
