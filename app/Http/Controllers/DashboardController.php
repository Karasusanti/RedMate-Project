<?php

namespace App\Http\Controllers;

use App\Models\Assessment;
use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\DutySchedule;
use App\Models\Material;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\ReadingProgress;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function coach(): View
    {
        $totalMurid = User::where('role', 'murid')->where('is_active', true)->count();
        $totalMateri = Material::roots()->count();
        $totalSesiAbsensi = AttendanceSession::count();
        $sesiQuizAktif = Quiz::with('material:id,material_code,title')
            ->where('session_status', 'ongoing')
            ->where('is_active', true)
            ->get(['id', 'material_id', 'title', 'token_code', 'session_status']);

        $recentAbsensi = AttendanceSession::withCount('attendances')
            ->latest('date')
            ->take(5)
            ->get(['id', 'activity_type', 'session_name', 'date']);

        $recentPenilaian = Assessment::with([
            'user:id,username,grade_class',
            'competency:id,competency_name,standard_score',
        ])
            ->latest('date')
            ->take(5)
            ->get(['id', 'user_id', 'competency_id', 'score', 'grade_predicate', 'date']);

        $upcomingDuties = DutySchedule::with('user:id,username,grade_class')
            ->whereDate('duty_date', '>=', today())
            ->orderBy('duty_date')
            ->orderBy('start_time')
            ->take(6)
            ->get(['id', 'user_id', 'duty_type', 'duty_date', 'start_time', 'post_assignment', 'status']);

        return view('pelatih.dashboard', compact(
            'totalMurid',
            'totalMateri',
            'totalSesiAbsensi',
            'sesiQuizAktif',
            'recentAbsensi',
            'recentPenilaian',
            'upcomingDuties'
        ));
    }

    public function student(Request $request): View
    {
        $user = $request->user();
        $materis = Material::roots()
            ->with('children:id,parent_id,title,sort_order')
            ->orderBy('sort_order')
            ->get(['id', 'material_code', 'title', 'sort_order']);

        $totalSubMateri = Material::subMaterials()->count();
        $selesaiSubMateri = ReadingProgress::where('user_id', $user->id)
            ->where('status', 'completed')
            ->count();

        $absensiCounts = [
            'present' => Attendance::where('user_id', $user->id)->where('status', 'present')->count(),
            'excused' => Attendance::where('user_id', $user->id)->where('status', 'excused')->count(),
            'sick' => Attendance::where('user_id', $user->id)->where('status', 'sick')->count(),
            'absent' => Attendance::where('user_id', $user->id)->where('status', 'absent')->count(),
        ];

        $penilaianList = Assessment::with('competency:id,material_id,competency_name,standard_score', 'competency.material:id,material_code,title')
            ->where('user_id', $user->id)
            ->latest('date')
            ->get(['id', 'user_id', 'competency_id', 'score', 'grade_predicate', 'feedback', 'date']);

        $avgScore = $penilaianList->count() > 0 ? round($penilaianList->avg('score'), 1) : 0;

        $recentAttempts = QuizAttempt::with('quiz:id,title,token_code')
            ->where('user_id', $user->id)
            ->latest('started_at')
            ->take(4)
            ->get(['id', 'quiz_id', 'user_id', 'status', 'total_score', 'started_at']);

        $upcomingDuties = DutySchedule::where('user_id', $user->id)
            ->whereDate('duty_date', '>=', today())
            ->orderBy('duty_date')
            ->orderBy('start_time')
            ->take(4)
            ->get();

        return view('murid.dashboard', compact(
            'user',
            'materis',
            'totalSubMateri',
            'selesaiSubMateri',
            'absensiCounts',
            'penilaianList',
            'avgScore',
            'recentAttempts',
            'upcomingDuties'
        ));
    }
}
