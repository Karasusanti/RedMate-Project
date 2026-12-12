<?php

namespace App\Http\Controllers;

use App\Exports\AssessmentsExport;
use App\Exports\AttendancesExport;
use App\Exports\QuizAttemptsExport;
use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\Quiz;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ReportExportController extends Controller
{
    public function exportAttendancesExcel(): BinaryFileResponse
    {
        return Excel::download(new AttendancesExport, 'redmate-attendances-report.xlsx');
    }

    public function exportAttendancesPdf(): Response
    {
        $attendances = Attendance::with([
            'session:id,activity_type,activity_points,session_name,date,location',
            'user:id,username,grade_class',
        ])
            ->whereHas('session')
            ->orderByDesc('id')
            ->get();

        return Pdf::loadView('exports.attendances-pdf', compact('attendances'))
            ->setPaper('a4', 'landscape')
            ->download('redmate-attendances-report.pdf');
    }

    public function exportAssessmentsExcel(Request $request): BinaryFileResponse
    {
        $userId = $request->filled('user_id') ? $request->integer('user_id') : null;
        $competencyId = $request->filled('competency_id') ? $request->integer('competency_id') : null;

        return Excel::download(
            new AssessmentsExport($userId, $competencyId),
            'redmate-assessments-report.xlsx'
        );
    }

    public function exportAssessmentsPdf(Request $request): Response
    {
        $userId = $request->filled('user_id') ? $request->integer('user_id') : null;
        $competencyId = $request->filled('competency_id') ? $request->integer('competency_id') : null;

        $assessments = Assessment::with([
            'user:id,username,grade_class',
            'competency:id,material_id,competency_name,standard_score',
            'competency.material:id,material_code,title',
        ])
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->when($competencyId, fn ($q) => $q->where('competency_id', $competencyId))
            ->latest('date')
            ->get();

        return Pdf::loadView('exports.assessments-pdf', compact('assessments'))
            ->setPaper('a4', 'landscape')
            ->download('redmate-assessments-report.pdf');
    }

    public function exportQuizExcel(Quiz $quiz): BinaryFileResponse
    {
        return Excel::download(
            new QuizAttemptsExport($quiz),
            "redmate-quiz-{$quiz->token_code}.xlsx"
        );
    }

    public function exportQuizPdf(Quiz $quiz): Response
    {
        $attempts = $quiz->attempts()
            ->with('user:id,username,grade_class')
            ->orderByDesc('total_score')
            ->orderBy('started_at')
            ->get();

        return Pdf::loadView('exports.quiz-attempts-pdf', compact('quiz', 'attempts'))
            ->setPaper('a4', 'portrait')
            ->download("redmate-quiz-{$quiz->token_code}.pdf");
    }
}
