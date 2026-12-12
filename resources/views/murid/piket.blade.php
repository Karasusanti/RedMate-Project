@extends('layouts.app')

@section('title', 'Jadwal Piket UKS & Upacara')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="pb-6 border-b border-slate-900/10">
        <p class="text-sm font-medium text-[#B71C1C]">Penugasan Siaga PMR</p>
        <h1 class="font-display text-2xl sm:text-3xl font-semibold text-[#1E293B] mt-1">Jadwal Piket UKS &amp; Upacara</h1>
        <p class="text-sm text-slate-600 mt-1">Lihat penugasan piket pribadi serta jadwal piket anggota PMR yang akan datang</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-slate-900/10 p-4">
            <p class="text-xs text-slate-500">Total tugas saya</p>
            <p class="font-display text-2xl font-semibold text-[#1E293B] tabular-nums mt-1">{{ $summary['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-900/10 p-4">
            <p class="text-xs text-slate-500">Terjadwal</p>
            <p class="font-display text-2xl font-semibold text-amber-700 tabular-nums mt-1">{{ $summary['scheduled'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-900/10 p-4">
            <p class="text-xs text-slate-500">Piket UKS</p>
            <p class="font-display text-2xl font-semibold text-[#B71C1C] tabular-nums mt-1">{{ $summary['infirmary'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-slate-900/10 p-4">
            <p class="text-xs text-slate-500">Piket Upacara</p>
            <p class="font-display text-2xl font-semibold text-emerald-700 tabular-nums mt-1">{{ $summary['ceremony'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section aria-labelledby="my-duty-caption" class="lg:col-span-7 bg-white rounded-2xl border border-slate-900/10 p-6">
            <div tabindex="0" role="region" aria-labelledby="my-duty-caption" class="table-wrapper">
                <table class="w-full text-left border-collapse text-sm">
                    <caption id="my-duty-caption" class="text-left font-display text-lg font-semibold text-[#1E293B] pb-4">Jadwal piket pribadi</caption>
                    <thead>
                        <tr class="border-b border-slate-900/10 text-xs text-slate-500">
                            <th scope="col" class="py-3 pr-4 font-medium">Tanggal &amp; Jam</th>
                            <th scope="col" class="py-3 pr-4 font-medium">Jenis</th>
                            <th scope="col" class="py-3 pr-4 font-medium">Pos tugas</th>
                            <th scope="col" class="py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-900/5">
                        @forelse($mySchedules as $item)
                            @php
                                $statusBadge = match($item->status) {
                                    'present' => 'bg-emerald-50 text-emerald-800',
                                    'scheduled' => 'bg-amber-50 text-amber-800',
                                    'excused' => 'bg-sky-50 text-sky-800',
                                    default => 'bg-slate-100 text-slate-700',
                                };
                            @endphp
                            <tr>
                                <th scope="row" class="py-3 pr-4 font-medium text-[#1E293B] tabular-nums whitespace-nowrap">
                                    <p>{{ $item->duty_date->format('d M Y') }}</p>
                                    <p class="text-xs font-normal text-slate-500">{{ $item->timeRangeLabel() ?? '-' }}</p>
                                </th>
                                <td class="py-3 pr-4 text-[#1E293B]">{{ $item->dutyTypeLabel() }}</td>
                                <td class="py-3 pr-4">
                                    <p class="text-[#1E293B]">{{ $item->post_assignment ?? '-' }}</p>
                                    @if($item->notes)
                                        <p class="text-xs text-slate-500 mt-0.5">{{ $item->notes }}</p>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <span class="inline-block px-2.5 py-1 rounded-md text-xs font-medium {{ $statusBadge }}">{{ $item->statusLabel() }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-slate-500">Belum ada jadwal piket untuk akun Anda.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section aria-labelledby="all-duty-heading" class="lg:col-span-5 bg-white rounded-2xl border border-slate-900/10 p-6 space-y-4">
            <h2 id="all-duty-heading" class="font-display text-lg font-semibold text-[#1E293B] pb-3 border-b border-slate-900/10">Roster piket mendatang</h2>

            @forelse($upcomingAll as $row)
                <div class="rounded-xl bg-slate-50 border border-slate-900/10 p-3.5 space-y-1">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold text-[#1E293B]">{{ $row->user?->displayName() ?? '-' }} <span class="text-xs font-normal text-slate-500">{{ $row->user?->grade_class ? '(' . $row->user->grade_class . ')' : '' }}</span></p>
                        <span class="px-2 py-0.5 rounded bg-red-50 text-[#B71C1C] text-xs font-medium">{{ $row->dutyTypeLabel() }}</span>
                    </div>
                    <p class="text-xs text-slate-600 tabular-nums">
                        {{ $row->duty_date->format('d M Y') }}
                        @if($timeRange = $row->timeRangeLabel())
                            &middot; {{ $timeRange }}
                        @endif
                    </p>
                    @if($row->post_assignment)
                        <p class="text-xs text-slate-500">{{ $row->post_assignment }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-slate-500">Belum ada jadwal piket mendatang yang tercatat.</p>
            @endforelse
        </section>
    </div>
</div>
@endsection
