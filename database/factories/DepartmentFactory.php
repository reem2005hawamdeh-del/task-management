<?php

namespace Database\Factories;

use App\Models\Department;
use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

class DepartmentFactory extends Factory
{
    public function definition(): array
    {
        return [
            'company_id' => Company::factory(),
            'name' => fake()->randomElement([
                'IT',
                'Human Resources',
                'Finance',
                'Marketing',
            ]),
            'description' => fake()->sentence(),
        ];
    }
}