<?php

namespace App\Exports;

use App\Exports\Concerns\AppliesReportStyling;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;

class QuizAttemptsExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithStyles
{
    use AppliesReportStyling;

    /**
     * @return array<int, string>
     */
    protected function centeredColumns(): array
    {
        return ['A', 'C', 'F', 'G', 'H', 'I', 'J'];
    }

    public function __construct(private readonly Quiz $quiz) {}

    public function collection(): Collection
    {
        return $this->quiz->attempts()
            ->with('user:id,username,grade_class')
            ->orderByDesc('total_score')
            ->orderBy('started_at')
            ->get();
    }

    /**
     * @return array<int, string>
     */
    public function headings(): array
    {
        return [
            'ID Attempt',
            'Judul Quiz',
            'Token',
            'Username Anggota',
            'Jenjang / Kelas',
            'Status',
            'Soal Terjawab',
            'Skor Total',
            'Waktu Mulai',
            'Waktu Selesai',
        ];
    }

    /**
     * @param  QuizAttempt  $attempt
     * @return array<int, string|int>
     */
    public function map($attempt): array
    {
        return [
            $attempt->id,
            $this->quiz->title,
            $this->quiz->token_code,
            $attempt->user?->username ?? '-',
            $attempt->user?->grade_class ?? '-',
            $attempt->statusLabel(),
            $attempt->answered_count,
            $attempt->total_score,
            $attempt->started_at?->format('Y-m-d H:i:s') ?? '-',
            $attempt->finished_at?->format('Y-m-d H:i:s') ?? '-',
        ];
    }
}
