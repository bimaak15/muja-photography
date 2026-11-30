@extends('layouts.admin')

@section('title', 'Jadwal Pemotretan')

@php
    /**
     * Petakan status booking menjadi label, badge, dan gaya blok kalender.
     *
     * @return array{label: string, badge: string, block: string, blockStyle: string, text: string}
     */
    $resolveScheduleStatus = function (\App\Models\Schedule $schedule): array {
        $bookingStatus = $schedule->booking?->status;

        return match ($bookingStatus) {
            'confirmed', 'completed' => [
                'label' => 'Terkonfirmasi',
                'badge' => 'badge-confirmed',
                'block' => 'bg-admin-gold-bg border border-admin-gold/40',
                'blockStyle' => '',
                'text' => 'text-admin-gold',
            ],
            'pending' => [
                'label' => 'Menunggu Bayar',
                'badge' => 'badge-pending',
                'block' => 'border',
                'blockStyle' => 'background-color: rgba(255, 159, 10, 0.08); border-color: rgba(255, 159, 10, 0.45);',
                'text' => 'text-[#ff9f0a]',
            ],
            'cancelled' => [
                'label' => 'Dibatalkan',
                'badge' => 'badge-cancelled',
                'block' => 'border opacity-60',
                'blockStyle' => 'background-color: rgba(255, 255, 255, 0.03); border-color: rgba(255, 255, 255, 0.12);',
                'text' => 'text-admin-muted',
            ],
            default => [
                'label' => 'Terjadwal',
                'badge' => 'badge-gold',
                'block' => 'bg-[#23201a] border border-[#4a3b1d]',
                'blockStyle' => '',
                'text' => 'text-[#e5c384]',
            ],
        };
    };
@endphp

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-white tracking-tight">Jadwal Pemotretan</h1>
            <p class="text-xs text-admin-muted mt-0.5">Jadwal otomatis terisi dari booking paket customer di website.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.schedule.create') }}" class="btn-admin-gold">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Tambah Jadwal</span>
            </a>
        </div>
    </div>

    <!-- Calendar Card View -->
    <div class="bg-admin-card border border-admin rounded-xl p-6">

        <!-- Top Date Range Pill & Controls -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-6">
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.schedule', ['minggu' => $previousWeek]) }}"
                   class="w-7 h-7 rounded border border-admin text-admin-dim hover:text-white flex items-center justify-center"
                   aria-label="Minggu sebelumnya">
                    <i data-lucide="chevron-left" class="w-4 h-4"></i>
                </a>
                <div class="flex items-center gap-2 bg-[#17171a] border border-admin px-3.5 py-1.5 rounded-lg text-xs font-medium text-white">
                    <i data-lucide="calendar" class="w-3.5 h-3.5 text-admin-gold"></i>
                    <span>{{ $weekStart->translatedFormat('d M Y') }} - {{ $weekEnd->translatedFormat('d M Y') }}</span>
                </div>
                <a href="{{ route('admin.schedule', ['minggu' => $nextWeek]) }}"
                   class="w-7 h-7 rounded border border-admin text-admin-dim hover:text-white flex items-center justify-center"
                   aria-label="Minggu berikutnya">
                    <i data-lucide="chevron-right" class="w-4 h-4"></i>
                </a>
                <a href="{{ route('admin.schedule') }}" class="px-3 py-1 text-xs text-admin-muted hover:text-white">
                    Minggu Ini
                </a>
            </div>

            <div class="text-xs text-admin-muted">
                <span class="text-admin-gold font-semibold">{{ $weekScheduleCount }}</span> jadwal minggu ini
            </div>
        </div>

        <!-- Weekly Schedule Grid -->
        <div class="overflow-x-auto custom-scrollbar">
            <div class="min-w-[700px]">

                <!-- Days Header Row -->
                <div class="grid grid-cols-8 border-b border-admin-subtle text-xs pb-3 text-center">
                    <div class="text-admin-dim text-left pl-2">Waktu</div>
                    @foreach ($days as $day)
                        <div>
                            <div class="text-admin-dim text-[0.68rem]">{{ $day->translatedFormat('D') }}</div>
                            <div class="font-semibold text-sm {{ $day->isToday() ? 'text-admin-gold' : 'text-white' }}">
                                {{ $day->translatedFormat('d M') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Hours Rows with Slot Blocks -->
                <div class="divide-y divide-admin-subtle/50 text-xs">
                    @foreach ($hours as $hour)
                        <div class="grid grid-cols-8 min-h-14 items-stretch">
                            <div class="text-admin-dim text-[0.72rem] pl-2 flex items-center">{{ sprintf('%02d:00', $hour) }}</div>

                            @foreach ($days as $day)
                                @php
                                    $slotSchedules = $scheduleGrid[$day->toDateString()][$hour] ?? collect();
                                @endphp
                                <div class="border-l border-admin-subtle/40 p-1 flex flex-col gap-1">
                                    @foreach ($slotSchedules as $schedule)
                                        @php $status = $resolveScheduleStatus($schedule); @endphp
                                        <div class="{{ $status['block'] }} rounded p-1.5 flex flex-col justify-center hover:border-admin-gold transition-colors"
                                             style="{{ $status['blockStyle'] }}"
                                             title="{{ $schedule->title }} · {{ $schedule->start_time }}-{{ $schedule->end_time }} · {{ $status['label'] }}">
                                            <span class="text-[0.72rem] font-semibold leading-tight truncate {{ $status['text'] }}">
                                                {{ $schedule->title }}
                                            </span>
                                            <span class="text-[0.62rem] text-admin-muted truncate">
                                                {{ $schedule->start_time }}-{{ $schedule->end_time }} · {{ $schedule->booking?->package?->category ?? $schedule->session_type }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Legend Footer Bar -->
        <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 pt-5 border-t border-admin-subtle mt-5 text-xs">
            <div class="flex flex-wrap items-center gap-5">
                <span class="text-admin-dim font-medium">Keterangan Status:</span>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-admin-gold"></span>
                    <span class="text-admin-muted">Terkonfirmasi (Sudah Bayar)</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-[#ff9f0a]"></span>
                    <span class="text-admin-muted">Menunggu Pembayaran</span>
                </div>
                <div class="flex items-center gap-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-white"></span>
                    <span class="text-admin-muted">Dibatalkan</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Upcoming Schedule List -->
    <div class="bg-admin-card border border-admin rounded-xl p-6">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h2 class="text-base font-semibold text-white">Jadwal Mendatang</h2>
                <p class="text-xs text-admin-muted mt-0.5">Daftar sesi customer mulai hari ini.</p>
            </div>
        </div>

        @if ($upcomingSchedules->isEmpty())
            <div class="text-center py-10 text-xs text-admin-muted">
                Belum ada jadwal mendatang. Jadwal akan muncul otomatis saat customer melakukan booking paket.
            </div>
        @else
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-admin-dim border-b border-admin-subtle">
                            <th class="pb-3.5 font-medium">Nama Customer</th>
                            <th class="pb-3.5 font-medium">No. Booking</th>
                            <th class="pb-3.5 font-medium">Paket</th>
                            <th class="pb-3.5 font-medium">Tanggal &amp; Jam</th>
                            <th class="pb-3.5 font-medium">Lokasi</th>
                            <th class="pb-3.5 font-medium text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-admin-subtle/50">
                        @foreach ($upcomingSchedules as $schedule)
                            @php $status = $resolveScheduleStatus($schedule); @endphp
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="py-4 text-white font-medium">
                                    {{ $schedule->title }}
                                    @if ($schedule->booking?->customer?->phone)
                                        <div class="text-[0.68rem] text-admin-dim font-normal">{{ $schedule->booking->customer->phone }}</div>
                                    @endif
                                </td>
                                <td class="py-4 font-semibold text-admin-gold">{{ $schedule->booking?->booking_code ?? '-' }}</td>
                                <td class="py-4 text-admin-muted">{{ $schedule->booking?->package?->name ?? $schedule->session_type }}</td>
                                <td class="py-4 text-admin-muted">
                                    {{ $schedule->date->translatedFormat('d M Y') }} · {{ $schedule->start_time }}-{{ $schedule->end_time }}
                                </td>
                                <td class="py-4 text-admin-muted">{{ $schedule->studio_room }}</td>
                                <td class="py-4 text-center">
                                    <span class="{{ $status['badge'] }}">{{ $status['label'] }}</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>
@endsection
