<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\AttendanceSession;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    public function index(): View
    {
        $sessions = AttendanceSession::query()
            ->withCount([
                'attendances as present_count' => fn ($q) => $q->where('status', 'present'),
                'attendances as excused_count' => fn ($q) => $q->where('status', 'excused'),
                'attendances as sick_count' => fn ($q) => $q->where('status', 'sick'),
                'attendances as absent_count' => fn ($q) => $q->where('status', 'absent'),
            ])
            ->latest('date')
            ->get();

        $trashedSessions = AttendanceSession::onlyTrashed()->latest('deleted_at')->get();
        $activityTypes = AttendanceSession::defaultActivityTypes();
        $statusOptions = Attendance::statusOptions();
        $students = User::where('role', 'murid')->where('is_active', true)->orderBy('username')->get(['id', 'username', 'grade_class']);

        return view('pelatih.absensi.index', [
            'sesiList' => $sessions,
            'trashedSesi' => $trashedSessions,
            'activityTypes' => $activityTypes,
            'statusOptions' => $statusOptions,
            'murids' => $students,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'activity_type' => ['required', 'string', 'max:100'],
            'activity_points' => ['required', 'integer', 'min:0', 'max:100'],
            'session_name' => ['required', 'string', 'max:150'],
            'date' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:150'],
            'statuses' => ['nullable', 'array'],
            'statuses.*' => ['required', 'in:present,excused,sick,absent'],
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'string', 'max:255'],
        ]);

        $session = DB::transaction(function () use ($validated, $request) {
            $session = AttendanceSession::create([
                'activity_type' => $validated['activity_type'],
                'activity_points' => $validated['activity_points'],
                'session_name' => $validated['session_name'],
                'date' => $validated['date'],
                'location' => $validated['location'] ?? null,
                'created_by' => $request->user()->id,
            ]);

            foreach ($validated['statuses'] ?? [] as $userId => $status) {
                if (User::where('id', $userId)->where('role', 'murid')->exists()) {
                    Attendance::create([
                        'session_id' => $session->id,
                        'user_id' => $userId,
                        'status' => $status,
                        'notes' => $validated['notes'][$userId] ?? null,
                        'recorded_at' => now(),
                    ]);
                }
            }

            return $session;
        });

        return redirect()->route('coach.attendances.edit', $session)->with('success', 'Sesi absensi berhasil disimpan.');
    }

    public function edit(AttendanceSession $session): View
    {
        $session->load('attendances');
        $activityTypes = AttendanceSession::defaultActivityTypes();
        $statusOptions = Attendance::statusOptions();
        $students = User::where('role', 'murid')->where('is_active', true)->orderBy('username')->get(['id', 'username', 'grade_class']);
        $attendanceMap = $session->attendances->keyBy('user_id');

        return view('pelatih.absensi.edit', [
            'sesi' => $session,
            'activityTypes' => $activityTypes,
            'statusOptions' => $statusOptions,
            'murids' => $students,
            'absensiMap' => $attendanceMap,
        ]);
    }

    public function update(Request $request, AttendanceSession $session): RedirectResponse
    {
        $validated = $request->validate([
            'activity_type' => ['required', 'string', 'max:100'],
            'activity_points' => ['required', 'integer', 'min:0', 'max:100'],
            'session_name' => ['required', 'string', 'max:150'],
            'date' => ['required', 'date'],
            'location' => ['nullable', 'string', 'max:150'],
            'statuses' => ['nullable', 'array'],
            'statuses.*' => ['required', 'in:present,excused,sick,absent'],
            'notes' => ['nullable', 'array'],
            'notes.*' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($session, $validated) {
            $session->update([
                'activity_type' => $validated['activity_type'],
                'activity_points' => $validated['activity_points'],
                'session_name' => $validated['session_name'],
                'date' => $validated['date'],
                'location' => $validated['location'] ?? null,
            ]);

            foreach ($validated['statuses'] ?? [] as $userId => $status) {
                if (User::where('id', $userId)->where('role', 'murid')->exists()) {
                    Attendance::updateOrCreate(
                        ['session_id' => $session->id, 'user_id' => $userId],
                        [
                            'status' => $status,
                            'notes' => $validated['notes'][$userId] ?? null,
                            'recorded_at' => now(),
                        ]
                    );
                }
            }
        });

        return redirect()->route('coach.attendances.index')->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function destroy(AttendanceSession $session): RedirectResponse
    {
        $session->delete();

        return redirect()->route('coach.attendances.index')->with('success', 'Sesi absensi dihapus sementara dan dapat dipulihkan.');
    }

    public function restore(int $id): RedirectResponse
    {
        $session = AttendanceSession::onlyTrashed()->findOrFail($id);
        $session->restore();

        return redirect()->route('coach.attendances.index')->with('success', 'Sesi absensi berhasil dipulihkan.');
    }

    public function studentIndex(Request $request): View
    {
        $user = $request->user();
        $records = Attendance::with('session:id,activity_type,activity_points,session_name,date')
            ->whereHas('session')
            ->where('user_id', $user->id)
            ->latest('recorded_at')
            ->get();

        $summary = [
            'present' => $records->where('status', 'present')->count(),
            'excused' => $records->where('status', 'excused')->count(),
            'sick' => $records->where('status', 'sick')->count(),
            'absent' => $records->where('status', 'absent')->count(),
            'points' => $records->where('status', 'present')->sum(fn ($item) => $item->session->activity_points ?? 0),
        ];

        return view('murid.absensi', [
            'riwayat' => $records,
            'summary' => $summary,
        ]);
    }
}
