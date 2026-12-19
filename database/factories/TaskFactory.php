<?php

namespace Database\Factories;

use App\Models\Task;
use App\Models\User;
use App\Models\Department;
use Illuminate\Database\Eloquent\Factories\Factory;

class TaskFactory extends Factory
{
    public function definition(): array
    {
        $status = fake()->randomElement([
            'pending',
            'in_progress',
            'completed',
            'cancelled',
        ]);

        return [
            'user_id' => User::factory(),
            'created_by' => User::factory(),
            'assigned_to' => User::factory(),
            'department_id' => Department::factory(),
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'status' => $status,
            'priority' => fake()->randomElement([
                'urgent',
                'high',
                'medium',
                'low',
            ]),
            'due_date' => fake()->dateTimeBetween('now', '+30 days'),
            'completed_at' => $status === 'completed' ? now() : null,
        ];
    }
}