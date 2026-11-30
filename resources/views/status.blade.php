@extends('layouts.app')

@section('title', 'Cek Status Pesanan')
@section('meta_description', 'Lacak status booking dan pembayaran Anda di MujaPhotography menggunakan kode booking.')

@push('page_styles')
    <link rel="stylesheet" href="{{ asset('booking.css') }}">
@endpush

@section('content')
    @include('partials.site-header')

    <main class="booking-page">
        <div class="booking-page__bg" aria-hidden="true">
            <img src="{{ asset('SCRL_0052.webp') }}" alt="" loading="lazy">
        </div>

        <div class="booking-wrap booking-wrap--narrow">
            <div class="booking-header">
                <span class="section-label">Lacak Pesanan</span>
                <h1 class="booking-title">
                    Status <em>Booking</em> Anda
                </h1>
                <div class="gold-line gold-line--center"></div>
                <p class="booking-subtitle">
                    Masukkan kode booking (contoh: <strong style="color: #e8d5b0;">BK-20261120-XXXX</strong>) untuk melihat progres reservasi dan pembayaran.
                </p>
            </div>

            <form method="GET" action="{{ route('status') }}" class="status-search-form">
                <input type="text"
                       name="kode"
                       value="{{ $kode }}"
                       placeholder="Masukkan kode booking..."
                       required
                       class="booking-input">
                <button type="submit" class="booking-submit-btn">
                    Cek Status
                </button>
            </form>

            @if ($kode !== '' && $booking === null)
                <div class="booking-alert" style="text-align: center;">
                    Kode booking <strong>{{ $kode }}</strong> tidak ditemukan. Periksa kembali kode Anda.
                </div>
            @elseif ($booking !== null)
                @php
                    $latestPayment = $booking->payments->sortByDesc('id')->first();
                    $isPaid = $latestPayment && $latestPayment->status === 'paid';
                @endphp

                @if (request('paid') || session('payment_success') || $isPaid)
                    <div class="booking-alert--success" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <div>
                            <strong style="color: #4ade80; font-size: 0.98rem; display: block; margin-bottom: 0.2rem;">
                                Pembayaran Berhasil Diterima
                            </strong>
                            <span style="color: rgba(245, 240, 234, 0.85); font-size: 0.85rem;">
                                Transaksi Anda telah sukses diverifikasi. Jadwal sesi pemotretan Anda kini telah berstatus <strong>Terkonfirmasi</strong>.
                            </span>
                        </div>
                    </div>
                @endif

                <div class="booking-card">
                    <div class="invoice-head">
                        <div>
                            <p class="invoice-info-title">Kode Booking</p>
                            <h2 class="booking-section-title">{{ $booking->booking_code }}</h2>
                        </div>
                        <span class="invoice-badge {{ $booking->status === 'confirmed' ? 'invoice-badge--paid' : '' }}">
                            {{ $booking->status === 'confirmed' ? 'Terkonfirmasi' : ucfirst($booking->status) }}
                        </span>
                    </div>

                    <div class="invoice-grid">
                        <div>
                            <p class="invoice-info-title">Nama Pemesan</p>
                            <p class="invoice-info-main">{{ $booking->customer->name }}</p>
                        </div>
                        <div>
                            <p class="invoice-info-title">Paket</p>
                            <p class="invoice-info-main">{{ $booking->package?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="invoice-info-title">Jadwal Sesi</p>
                            <p class="invoice-info-main">{{ $booking->session_date->translatedFormat('d M Y') }} · {{ $booking->start_time }} WIB</p>
                        </div>
                        <div>
                            <p class="invoice-info-title">Status Pembayaran</p>
                            <p class="invoice-info-main" style="color: {{ $isPaid ? '#4ade80' : '#e8d5b0' }}; font-weight: 500;">
                                @if (! $latestPayment)
                                    Belum ada tagihan
                                @elseif ($latestPayment->status === 'paid')
                                    LUNAS / BERHASIL (Rp {{ number_format($latestPayment->amount, 0, ',', '.') }})
                                @elseif ($latestPayment->status === 'pending')
                                    MENUNGGU PEMBAYARAN (Rp {{ number_format($latestPayment->amount, 0, ',', '.') }})
                                @else
                                    {{ strtoupper($latestPayment->status) }} (Rp {{ number_format($latestPayment->amount, 0, ',', '.') }})
                                @endif
                            </p>
                        </div>
                    </div>

                    @if ($latestPayment && $latestPayment->status === 'pending')
                        <a href="{{ route('booking.pay', $booking->booking_code) }}" class="booking-submit-btn">
                            Lanjutkan Pembayaran
                        </a>
                    @endif
                </div>
            @endif
        </div>
    </main>

    @include('partials.site-footer')
@endsection
