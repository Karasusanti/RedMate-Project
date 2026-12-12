@extends('layouts.app')

@section('title', 'Jadwal Piket UKS & Upacara')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
    <div class="pb-6 border-b border-[#EAE6DF]">
        <p class="text-xs font-semibold uppercase tracking-wider text-[#C81E1E]">Palang Merah Remaja</p>
        <h1 class="font-display text-2xl sm:text-3xl font-medium text-[#262322] mt-1">Jadwal Piket UKS &amp; Upacara</h1>
        <p class="text-sm text-[#6B6560] mt-1">Penugasan jaga pribadi dan roster anggota.</p>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-white rounded-2xl border border-[#EAE6DF] p-4">
            <p class="text-xs text-[#6B6560]">Total tugas</p>
            <p class="font-display text-2xl font-medium text-[#262322] tabular-nums mt-1">{{ $summary['total'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#EAE6DF] p-4">
            <p class="text-xs text-[#6B6560]">Terjadwal</p>
            <p class="font-display text-2xl font-medium text-amber-700 tabular-nums mt-1">{{ $summary['scheduled'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#EAE6DF] p-4">
            <p class="text-xs text-[#6B6560]">Piket UKS</p>
            <p class="font-display text-2xl font-medium text-[#C81E1E] tabular-nums mt-1">{{ $summary['infirmary'] }}</p>
        </div>
        <div class="bg-white rounded-2xl border border-[#EAE6DF] p-4">
            <p class="text-xs text-[#6B6560]">Piket Upacara</p>
            <p class="font-display text-2xl font-medium text-emerald-700 tabular-nums mt-1">{{ $summary['ceremony'] }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <section aria-labelledby="my-duty-caption" class="lg:col-span-7 bg-white rounded-2xl border border-[#EAE6DF] p-6">
            <div tabindex="0" role="region" aria-labelledby="my-duty-caption" class="table-wrapper">
                <table class="w-full text-left border-collapse text-sm">
                    <caption id="my-duty-caption" class="text-left font-display text-lg font-medium text-[#262322] pb-4">Jadwal piket pribadi</caption>
                    <thead>
                        <tr class="border-b border-[#EAE6DF] text-xs text-[#6B6560]">
                            <th scope="col" class="py-3 pr-4 font-semibold">Tanggal &amp; Jam</th>
                            <th scope="col" class="py-3 pr-4 font-semibold">Jenis</th>
                            <th scope="col" class="py-3 pr-4 font-semibold">Pos tugas</th>
                            <th scope="col" class="py-3 font-semibold">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#EAE6DF]">
                        @forelse($mySchedules as $item)
                            @php
                                $statusBadge = match($item->status) {
                                    'present' => 'bg-emerald-50 text-emerald-800',
                                    'scheduled' => 'bg-amber-50 text-amber-800',
                                    'excused' => 'bg-sky-50 text-sky-800',
                                    default => 'bg-[#FAF8F5] text-[#6B6560] border border-[#EAE6DF]',
                                };
                            @endphp
                            <tr>
                                <th scope="row" class="py-3 pr-4 font-medium text-[#262322] tabular-nums whitespace-nowrap">
                                    <p>{{ $item->duty_date->format('d M Y') }}</p>
                                    <p class="text-xs font-normal text-[#6B6560]">{{ $item->timeRangeLabel() ?? '-' }}</p>
                                </th>
                                <td class="py-3 pr-4 text-[#262322]">{{ $item->dutyTypeLabel() }}</td>
                                <td class="py-3 pr-4">
                                    <p class="text-[#262322]">{{ $item->post_assignment ?? '-' }}</p>
                                    @if($item->notes)
                                        <p class="text-xs text-[#6B6560] mt-0.5">{{ $item->notes }}</p>
                                    @endif
                                </td>
                                <td class="py-3">
                                    <span class="inline-block px-2.5 py-1 rounded-md text-xs font-semibold {{ $statusBadge }}">{{ $item->statusLabel() }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-8 text-center text-[#6B6560]">Belum ada jadwal piket.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section aria-labelledby="all-duty-heading" class="lg:col-span-5 bg-white rounded-2xl border border-[#EAE6DF] p-6 space-y-4">
            <h2 id="all-duty-heading" class="font-display text-lg font-medium text-[#262322] pb-3 border-b border-[#EAE6DF]">Roster mendatang</h2>

            @forelse($upcomingAll as $row)
                <div class="rounded-xl bg-[#FAF8F5] border border-[#EAE6DF] p-3.5 space-y-1">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold text-[#262322]">{{ $row->user?->displayName() ?? '-' }} <span class="text-xs font-normal text-[#6B6560]">{{ $row->user?->grade_class ? '(' . $row->user->grade_class . ')' : '' }}</span></p>
                        <span class="px-2 py-0.5 rounded bg-[#C81E1E]/10 text-[#C81E1E] text-xs font-semibold">{{ $row->dutyTypeLabel() }}</span>
                    </div>
                    <p class="text-xs text-[#6B6560] tabular-nums">
                        {{ $row->duty_date->format('d M Y') }}
                        @if($timeRange = $row->timeRangeLabel())
                            &middot; {{ $timeRange }}
                        @endif
                    </p>
                    @if($row->post_assignment)
                        <p class="text-xs text-[#6B6560]">{{ $row->post_assignment }}</p>
                    @endif
                </div>
            @empty
                <p class="text-sm text-[#6B6560]">Belum ada jadwal mendatang.</p>
            @endforelse
        </section>
    </div>
</div>
@endsection
