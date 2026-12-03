<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Employee;
use App\Models\Project;
use Illuminate\Http\Request;

class AssignmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Assignment::with(['employee.department', 'project']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('employee', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('project', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhere('role', 'like', "%{$search}%");
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('status', $request->status);
        }

        $assignments = $query->paginate(15);

        return view('assignments.index', compact('assignments'));
    }

    public function create()
    {
        $employees = Employee::with('department')->get();
        $projects = Project::all();
        return view('assignments.create', compact('employees', 'projects'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'project_id' => 'required|exists:projects,id',
            'role' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,completed',
        ]);

        Assignment::create($validated);

        return redirect()->route('assignments.index')
            ->with('success', 'Penugasan berhasil ditambahkan');
    }

    public function show(Assignment $assignment)
    {
        $assignment->load(['employee.department', 'project', 'evaluations.evaluator']);
        return view('assignments.show', compact('assignment'));
    }

    public function edit(Assignment $assignment)
    {
        $employees = Employee::with('department')->get();
        $projects = Project::all();
        return view('assignments.edit', compact('assignment', 'employees', 'projects'));
    }

    public function update(Request $request, Assignment $assignment)
    {
        $validated = $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'project_id' => 'required|exists:projects,id',
            'role' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:active,completed',
        ]);

        $assignment->update($validated);

        return redirect()->route('assignments.index')
            ->with('success', 'Penugasan berhasil diupdate');
    }

    public function destroy(Assignment $assignment)
    {
        $assignment->delete();

        return redirect()->route('assignments.index')
            ->with('success', 'Penugasan berhasil dihapus');
    }
}
