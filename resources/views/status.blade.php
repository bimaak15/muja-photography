@extends('layouts.app')

@section('title', 'Cek Status Pesanan')
@section('meta_description', 'Lacak status booking dan pembayaran Anda di MujaPhotography menggunakan kode booking.')

@section('content')
    @include('partials.site-header')

    <main class="overflow-x-hidden">
        <section class="mx-auto max-w-3xl px-5 py-14 md:px-10 md:py-20">
            <div class="text-center">
                <p class="eyebrow">Lacak Pesanan</p>
                <h1 class="mt-4 font-editorial text-4xl font-light tracking-wider text-ink uppercase md:text-6xl">
                    Status <em class="lowercase">Booking</em> Anda
                </h1>
                <div class="mx-auto mt-6 h-px w-16 bg-neutral-400"></div>
                <p class="mt-6 font-body text-sm leading-relaxed text-stone">
                    Masukkan kode booking (contoh: <strong class="font-medium text-ink">BK-20261120-XXXX</strong>) untuk melihat progres reservasi dan pembayaran.
                </p>
            </div>

            <form method="GET" action="{{ route('status') }}" class="mt-12 flex flex-col gap-4 sm:flex-row sm:items-end">
                <div class="flex-1">
                    <label for="kode" class="field-label">Kode Booking</label>
                    <input id="kode"
                           type="text"
                           name="kode"
                           value="{{ $kode }}"
                           placeholder="Masukkan kode booking..."
                           required
                           class="field-line">
                </div>
                <button type="submit" class="btn-editorial-solid shrink-0">
                    Cek Status
                </button>
            </form>

            @if ($kode !== '' && $booking === null)
                <div class="mt-10 rounded-none border border-red-800/40 bg-red-50 px-6 py-5 text-center font-body text-sm text-red-900">
                    Kode booking <strong>{{ $kode }}</strong> tidak ditemukan. Periksa kembali kode Anda.
                </div>
            @elseif ($booking !== null)
                @php
                    $latestPayment = $booking->payments->sortByDesc('id')->first();
                    $isPaid = $latestPayment && $latestPayment->status === 'paid';
                @endphp

                @if (request('paid') || session('payment_success') || $isPaid)
                    <div class="mt-10 flex items-start gap-4 rounded-none border border-emerald-900/30 bg-emerald-950 p-6 text-cream" role="alert">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" class="mt-0.5 shrink-0 text-emerald-300">
                            <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path>
                            <polyline points="22 4 12 14.01 9 11.01"></polyline>
                        </svg>
                        <div>
                            <strong class="block font-editorial text-2xl font-normal text-cream">
                                Pembayaran Berhasil Diterima
                            </strong>
                            <span class="mt-1 block font-body text-xs leading-relaxed text-neutral-300">
                                Transaksi Anda telah sukses diverifikasi. Jadwal sesi pemotretan Anda kini telah berstatus <strong>Terkonfirmasi</strong>.
                            </span>
                        </div>
                    </div>
                @endif

                <div class="mt-8 rounded-none border border-neutral-300 bg-cream p-6 sm:p-10">
                    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-neutral-300 pb-6">
                        <div>
                            <p class="field-label">Kode Booking</p>
                            <h2 class="mt-1 font-editorial text-3xl text-ink">{{ $booking->booking_code }}</h2>
                        </div>
                        <span @class([
                            'rounded-none border px-3.5 py-1.5 font-body text-[0.65rem] tracking-[0.2em] uppercase',
                            'border-emerald-800 bg-emerald-950 text-emerald-100' => $booking->status === 'confirmed',
                            'border-neutral-800 text-ink' => $booking->status !== 'confirmed',
                        ])>
                            {{ $booking->status === 'confirmed' ? 'Terkonfirmasi' : ucfirst($booking->status) }}
                        </span>
                    </div>

                    <div class="grid gap-8 py-8 sm:grid-cols-2">
                        <div>
                            <p class="field-label">Nama Pemesan</p>
                            <p class="mt-2 font-editorial text-2xl text-ink">{{ $booking->customer->name }}</p>
                        </div>
                        <div>
                            <p class="field-label">Paket</p>
                            <p class="mt-2 font-editorial text-2xl text-ink">{{ $booking->package?->name ?? '-' }}</p>
                        </div>
                        <div>
                            <p class="field-label">Jadwal Sesi</p>
                            <p class="mt-2 font-body text-sm text-ink">{{ $booking->session_date->translatedFormat('d M Y') }} · {{ $booking->start_time }} WIB</p>
                        </div>
                        <div>
                            <p class="field-label">Status Pembayaran</p>
                            <p @class([
                                'mt-2 font-body text-sm font-medium',
                                'text-emerald-800' => $isPaid,
                                'text-ink' => ! $isPaid,
                            ])>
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
                        <div class="border-t border-neutral-300 pt-6">
                            <a href="{{ route('booking.pay', $booking->booking_code) }}" class="btn-editorial-solid w-full sm:w-auto">
                                Lanjutkan Pembayaran
                            </a>
                        </div>
                    @endif
                </div>
            @endif
        </section>
    </main>

    @include('partials.site-footer')
@endsection
