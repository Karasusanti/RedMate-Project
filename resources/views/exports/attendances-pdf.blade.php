<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Absensi RedMate</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1E293B; margin: 24px; }
        .header { border-left: 4px solid #D32F2F; padding-left: 12px; margin-bottom: 18px; }
        .header h1 { font-size: 16px; margin: 0 0 4px 0; color: #1E293B; }
        .header p { font-size: 10px; margin: 0; color: #64748B; }
        table { width: 100%; border-collapse: collapse; margin-top: 12px; }
        th, td { border: 1px solid #CBD5E1; padding: 6px 8px; text-align: left; }
        th { background: #F8FAFC; font-size: 10px; text-transform: uppercase; color: #475569; }
        .num { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Rekap Absensi Kegiatan — RedMate</h1>
        <p>Dicetak pada {{ now()->format('d M Y H:i') }} &middot; Total {{ $attendances->count() }} catatan kehadiran</p>
    </div>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama Sesi</th>
                <th>Jenis</th>
                <th>Anggota</th>
                <th>Jenjang/Kelas</th>
                <th>Status</th>
                <th>Catatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $row)
                <tr>
                    <td>{{ $row->session?->date?->format('d/m/Y') ?? '-' }}</td>
                    <td>{{ $row->session?->session_name ?? '-' }}</td>
                    <td>{{ $row->session?->activity_type ?? '-' }}</td>
                    <td>{{ $row->user?->username ?? '-' }}</td>
                    <td>{{ $row->user?->grade_class ?? '-' }}</td>
                    <td>{{ $row->statusLabel() }}</td>
                    <td>{{ $row->notes ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">Belum ada data absensi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
