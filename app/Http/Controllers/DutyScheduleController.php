<?php

namespace App\Http\Controllers;

use App\Models\DutySchedule;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DutyScheduleController extends Controller
{
    public function index(Request $request): View
    {
        $query = DutySchedule::with(['user:id,username,grade_class', 'creator:id,username'])
            ->orderByDesc('duty_date')
            ->orderBy('start_time');

        if ($request->filled('duty_type')) {
            $query->where('duty_type', $request->string('duty_type')->toString());
        }

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        $schedules = $query->get();
        $murids = User::where('role', 'murid')->where('is_active', true)->orderBy('username')->get(['id', 'username', 'grade_class']);
        $dutyTypes = DutySchedule::dutyTypeOptions();
        $statusOptions = DutySchedule::statusOptions();

        return view('pelatih.piket.index', compact('schedules', 'murids', 'dutyTypes', 'statusOptions'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateSchedule($request);

        DutySchedule::create([
            ...$validated,
            'created_by' => $request->user()->id,
        ]);

        return redirect()->route('coach.duty_schedules.index')->with('success', 'Jadwal piket berhasil ditambahkan.');
    }

    public function edit(DutySchedule $dutySchedule): View
    {
        $dutySchedule->load('user');
        $murids = User::where('role', 'murid')->where('is_active', true)->orderBy('username')->get();
        $dutyTypes = DutySchedule::dutyTypeOptions();
        $statusOptions = DutySchedule::statusOptions();

        return view('pelatih.piket.edit', compact('dutySchedule', 'murids', 'dutyTypes', 'statusOptions'));
    }

    public function update(Request $request, DutySchedule $dutySchedule): RedirectResponse
    {
        $validated = $this->validateSchedule($request, $dutySchedule);

        $dutySchedule->update($validated);

        return redirect()->route('coach.duty_schedules.index')->with('success', 'Jadwal piket berhasil diperbarui.');
    }

    /**
     * Validate duty schedule input and clear time fields when duty type is ceremony.
     *
     * @return array<string, mixed>
     */
    private function validateSchedule(Request $request, ?DutySchedule $ignore = null): array
    {
        $isCeremony = $request->input('duty_type') === 'ceremony';

        $uniqueRule = Rule::unique('tb_duty_schedules', 'user_id')->where(fn ($q) => $q
            ->where('duty_type', $request->input('duty_type'))
            ->where('duty_date', $request->input('duty_date')));

        if ($ignore !== null) {
            $uniqueRule->ignore($ignore->id);
        }

        $validated = $request->validate([
            'user_id' => ['required', 'exists:ms_users,id', $uniqueRule],
            'duty_type' => ['required', 'in:ceremony,infirmary'],
            'duty_date' => ['required', 'date'],
            'start_time' => [Rule::excludeIf($isCeremony), 'nullable', 'date_format:H:i'],
            'end_time' => [
                Rule::excludeIf($isCeremony),
                'nullable',
                'date_format:H:i',
                Rule::when($request->filled('start_time'), ['after:start_time']),
            ],
            'post_assignment' => ['nullable', 'string', 'max:100'],
            'status' => ['required', 'in:scheduled,present,excused,substituted'],
            'notes' => ['nullable', 'string'],
        ], [
            'user_id.unique' => 'Anggota tersebut sudah memiliki jadwal piket dengan jenis dan tanggal yang sama.',
        ]);

        if ($isCeremony) {
            $validated['start_time'] = null;
            $validated['end_time'] = null;
        }

        return $validated;
    }

    public function destroy(DutySchedule $dutySchedule): RedirectResponse
    {
        $dutySchedule->delete();

        return redirect()->route('coach.duty_schedules.index')->with('success', 'Jadwal piket berhasil dihapus.');
    }

    public function studentIndex(Request $request): View
    {
        $user = $request->user();

        $mySchedules = DutySchedule::with('creator')
            ->where('user_id', $user->id)
            ->orderByDesc('duty_date')
            ->orderBy('start_time')
            ->get();

        $upcomingAll = DutySchedule::with('user')
            ->whereDate('duty_date', '>=', today())
            ->orderBy('duty_date')
            ->orderBy('start_time')
            ->get();

        $summary = [
            'total' => $mySchedules->count(),
            'scheduled' => $mySchedules->where('status', 'scheduled')->count(),
            'present' => $mySchedules->where('status', 'present')->count(),
            'infirmary' => $mySchedules->where('duty_type', 'infirmary')->count(),
            'ceremony' => $mySchedules->where('duty_type', 'ceremony')->count(),
        ];

        return view('murid.piket', compact('mySchedules', 'upcomingAll', 'summary'));
    }
}
