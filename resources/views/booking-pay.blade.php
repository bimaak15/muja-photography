@extends('layouts.app')

@section('title', 'Pembayaran Pesanan')
@section('meta_description', 'Selesaikan pembayaran booking fotografi MujaPhotography melalui Midtrans Snap.')

@section('content')
    @include('partials.site-header')

    <main class="overflow-x-hidden">
        <section class="mx-auto max-w-3xl px-5 py-14 md:px-10 md:py-20">
            <div class="text-center">
                <p class="eyebrow">Invoice Pembayaran</p>
                <h1 class="mt-4 font-editorial text-4xl font-light tracking-wider text-ink uppercase md:text-6xl">
                    Selesaikan <em class="lowercase">Pembayaran</em>
                </h1>
                <div class="mx-auto mt-6 h-px w-16 bg-neutral-400"></div>
                <p class="mt-6 font-body text-xs tracking-wider text-stone uppercase">
                    Kode Booking: <strong class="font-semibold text-ink">{{ $booking->booking_code }}</strong>
                    · Invoice: <strong class="font-semibold text-ink">{{ $payment->invoice_number }}</strong>
                </p>
            </div>

            <div class="mt-12 rounded-none border border-neutral-300 bg-cream p-6 sm:p-10">
                <!-- Status Badge -->
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-neutral-300 pb-6">
                    <div>
                        <p class="field-label">Status Pembayaran</p>
                        <p class="mt-1 font-editorial text-2xl text-ink">
                            @if ($payment->status === 'paid')
                                Pembayaran Lunas
                            @elseif ($payment->status === 'expired')
                                Tagihan Kadaluarsa
                            @elseif ($payment->status === 'failed')
                                Pembayaran Gagal
                            @else
                                Menunggu Pembayaran
                            @endif
                        </p>
                    </div>
                    <span @class([
                        'rounded-none border px-3.5 py-1.5 font-body text-[0.65rem] tracking-[0.2em] uppercase',
                        'border-emerald-800 bg-emerald-950 text-emerald-100' => $payment->status === 'paid',
                        'border-neutral-800 text-ink' => $payment->status !== 'paid',
                    ])>
                        {{ strtoupper($payment->status) }}
                    </span>
                </div>

                <!-- Detail Pemesan & Paket -->
                <div class="grid gap-8 border-b border-neutral-300 py-8 sm:grid-cols-2">
                    <div>
                        <p class="field-label">Data Pemesan</p>
                        <p class="mt-2 font-editorial text-2xl text-ink">{{ $booking->customer->name }}</p>
                        <p class="mt-1 font-body text-xs text-stone">{{ $booking->customer->phone }} · {{ $booking->customer->email }}</p>
                        <p class="mt-2 font-body text-xs leading-relaxed text-stone">{{ $booking->customer->address }}</p>
                    </div>

                    <div>
                        <p class="field-label">Detail Paket &amp; Sesi</p>
                        <p class="mt-2 font-editorial text-2xl text-ink">{{ $booking->package?->name ?? 'Paket Studio' }}</p>
                        <p class="mt-1 font-body text-xs text-stone">
                            Tanggal: {{ $booking->session_date->translatedFormat('d M Y') }} ({{ $booking->start_time }} WIB)
                        </p>
                        <p class="mt-1 font-body text-xs text-stone">
                            Tipe: {{ $payment->payment_type === 'deposit' ? 'Down Payment (DP)' : 'Pelunasan Penuh' }}
                        </p>
                    </div>
                </div>

                <!-- Nominal -->
                <div class="flex flex-col justify-between gap-4 border-b border-neutral-300 py-8 sm:flex-row sm:items-end">
                    <div>
                        <p class="field-label">Total Tagihan Sekarang</p>
                        <p class="mt-1 font-body text-xs text-stone">Dari total harga paket Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                    </div>
                    <div class="font-editorial text-4xl font-light text-ink">
                        Rp {{ number_format($payment->amount, 0, ',', '.') }}
                    </div>
                </div>

                @if ($snapError)
                    <div class="mt-6 rounded-none border border-red-800/40 bg-red-50 px-5 py-4 font-body text-xs text-red-900">
                        {{ $snapError }}
                    </div>
                @endif

                <!-- Action Buttons -->
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    @if ($payment->status === 'pending' && $snapToken)
                        <button id="pay-button" type="button" class="btn-editorial-solid flex-1">
                            Bayar Sekarang via Midtrans
                        </button>
                    @endif

                    <a href="{{ route('status', ['kode' => $booking->booking_code]) }}" class="btn-editorial flex-1">
                        Cek Status Pesanan
                    </a>
                </div>
            </div>
        </section>
    </main>

    @include('partials.site-footer')
@endsection

@if ($payment->status === 'pending' && $snapToken)
    @push('scripts')
        @php
            $snapUrl = config('services.midtrans.is_production')
                ? 'https://app.midtrans.com/snap/snap.js'
                : 'https://app.sandbox.midtrans.com/snap/snap.js';
        @endphp
        <script src="{{ $snapUrl }}" data-client-key="{{ config('services.midtrans.client_key') }}"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const payButton = document.getElementById('pay-button');
                if (!payButton) return;

                payButton.addEventListener('click', function () {
                    window.snap.pay(@json($snapToken), {
                        onSuccess: function (result) {
                            window.location.href = @json(route('status', ['kode' => $booking->booking_code, 'paid' => 1]));
                        },
                        onPending: function (result) {
                            window.location.href = @json(route('status', ['kode' => $booking->booking_code]));
                        },
                        onError: function (result) {
                            alert('Terjadi kesalahan saat memproses pembayaran. Silakan coba lagi.');
                        },
                        onClose: function () {
                            // User menutup popup tanpa menyelesaikan pembayaran
                        }
                    });
                });
            });
        </script>
    @endpush
@endif
