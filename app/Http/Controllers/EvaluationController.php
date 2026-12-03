<?php

namespace App\Http\Controllers;

use App\Models\Evaluation;
use App\Models\Assignment;
use App\Models\Employee;
use Illuminate\Http\Request;

class EvaluationController extends Controller
{
    public function index(Request $request)
    {
        $query = Evaluation::with(['assignment.employee', 'assignment.project', 'evaluator']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->whereHas('assignment.employee', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            })->orWhereHas('assignment.project', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%");
            });
        }

        $evaluations = $query->orderBy('created_at', 'desc')->paginate(10);

        return view('evaluations.index', compact('evaluations'));
    }

    public function create()
    {
        $assignments = Assignment::with(['employee', 'project'])
            ->where('status', 'active')
            ->get();
        $evaluators = Employee::all();
        return view('evaluations.create', compact('assignments', 'evaluators'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'evaluator_id' => 'required|exists:employees,id',
            'quality_score' => 'required|integer|min:0|max:100',
            'timeliness_score' => 'required|integer|min:0|max:100',
            'activity_score' => 'required|integer|min:0|max:100',
            'contribution_score' => 'required|integer|min:0|max:100',
            'notes' => 'nullable|string',
            'evaluation_date' => 'required|date',
            'status' => 'required|in:draft,submitted',
        ]);

        Evaluation::create($validated);

        return redirect()->route('evaluations.index')
            ->with('success', 'Penilaian berhasil ditambahkan');
    }

    public function show(Evaluation $evaluation)
    {
        $evaluation->load(['assignment.employee.department', 'assignment.project', 'evaluator']);
        return view('evaluations.show', compact('evaluation'));
    }

    public function edit(Evaluation $evaluation)
    {
        $assignments = Assignment::with(['employee', 'project'])
            ->where('status', 'active')
            ->get();
        $evaluators = Employee::all();
        return view('evaluations.edit', compact('evaluation', 'assignments', 'evaluators'));
    }

    public function update(Request $request, Evaluation $evaluation)
    {
        $validated = $request->validate([
            'assignment_id' => 'required|exists:assignments,id',
            'evaluator_id' => 'required|exists:employees,id',
            'quality_score' => 'required|integer|min:0|max:100',
            'timeliness_score' => 'required|integer|min:0|max:100',
            'activity_score' => 'required|integer|min:0|max:100',
            'contribution_score' => 'required|integer|min:0|max:100',
            'notes' => 'nullable|string',
            'evaluation_date' => 'required|date',
            'status' => 'required|in:draft,submitted',
        ]);

        $evaluation->update($validated);

        return redirect()->route('evaluations.index')
            ->with('success', 'Penilaian berhasil diupdate');
    }

    public function destroy(Evaluation $evaluation)
    {
        $evaluation->delete();

        return redirect()->route('evaluations.index')
            ->with('success', 'Penilaian berhasil dihapus');
    }
}
