<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Hasil Quiz {{ $quiz->token_code }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1E293B; margin: 24px; }
        .header { border-left: 4px solid #D32F2F; padding-left: 12px; margin-bottom: 18px; }
        .header h1 { font-size: 16px; margin: 0 0 4px 0; color: #1E293B; }
        .header p { font-size: 10px; margin: 0; color: #3e4651; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #CBD5E1; padding: 6px 8px; text-align: left; }
        th { background: #F8FAFC; font-size: 10px; text-transform: uppercase; color: #797979; }
        .num { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Hasil Quiz: {{ $quiz->title }}</h1>
        <p>Token: {{ $quiz->token_code }} &middot; KKM: {{ $quiz->passing_score }} &middot; Dicetak {{ now()->format('d M Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Anggota</th>
                <th>Jenjang/Kelas</th>
                <th>Status</th>
                <th class="num">Terjawab</th>
                <th class="num">Skor</th>
                <th>Mulai</th>
                <th>Selesai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attempts as $att)
                <tr>
                    <td>{{ $att->user?->username ?? '-' }}</td>
                    <td>{{ $att->user?->grade_class ?? '-' }}</td>
                    <td>{{ $att->statusLabel() }}</td>
                    <td class="num">{{ $att->answered_count }}</td>
                    <td class="num">{{ $att->total_score }}</td>
                    <td>{{ $att->started_at?->format('H:i:s') ?? '-' }}</td>
                    <td>{{ $att->finished_at?->format('H:i:s') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada peserta pada quiz ini.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
