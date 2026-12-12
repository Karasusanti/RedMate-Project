<?php

namespace App\Exports;

use App\Exports\Concerns\AppliesReportStyling;
use App\Models\Assessment;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class AssessmentsExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithStyles
{
    use AppliesReportStyling;

    /**
     * @return array<int, string>
     */
    protected function centeredColumns(): array
    {
        return ['A', 'B', 'E', 'G', 'H', 'I'];
    }

    public function __construct(
        private readonly ?int $userId = null,
        private readonly ?int $competencyId = null,
    ) {}

    public function collection(): Collection
    {
        return Assessment::with([
            'user:id,username,grade_class',
            'competency:id,material_id,competency_name,standard_score',
            'competency.material:id,material_code,title',
            'assessor:id,username',
        ])
            ->when($this->userId, fn ($q) => $q->where('user_id', $this->userId))
            ->when($this->competencyId, fn ($q) => $q->where('competency_id', $this->competencyId))
            ->latest('date')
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
            'Username Anggota',
            'Jenjang / Kelas',
            'Kode Materi',
            'Kompetensi',
            'Standar KKM',
            'Skor',
            'Predikat',
            'Feedback Pelatih',
            'Penilai',
        ];
    }

    /**
     * @param  Assessment  $assessment
     * @return array<int, string|int>
     */
    public function map($assessment): array
    {
        return [
            $assessment->id,
            $assessment->date?->format('Y-m-d') ?? '-',
            $assessment->user?->username ?? '-',
            $assessment->user?->grade_class ?? '-',
            $assessment->competency?->material?->material_code ?? '-',
            $assessment->competency?->competency_name ?? '-',
            $assessment->competency?->standard_score ?? 75,
            $assessment->score,
            $assessment->grade_predicate ?? '-',
            $assessment->feedback ?? '-',
            $assessment->assessor?->username ?? '-',
        ];
    }
}
