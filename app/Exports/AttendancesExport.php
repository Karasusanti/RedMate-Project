<?php

namespace App\Exports;

use App\Exports\Concerns\AppliesReportStyling;
use App\Models\Attendance;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class AttendancesExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithStyles
{
    use AppliesReportStyling;

    /**
     * @return array<int, string>
     */
    protected function centeredColumns(): array
    {
        return ['A', 'B', 'E', 'I', 'K'];
    }

    public function collection(): Collection
    {
        return Attendance::with([
            'session:id,activity_type,activity_points,session_name,date,location',
            'user:id,username,grade_class',
        ])
            ->whereHas('session')
            ->orderByDesc('id')
            ->get();
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'ID',
            'Tanggal',
            'Nama Sesi',
            'Jenis Kegiatan',
            'Poin',
            'Lokasi',
            'Username Anggota',
            'Jenjang / Kelas',
            'Status Kehadiran',
            'Catatan',
            'Waktu Dicatat',
        ];
    }

    /**
     * @param  Attendance  $attendance
     * @return array<int, string|int>
     */
    public function map($attendance): array
    {
        return [
            $attendance->id,
            $attendance->session?->date?->format('Y-m-d') ?? '-',
            $attendance->session?->session_name ?? '-',
            $attendance->session?->activity_type ?? '-',
            $attendance->session?->activity_points ?? 0,
            $attendance->session?->location ?? '-',
            $attendance->user?->username ?? '-',
            $attendance->user?->grade_class ?? '-',
            $attendance->statusLabel(),
            $attendance->notes ?? '-',
            $attendance->recorded_at?->format('Y-m-d H:i') ?? '-',
        ];
    }
}
