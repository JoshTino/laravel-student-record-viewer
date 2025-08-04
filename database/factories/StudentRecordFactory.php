<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\StudentRecord>
 */
class StudentRecordFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {

        $gender = $this->faker->randomElement(['Male', 'Female']);
        $class = $this->faker->randomElement(["JSS 1", "JSS 2", "JSS 3", "SSS 1", "SSS 2", "SSS 3"]);

        return [
            //

            'name' => $this->faker->name(),
            'class' => $class,
            'gender' => $gender
        ];
    }
}
