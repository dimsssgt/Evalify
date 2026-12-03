<?php

namespace Database\Seeders;

use App\Models\Assignment;
use App\Models\Department;
use App\Models\Employee;
use App\Models\Evaluation;
use App\Models\Project;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    public function run(): void
    {
        $departments = collect([
            'Teknologi Informasi',
            'Keuangan',
            'Sumber Daya Manusia',
            'Pemasaran',
            'Operasional',
        ])->map(fn ($name) => Department::create([
            'name' => $name,
            'address' => fake('id_ID')->address(),
        ]));

        $employees = collect(range(1, 20))->map(fn () => Employee::create([
            'name' => fake('id_ID')->name(),
            'email' => fake()->unique()->safeEmail(),
            'position' => fake()->randomElement(['Staff', 'Senior Staff', 'Supervisor', 'Manager', 'Analis']),
            'address' => fake('id_ID')->address(),
            'department_id' => $departments->random()->id,
        ]));

        $projects = collect(range(1, 6))->map(function () use ($employees) {
            $status = fake()->randomElement(['planned', 'in-progress', 'completed']);
            $start = now()->subMonths(fake()->numberBetween(1, 8))->startOfDay();
            $end = (clone $start)->addMonths(fake()->numberBetween(2, 6));

            return Project::create([
                'name' => fake()->catchPhrase(),
                'description' => fake()->sentence(12),
                'start_date' => $start,
                'end_date' => $end,
                'manager_id' => $employees->random()->id,
                'status' => $status,
                'progress' => match ($status) {
                    'planned' => 0,
                    'completed' => 100,
                    default => fake()->numberBetween(10, 90),
                },
            ]);
        });

        $assignments = collect();

        foreach ($employees as $employee) {
            foreach ($projects->random(fake()->numberBetween(1, 2)) as $project) {
                $assignments->push(Assignment::create([
                    'employee_id' => $employee->id,
                    'project_id' => $project->id,
                    'role' => fake()->randomElement(['Developer', 'Tester', 'Analis', 'Desainer', 'Koordinator']),
                    'start_date' => $project->start_date,
                    'end_date' => $project->end_date,
                    'status' => $project->status === 'completed' ? 'completed' : 'active',
                ]));
            }
        }

        foreach ($assignments as $assignment) {
            if (! fake()->boolean(70)) {
                continue;
            }

            Evaluation::create([
                'assignment_id' => $assignment->id,
                'evaluator_id' => $employees->where('id', '!=', $assignment->employee_id)->random()->id,
                'quality_score' => fake()->numberBetween(55, 100),
                'timeliness_score' => fake()->numberBetween(55, 100),
                'activity_score' => fake()->numberBetween(55, 100),
                'contribution_score' => fake()->numberBetween(55, 100),
                'notes' => fake()->sentence(),
                'evaluation_date' => now()->subDays(fake()->numberBetween(1, 30)),
                'status' => fake()->randomElement(['draft', 'submitted']),
            ]);
        }
    }
}