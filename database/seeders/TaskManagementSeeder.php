<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Department;
use App\Models\User;
use App\Models\Task;
use App\Models\TaskComment;
use App\Models\TaskActivity;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TaskManagementSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Create two companies
        $companies = [];

        foreach (['Tech Solutions', 'Digital Systems'] as $name) {
            $companies[] = Company::firstOrCreate([
                'name' => $name,
            ], [
                'address' => fake()->address(),
                'phone' => fake()->phoneNumber(),
                'email' => fake()->companyEmail(),
            ]);
        }

        // 2. Create four departments
        $departmentNames = [
            ['IT', 'Human Resources'],
            ['Finance', 'Marketing'],
        ];

        $departments = [];

        foreach ($companies as $index => $company) {
            foreach ($departmentNames[$index] as $name) {
                $departments[] = Department::firstOrCreate([
                    'company_id' => $company->id,
                    'name' => $name,
                ], [
                    'description' => $name . ' Department',
                ]);
            }
        }

        // 3. Keep existing users unchanged
        // Create two managers
        $managers = [];

        foreach ($departments as $index => $department) {
            if ($index >= 2) {
                break;
            }

            $managers[] = User::firstOrCreate([
                'email' => 'manager' . ($index + 1) . '@example.com',
            ], [
                'name' => 'Manager ' . ($index + 1),
                'password' => Hash::make('password123'),
                'role' => 'manager',
                'department_id' => $department->id,
                'is_active' => true,
            ]);
        }

        // 4. Create ten employees
        $employees = [];

        for ($i = 1; $i <= 10; $i++) {
            $department = $departments[($i - 1) % 4];

            $employees[] = User::firstOrCreate([
                'email' => 'employee' . $i . '@example.com',
            ], [
                'name' => 'Employee ' . $i,
                'password' => Hash::make('password123'),
                'role' => 'employee',
                'department_id' => $department->id,
                'phone' => fake()->phoneNumber(),
                'is_active' => true,
            ]);
        }

        // 5. Create tasks until total reaches 30
        $existingTasks = Task::withTrashed()->count();
        $tasksToCreate = max(0, 30 - $existingTasks);

        $statuses = [
            'pending',
            'in_progress',
            'completed',
            'cancelled',
        ];

        $priorities = [
            'urgent',
            'high',
            'medium',
            'low',
        ];

        for ($i = 1; $i <= $tasksToCreate; $i++) {
            $departmentIndex = ($i - 1) % 4;
            $department = $departments[$departmentIndex];
            $manager = $managers[$departmentIndex % 2];
            $employee = $employees[($i - 1) % 10];

            $status = $statuses[($i - 1) % 4];

            $task = Task::create([
                'user_id' => $manager->id,
                'created_by' => $manager->id,
                'assigned_to' => $employee->id,
                'department_id' => $department->id,
                'title' => 'Seeded Task ' . str_pad($i, 2, '0', STR_PAD_LEFT),
                'description' => fake()->paragraph(),
                'status' => $status,
                'priority' => $priorities[($i - 1) % 4],
                'due_date' => now()->addDays(rand(1, 30)),
                'completed_at' => $status === 'completed' ? now() : null,
            ]);

            // 6. Create a comment
            TaskComment::firstOrCreate([
                'task_id' => $task->id,
                'user_id' => $employee->id,
                'body' => 'This is a sample task comment.',
            ]);

            // 7. Create activity record
            TaskActivity::firstOrCreate([
                'task_id' => $task->id,
                'user_id' => $manager->id,
                'action' => 'Task created',
            ], [
                'old_value' => null,
                'new_value' => $task->title,
            ]);
        }
    }
}