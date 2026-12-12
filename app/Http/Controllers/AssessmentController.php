<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Competency;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Assessment::with([
            'user:id,username,grade_class',
            'competency:id,material_id,competency_name,standard_score',
            'competency.material:id,material_code,title',
            'assessor:id,username',
        ])
            ->latest('date');

        if ($request->filled('user_id')) {
            $query->where('user_id', $request->integer('user_id'));
        }
        if ($request->filled('competency_id')) {
            $query->where('competency_id', $request->integer('competency_id'));
        }

        $assessments = $query->get();
        $trashedAssessments = Assessment::onlyTrashed()->with(['user:id,username', 'competency:id,competency_name'])->latest('deleted_at')->get();
        $students = User::where('role', 'murid')->where('is_active', true)->orderBy('username')->get(['id', 'username', 'grade_class']);
        $competencies = Competency::with('material:id,material_code,title')->orderBy('material_id')->get();

        return view('pelatih.penilaian.index', [
            'penilaianList' => $assessments,
            'trashedList' => $trashedAssessments,
            'murids' => $students,
            'kompetensiList' => $competencies,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:ms_users,id'],
            'competency_id' => ['required', 'exists:ms_competencies,id'],
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string'],
            'date' => ['required', 'date'],
        ]);

        $score = (int) $validated['score'];
        Assessment::create([
            'user_id' => $validated['user_id'],
            'competency_id' => $validated['competency_id'],
            'score' => $score,
            'grade_predicate' => Assessment::calculatePredicate($score),
            'feedback' => $validated['feedback'] ?? null,
            'assessed_by' => $request->user()->id,
            'date' => $validated['date'],
        ]);

        return redirect()->route('coach.assessments.index')->with('success', 'Penilaian kompetensi berhasil disimpan.');
    }

    public function edit(Assessment $assessment): View
    {
        $assessment->load(['user:id,username', 'competency:id,competency_name']);
        $students = User::where('role', 'murid')->where('is_active', true)->orderBy('username')->get(['id', 'username', 'grade_class']);
        $competencies = Competency::with('material:id,material_code,title')->orderBy('material_id')->get();

        return view('pelatih.penilaian.edit', [
            'penilaian' => $assessment,
            'murids' => $students,
            'kompetensiList' => $competencies,
        ]);
    }

    public function update(Request $request, Assessment $assessment): RedirectResponse
    {
        $validated = $request->validate([
            'user_id' => ['required', 'exists:ms_users,id'],
            'competency_id' => ['required', 'exists:ms_competencies,id'],
            'score' => ['required', 'integer', 'min:0', 'max:100'],
            'feedback' => ['nullable', 'string'],
            'date' => ['required', 'date'],
        ]);

        $score = (int) $validated['score'];
        $assessment->update([
            'user_id' => $validated['user_id'],
            'competency_id' => $validated['competency_id'],
            'score' => $score,
            'grade_predicate' => Assessment::calculatePredicate($score),
            'feedback' => $validated['feedback'] ?? null,
            'date' => $validated['date'],
        ]);

        return redirect()->route('coach.assessments.index')->with('success', 'Data penilaian berhasil diperbarui.');
    }

    public function destroy(Assessment $assessment): RedirectResponse
    {
        $assessment->delete();

        return redirect()->route('coach.assessments.index')->with('success', 'Data penilaian dihapus sementara dan dapat dipulihkan.');
    }

    public function restore(int $id): RedirectResponse
    {
        $assessment = Assessment::onlyTrashed()->findOrFail($id);
        $assessment->restore();

        return redirect()->route('coach.assessments.index')->with('success', 'Data penilaian berhasil dipulihkan.');
    }

    public function studentIndex(Request $request): View
    {
        $assessments = Assessment::with([
            'competency:id,material_id,competency_name,standard_score',
            'competency.material:id,material_code,title',
            'assessor:id,username',
        ])
            ->where('user_id', $request->user()->id)
            ->latest('date')
            ->get();

        $avgScore = $assessments->count() > 0 ? round($assessments->avg('score'), 1) : 0;

        return view('murid.penilaian', [
            'penilaianList' => $assessments,
            'avgScore' => $avgScore,
        ]);
    }
}
