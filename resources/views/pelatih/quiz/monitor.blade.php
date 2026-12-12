@extends('layouts.app')

@section('title', 'Live Monitor Quiz: ' . $quiz->token_code)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 pb-6 border-b border-[#EAE6DF]">
        <div>
            <a href="{{ route('coach.quizzes.show', $quiz) }}" class="text-sm text-[#6B6560] hover:text-[#262322] underline underline-offset-4">Kembali ke Quiz</a>
            <div class="flex items-center gap-3 mt-2">
                <h1 class="font-display text-2xl sm:text-3xl font-medium text-[#262322]">Live Monitor: {{ $quiz->title }}</h1>
                @if($quiz->session_status === 'ongoing')
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-md bg-emerald-50 text-emerald-800 text-xs font-semibold">
                        <span class="w-2 h-2 rounded-full bg-emerald-600 animate-pulse" aria-hidden="true"></span>
                        <span>Berlangsung</span>
                    </span>
                @endif
            </div>
            <p class="text-sm text-[#6B6560] mt-1 tabular-nums">
                Token: <strong class="text-[#C81E1E]">{{ $quiz->token_code }}</strong> &middot;
                Pembaruan tiap 3 detik (<span id="last-sync">menunggu...</span>)
            </p>
        </div>

        <form action="{{ route('coach.quizzes.status', $quiz) }}" method="POST" class="flex items-center gap-2">
            @csrf
            @method('PATCH')
            <label for="session_status" class="visually-hidden">Ubah status sesi</label>
            <select id="session_status" name="session_status" class="min-h-10 px-3 rounded-xl border border-[#EAE6DF] text-sm text-[#262322] bg-white">
                @foreach(\App\Models\Quiz::sessionStatusOptions() as $val => $lbl)
                    <option value="{{ $val }}" @selected($quiz->session_status === $val)>{{ $lbl }}</option>
                @endforeach
            </select>
            <button type="submit" class="min-h-10 px-4 rounded-xl bg-[#262322] hover:bg-[#3A3533] text-white text-sm font-semibold">Simpan</button>
        </form>
    </div>

    {{-- Live Summary Stats --}}
    <div class="grid grid-cols-3 gap-4">
        <div class="bg-white rounded-2xl border border-[#EAE6DF] p-5">
            <p class="text-xs text-[#6B6560]">Peserta</p>
            <p id="stat-total" class="font-display text-2xl font-medium text-[#262322] tabular-nums mt-1">{{ $quiz->attempts->count() }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#EAE6DF] p-5">
            <p class="text-xs text-[#6B6560]">Mengerjakan</p>
            <p id="stat-progress" class="font-display text-2xl font-medium text-amber-700 tabular-nums mt-1">{{ $quiz->attempts->where('status', 'in_progress')->count() }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#EAE6DF] p-5">
            <p class="text-xs text-[#6B6560]">Selesai</p>
            <p id="stat-completed" class="font-display text-2xl font-medium text-emerald-700 tabular-nums mt-1">{{ $quiz->attempts->whereIn('status', ['completed', 'timed_out'])->count() }}</p>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-[#EAE6DF] p-6">
        <div tabindex="0" role="region" aria-labelledby="monitor-table-caption" class="table-wrapper">
            <table class="w-full text-left border-collapse text-sm">
                <caption id="monitor-table-caption" class="text-left font-display text-base font-medium text-[#262322] pb-4">Progres peserta</caption>
                <thead>
                    <tr class="border-b border-[#EAE6DF] text-xs text-[#6B6560]">
                        <th scope="col" class="py-3 pr-4 font-semibold">Nama</th>
                        <th scope="col" class="py-3 pr-4 font-semibold">Status</th>
                        <th scope="col" class="py-3 pr-4 font-semibold text-right">Terjawab</th>
                        <th scope="col" class="py-3 pr-4 font-semibold text-right">Skor</th>
                        <th scope="col" class="py-3 pr-4 font-semibold">Mulai</th>
                        <th scope="col" class="py-3 font-semibold">Selesai</th>
                    </tr>
                </thead>
                <tbody id="monitor-tbody" class="divide-y divide-[#EAE6DF]">
                    @php $qTotal = $quiz->questions->count(); @endphp
                    @forelse($quiz->attempts as $att)
                        @php $isDone = in_array($att->status, ['completed', 'timed_out'], true); @endphp
                        <tr>
                            <th scope="row" class="py-3 pr-4 font-medium text-[#262322]">{{ $att->user?->displayName() ?? '-' }}</th>
                            <td class="py-3 pr-4">
                                <span class="inline-block px-2 py-0.5 rounded text-xs font-semibold {{ $isDone ? 'bg-emerald-50 text-emerald-800' : 'bg-amber-50 text-amber-800' }}">
                                    {{ $att->statusLabel() }}
                                </span>
                            </td>
                            <td class="py-3 pr-4 text-right tabular-nums text-[#262322]">{{ $att->answered_count }}/{{ $qTotal }}</td>
                            <td class="py-3 pr-4 text-right font-semibold tabular-nums text-[#262322]">{{ $att->total_score }}</td>
                            <td class="py-3 pr-4 text-xs tabular-nums text-[#6B6560]">{{ $att->started_at?->format('H:i:s') }}</td>
                            <td class="py-3 text-xs tabular-nums text-[#6B6560]">{{ $att->finished_at?->format('H:i:s') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-[#6B6560]">Belum ada peserta.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const endpoint = @json(route('coach.quizzes.monitor.data', $quiz));
    const tbody = document.getElementById('monitor-tbody');
    const statTotal = document.getElementById('stat-total');
    const statProgress = document.getElementById('stat-progress');
    const statCompleted = document.getElementById('stat-completed');
    const lastSync = document.getElementById('last-sync');

    const escapeHtml = (str) => String(str ?? '').replace(/[&<>"']/g, (m) => ({
        '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
    }[m]));

    async function refreshMonitor() {
        try {
            const res = await fetch(endpoint, { headers: { 'Accept': 'application/json' } });
            if (!res.ok) return;
            const data = await res.json();

            statTotal.textContent = data.total_peserta;
            statProgress.textContent = data.sedang_mengerjakan;
            statCompleted.textContent = data.selesai;
            lastSync.textContent = new Date().toLocaleTimeString('id-ID');

            if (data.attempts.length === 0) {
                tbody.innerHTML = '<tr><td colspan="6" class="py-8 text-center text-slate-500">Belum ada murid yang bergabung ke sesi ini.</td></tr>';
                return;
            }

            tbody.innerHTML = data.attempts.map((a) => {
                const isDone = a.status === 'completed' || a.status === 'timed_out';
                const badge = isDone
                    ? '<span class="inline-block px-2 py-0.5 rounded text-xs font-medium bg-emerald-50 text-emerald-800">Selesai</span>'
                    : '<span class="inline-block px-2 py-0.5 rounded text-xs font-medium bg-amber-50 text-amber-800">Mengerjakan</span>';
                return `<tr>
                    <th scope="row" class="py-3 pr-4 font-medium text-[#1E293B]">${escapeHtml(a.nama)}</th>
                    <td class="py-3 pr-4">${badge}</td>
                    <td class="py-3 pr-4 text-right tabular-nums text-slate-700">${a.answered_count}/${a.total_soal}</td>
                    <td class="py-3 pr-4 text-right font-semibold tabular-nums text-[#1E293B]">${a.total_score}</td>
                    <td class="py-3 pr-4 text-xs tabular-nums text-slate-500">${escapeHtml(a.started_at || '-')}</td>
                    <td class="py-3 text-xs tabular-nums text-slate-500">${escapeHtml(a.finished_at || '-')}</td>
                </tr>`;
            }).join('');
        } catch {
            // Keep existing table silently on transient error
        }
    }

    refreshMonitor();
    setInterval(refreshMonitor, 3000);
});
</script>
@endpush
