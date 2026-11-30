@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-7 max-w-7xl mx-auto">

    <!-- Top Greeting Banner -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl font-semibold text-white tracking-tight">Good Morning, Admin!</h1>
            <p class="text-xs text-admin-muted mt-0.5">Ringkasan aktivitas booking, pelanggan, dan pendapatan studio hari ini.</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.booking.create') }}" class="btn-admin-gold">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Booking Baru</span>
            </a>
        </div>
    </div>

    <!-- 4 Stats Cards (Total Booking, Total Pelanggan, Paket Terjual, Total Pendapatan) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Card 1: Total Booking -->
        <div class="bg-admin-card border border-admin rounded-xl p-5 hover:border-[#333338] transition-colors relative overflow-hidden group">
            <div class="flex items-center justify-between text-admin-muted mb-3">
                <span class="text-xs font-medium">Total Booking</span>
                <div class="w-8 h-8 rounded-lg bg-white/[0.04] flex items-center justify-center text-admin-gold">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <h3 class="text-2xl font-bold text-white tracking-tight">{{ number_format($totalBookings, 0, ',', '.') }}</h3>
            </div>
            <div class="flex items-center gap-1.5 mt-2 text-[0.72rem]">
                <span class="{{ $bookingGrowth['positive'] ? 'text-admin-green' : 'text-red-400' }} font-medium flex items-center">
                    <i data-lucide="{{ $bookingGrowth['positive'] ? 'trending-up' : 'trending-down' }}" class="w-3 h-3 inline mr-0.5"></i>{{ $bookingGrowth['label'] }}
                </span>
                <span class="text-admin-dim">7 hari terakhir</span>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-[2px] bg-gradient-to-r from-transparent via-admin-gold/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        </div>

        <!-- Card 2: Total Pelanggan -->
        <div class="bg-admin-card border border-admin rounded-xl p-5 hover:border-[#333338] transition-colors relative overflow-hidden group">
            <div class="flex items-center justify-between text-admin-muted mb-3">
                <span class="text-xs font-medium">Total Pelanggan</span>
                <div class="w-8 h-8 rounded-lg bg-white/[0.04] flex items-center justify-center text-admin-gold">
                    <i data-lucide="users" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <h3 class="text-2xl font-bold text-white tracking-tight">{{ number_format($totalCustomers, 0, ',', '.') }}</h3>
            </div>
            <div class="flex items-center gap-1.5 mt-2 text-[0.72rem]">
                <span class="{{ $customerGrowth['positive'] ? 'text-admin-green' : 'text-red-400' }} font-medium flex items-center">
                    <i data-lucide="{{ $customerGrowth['positive'] ? 'trending-up' : 'trending-down' }}" class="w-3 h-3 inline mr-0.5"></i>{{ $customerGrowth['label'] }}
                </span>
                <span class="text-admin-dim">7 hari terakhir</span>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-[2px] bg-gradient-to-r from-transparent via-admin-gold/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        </div>

        <!-- Card 3: Paket Terjual -->
        <div class="bg-admin-card border border-admin rounded-xl p-5 hover:border-[#333338] transition-colors relative overflow-hidden group">
            <div class="flex items-center justify-between text-admin-muted mb-3">
                <span class="text-xs font-medium">Paket Terjual</span>
                <div class="w-8 h-8 rounded-lg bg-white/[0.04] flex items-center justify-center text-admin-gold">
                    <i data-lucide="package" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <h3 class="text-2xl font-bold text-white tracking-tight">{{ number_format($packagesSold, 0, ',', '.') }}</h3>
            </div>
            <div class="flex items-center gap-1.5 mt-2 text-[0.72rem]">
                <span class="{{ $packagesSoldGrowth['positive'] ? 'text-admin-green' : 'text-red-400' }} font-medium flex items-center">
                    <i data-lucide="{{ $packagesSoldGrowth['positive'] ? 'trending-up' : 'trending-down' }}" class="w-3 h-3 inline mr-0.5"></i>{{ $packagesSoldGrowth['label'] }}
                </span>
                <span class="text-admin-dim">terkonfirmasi</span>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-[2px] bg-gradient-to-r from-transparent via-admin-gold/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        </div>

        <!-- Card 4: Total Pendapatan -->
        <div class="bg-admin-card border border-admin rounded-xl p-5 hover:border-[#333338] transition-colors relative overflow-hidden group">
            <div class="flex items-center justify-between text-admin-muted mb-3">
                <span class="text-xs font-medium">Total Pendapatan</span>
                <div class="w-8 h-8 rounded-lg bg-white/[0.04] flex items-center justify-center text-admin-gold">
                    <i data-lucide="wallet" class="w-4 h-4"></i>
                </div>
            </div>
            <div class="flex items-baseline gap-2">
                <h3 class="text-xl font-bold text-white tracking-tight">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</h3>
            </div>
            <div class="flex items-center gap-1.5 mt-2 text-[0.72rem]">
                <span class="{{ $revenueGrowth['positive'] ? 'text-admin-green' : 'text-red-400' }} font-medium flex items-center">
                    <i data-lucide="{{ $revenueGrowth['positive'] ? 'trending-up' : 'trending-down' }}" class="w-3 h-3 inline mr-0.5"></i>{{ $revenueGrowth['label'] }}
                </span>
                <span class="text-admin-dim">pembayaran lunas</span>
            </div>
            <div class="absolute inset-x-0 bottom-0 h-[2px] bg-gradient-to-r from-transparent via-admin-gold/30 to-transparent opacity-0 group-hover:opacity-100 transition-opacity"></div>
        </div>
    </div>

    <!-- Charts Row: Tingkat Booking 7 Hari Terakhir & Paket Terpopuler -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Line Chart: Tingkat Booking 7 Hari Terakhir -->
        <div class="lg:col-span-2 bg-admin-card border border-admin rounded-xl p-6 flex flex-col justify-between">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-semibold text-white">Tingkat Booking 7 Hari Terakhir</h3>
                    <p class="text-xs text-admin-dim">Grafik fluktuasi pemesanan masuk per hari</p>
                </div>
                <div class="flex items-center gap-1.5 text-[0.7rem] bg-[#1a1a1d] px-2.5 py-1 rounded-md text-admin-muted">
                    <span class="w-2 h-2 rounded-full bg-admin-gold inline-block"></span>
                    <span>Sesi Booking</span>
                </div>
            </div>

            <!-- Dynamic Line Chart SVG -->
            <div class="h-56 w-full relative pt-4 flex items-end">
                <svg class="w-full h-full overflow-visible" viewBox="0 0 500 180" preserveAspectRatio="none">
                    <!-- Grid Lines -->
                    <line x1="0" y1="20" x2="500" y2="20" stroke="#222226" stroke-dasharray="4 4" />
                    <line x1="0" y1="70" x2="500" y2="70" stroke="#222226" stroke-dasharray="4 4" />
                    <line x1="0" y1="120" x2="500" y2="120" stroke="#222226" stroke-dasharray="4 4" />
                    <line x1="0" y1="170" x2="500" y2="170" stroke="#222226" />

                    <!-- Area Glow -->
                    <defs>
                        <linearGradient id="goldGradient" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0%" stop-color="#c9a96e" stop-opacity="0.25" />
                            <stop offset="100%" stop-color="#c9a96e" stop-opacity="0.0" />
                        </linearGradient>
                    </defs>

                    <!-- Filled Area -->
                    <polygon points="{{ $bookingChart['areaPoints'] }}" fill="url(#goldGradient)" />

                    <!-- Line -->
                    <polyline points="{{ $bookingChart['linePoints'] }}"
                              fill="none" stroke="#c9a96e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />

                    <!-- Data Points -->
                    @foreach ($bookingChart['points'] as $point)
                        <circle cx="{{ $point['x'] }}" cy="{{ $point['y'] }}" r="{{ $point['x'] === $bookingChart['peak']['x'] && $point['count'] > 0 ? '4.5' : '3' }}"
                                fill="{{ $point['x'] === $bookingChart['peak']['x'] && $point['count'] > 0 ? '#f5e1b8' : '#c9a96e' }}"
                                stroke="#0d0d0f" stroke-width="1.5">
                            <title>{{ $point['label'] }}: {{ $point['count'] }} booking</title>
                        </circle>
                    @endforeach
                </svg>
            </div>

            <!-- X Axis Dates -->
            <div class="flex justify-between text-[0.68rem] text-admin-dim pt-3 border-t border-admin-subtle mt-2">
                @foreach ($bookingChart['points'] as $point)
                    <span>{{ $point['label'] }} ({{ $point['count'] }})</span>
                @endforeach
            </div>
        </div>

        <!-- Donut Chart: Paket Terpopuler -->
        <div class="bg-admin-card border border-admin rounded-xl p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-semibold text-white">Paket Terpopuler</h3>
                <p class="text-xs text-admin-dim">Distribusi pemesanan paket studio</p>
            </div>

            <!-- Donut Visual -->
            <div class="my-6 flex items-center justify-center relative">
                <svg class="w-36 h-36 transform -rotate-90" viewBox="0 0 100 100">
                    <circle cx="50" cy="50" r="38" stroke="#222226" stroke-width="12" fill="none" />
                    @foreach ($popularPackages['slices'] as $slice)
                        <circle cx="50" cy="50" r="38" stroke="{{ $slice['color'] }}" stroke-width="12" fill="none"
                                stroke-dasharray="{{ $slice['dash'] }}" stroke-dashoffset="{{ $slice['offset'] }}" />
                    @endforeach
                </svg>
                <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                    <span class="text-2xl font-bold text-white tracking-tight">{{ $popularPackages['total'] }}</span>
                    <span class="text-[0.68rem] text-admin-dim uppercase">Total Paket</span>
                </div>
            </div>

            <!-- Legend Items -->
            <div class="space-y-2 text-xs">
                @forelse ($popularPackages['slices'] as $slice)
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full" style="background-color: {{ $slice['color'] }};"></span>
                            <span class="text-admin-muted">{{ $slice['name'] }}</span>
                        </div>
                        <span class="font-medium text-white">{{ $slice['percentage'] }}% ({{ $slice['count'] }})</span>
                    </div>
                @empty
                    <div class="text-center text-admin-dim py-2">
                        Belum ada pemesanan paket.
                    </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Bottom Row: Booking Terbaru & Aktivitas Terbaru -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- Table: Booking Terbaru (2 Cols) -->
        <div class="lg:col-span-2 bg-admin-card border border-admin rounded-xl p-6">
            <div class="flex items-center justify-between mb-5">
                <div>
                    <h3 class="text-sm font-semibold text-white">Booking Terbaru</h3>
                    <p class="text-xs text-admin-dim">Daftar reservasi sesi yang baru masuk</p>
                </div>
                <a href="{{ route('admin.booking') }}" class="text-xs text-admin-gold hover:underline flex items-center gap-1">
                    <span>Lihat Semua</span>
                    <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
                </a>
            </div>

            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-admin-dim border-b border-admin-subtle">
                            <th class="pb-3 font-medium">No. Booking</th>
                            <th class="pb-3 font-medium">Nama Pelanggan</th>
                            <th class="pb-3 font-medium">Paket</th>
                            <th class="pb-3 font-medium">Tanggal &amp; Jam</th>
                            <th class="pb-3 font-medium text-right">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-admin-subtle/60">
                        @forelse ($recentBookings as $booking)
                            @php
                                $badgeClass = match ($booking->status) {
                                    'confirmed', 'completed' => 'badge-confirmed',
                                    'cancelled' => 'badge-cancelled',
                                    default => 'badge-pending',
                                };
                                $statusLabel = match ($booking->status) {
                                    'confirmed' => 'Confirmed',
                                    'completed' => 'Completed',
                                    'cancelled' => 'Cancelled',
                                    default => 'Pending',
                                };
                            @endphp
                            <tr class="hover:bg-white/[0.02] transition-colors">
                                <td class="py-3 font-medium text-admin-gold">{{ $booking->booking_code }}</td>
                                <td class="py-3 text-white font-medium">{{ $booking->customer?->name ?? '-' }}</td>
                                <td class="py-3 text-admin-muted">{{ $booking->package?->name ?? '-' }}</td>
                                <td class="py-3 text-admin-dim">{{ $booking->session_date->translatedFormat('d M Y') }} · {{ $booking->start_time }}</td>
                                <td class="py-3 text-right">
                                    <span class="{{ $badgeClass }}">{{ $statusLabel }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-8 text-center text-admin-muted">
                                    Belum ada data booking masuk.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Activity Feed: Aktivitas Terbaru (1 Col) -->
        <div class="bg-admin-card border border-admin rounded-xl p-6 flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-semibold text-white mb-1">Aktivitas Terbaru</h3>
                <p class="text-xs text-admin-dim mb-4">Log riwayat aksi sistem &amp; pelanggan</p>

                <div class="space-y-4">
                    @forelse ($recentActivities as $activity)
                        <div class="flex items-start gap-3">
                            <div class="w-8 h-8 rounded-lg {{ $activity['iconBox'] }} flex items-center justify-center shrink-0 mt-0.5">
                                <i data-lucide="{{ $activity['icon'] }}" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <p class="text-xs text-white font-medium">{{ $activity['title'] }}</p>
                                <p class="text-[0.7rem] text-admin-muted">{{ $activity['subtitle'] }}</p>
                                <span class="text-[0.65rem] text-admin-dim">{{ $activity['time'] }}</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-xs text-admin-dim py-6 text-center">
                            Belum ada aktivitas terbaru.
                        </div>
                    @endforelse
                </div>
            </div>

            <div class="pt-4 border-t border-admin-subtle mt-4 text-center">
                <a href="{{ route('admin.booking') }}" class="text-[0.75rem] text-admin-dim hover:text-admin-gold transition-colors">
                    Lihat lebih banyak →
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
