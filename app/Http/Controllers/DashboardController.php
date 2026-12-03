<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Employee;
use App\Models\Project;
use App\Models\Assignment;
use App\Models\Evaluation;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'departments' => Department::count(),
            'employees' => Employee::count(),
            'active_projects' => Project::where('status', 'in-progress')->count(),
            'active_assignments' => Assignment::where('status', 'active')->count(),
        ];

        $recentProjects = Project::with('manager')
            ->orderBy('created_at', 'desc')
            ->take(4)
            ->get();

        $topPerformers = Employee::with('department')
            ->withCount('assignments')
            ->addSelect([
                'assignments_avg_assignments_evaluations_total_score' => Evaluation::query()
                    ->join('assignments', 'assignments.id', '=', 'evaluations.assignment_id')
                    ->whereColumn('assignments.employee_id', 'employees.id')
                    ->selectRaw('AVG(evaluations.total_score)')
                    ->limit(1),
            ])
            ->orderByDesc('assignments_avg_assignments_evaluations_total_score')
            ->take(4)
            ->get();

        return view('dashboard', compact('stats', 'recentProjects', 'topPerformers'));
    }
}
