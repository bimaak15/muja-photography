@extends('layouts.app')

@section('title', 'Paket & Harga')
@section('meta_description',
    'Pricelist resmi MujaPhotography 2026 - wedding, pre-wedding, engagement, siraman, akad only,
    dan graduation. Harga transparan, pembayaran aman lewat Midtrans.')

@push('page_styles')
    <link rel="stylesheet" href="{{ asset('paket.css') }}">
@endpush

@php
    // ============================================================
    // Sumber data: "PL MUJA PHOTOGRAPHY 2026.pdf" (project root)
    // Harga disimpan sebagai rupiah penuh (contoh: 4.500.000).
    // ============================================================

    // Wedding - AKAD · TEMU · RESEPSI
    $weddingRumah = [
        [
            'nama' => 'Silver',
            'harga' => 4500000,
            'fitur' => [
                'Foto & video',
                'Foto unlimited',
                'Video liputan',
                'Cetak 110 4R',
                'Album magnetic',
                'All file in flashdisk 16GB',
                'Free cetak 10RS 3 lembar',
            ],
            'unggulan' => false,
        ],
        [
            'nama' => 'Gold',
            'harga' => 5000000,
            'fitur' => [
                'Foto & video',
                'Foto unlimited',
                'Video cinematic',
                'Album magnetic',
                'All file in flashdisk 16GB',
                'Free cetak 10RS 5 lembar',
            ],
            'unggulan' => true,
        ],
        [
            'nama' => 'Platinum',
            'harga' => 7000000,
            'fitur' => [
                'Foto & video',
                'Foto unlimited',
                'Video cinematic',
                'Free prewedding outdoor / indoor',
                'Cetak 120 4R',
                'Album magnetic jumbo',
                'Album magazine',
                'All file in flashdisk 16GB',
                'Free cetak 10RS 5 lembar',
                'Free cetak 16RS + frame 1pcs',
            ],
            'unggulan' => false,
        ],
    ];

    // Wedding Gedung - AKAD · TEMU · RESEPSI
    $weddingGedung = [
        [
            'nama' => 'Silver',
            'harga' => 5000000,
            'fitur' => [
                'Foto & video',
                'Foto unlimited',
                'Video cinematic',
                'Cetak 110 4R',
                'Album magnetic',
                'All file in flashdisk 16GB',
                'Free cetak 10RS 3 lembar',
            ],
            'unggulan' => false,
        ],
        [
            'nama' => 'Gold',
            'harga' => 6000000,
            'fitur' => [
                'Foto & video',
                'Foto unlimited',
                'Video cinematic',
                'Album magazine',
                'All file in flashdisk 16GB',
                'Free cetak 10RS 5 lembar',
            ],
            'unggulan' => true,
        ],
        [
            'nama' => 'Platinum',
            'harga' => 7500000,
            'fitur' => [
                'Foto & video',
                'Foto unlimited',
                'Video cinematic',
                'Free prewedding outdoor / indoor',
                'Cetak 120 4R',
                'Album magnetic jumbo',
                'Album magazine',
                'All file in flashdisk 16GB',
                'Free cetak 10RS 5 lembar',
                'Free cetak 16RS + frame 1pcs',
            ],
            'unggulan' => false,
        ],
    ];

    // Paket lain - Engagement, Prewedding, Siraman, Akad Only, Graduation
    $kategoriLain = [
        [
            'judul' => 'Engagement',
            'catatan' => '',
            'items' => [
                [
                    'nama' => 'Home Package',
                    'harga' => 2500000,
                    'fitur' => [
                        '1 fotografer',
                        '1 videografer',
                        'Cetak 80 4R',
                        'Album magnetic',
                        'Video cinematic 3 menit',
                        'All file in flashdisk 16GB',
                    ],
                ],
                [
                    'nama' => 'Gedung Package',
                    'harga' => 3000000,
                    'fitur' => [
                        '1 fotografer',
                        '1 videografer',
                        'Cetak 80 4R',
                        'Album magnetic',
                        'Video cinematic 3 menit',
                        'All file in flashdisk 16GB',
                    ],
                ],
            ],
        ],
        [
            'judul' => 'Prewedding',
            'catatan' => 'Sidoarjo · Surabaya · Mojokerto',
            'items' => [
                [
                    'nama' => 'Only Foto - Indoor',
                    'harga' => 1000000,
                    'fitur' => [
                        '2 fotografer',
                        '3 hours on duty',
                        '100 edited file',
                        'All file in google drive',
                    ],
                ],
                [
                    'nama' => 'Only Foto - Outdoor',
                    'harga' => 1500000,
                    'fitur' => [
                        '2 fotografer',
                        '3 hours on duty',
                        '100 edited file',
                        'All file in google drive',
                    ],
                ],
                [
                    'nama' => 'Indoor',
                    'harga' => 1500000,
                    'fitur' => [
                        'Makeup',
                        'Busana sepasang',
                        'Hijabdo',
                        'Foto unlimited file',
                        'Edit 20 foto',
                        'Studio MJ 2 jam',
                    ],
                ],
                [
                    'nama' => 'Outdoor',
                    'harga' => 2500000,
                    'fitur' => [
                        'Makeup',
                        'Busana sepasang',
                        'Hijabdo',
                        'Foto unlimited file',
                        'Edit 20 foto',
                    ],
                ],
            ],
        ],
        [
            'judul' => 'Siraman',
            'catatan' => '',
            'items' => [
                [
                    'nama' => 'Home Package',
                    'harga' => 2600000,
                    'fitur' => [
                        'Foto & video',
                        'Foto unlimited',
                        'Cetak 80 4R',
                        'Album magnetic',
                        'Video cinematic',
                        'All file in flashdisk 16GB',
                    ],
                ],
                [
                    'nama' => 'Gedung Package',
                    'harga' => 3100000,
                    'fitur' => [
                        'Foto & video',
                        'Foto unlimited',
                        'Cetak 80 4R',
                        'Album magnetic',
                        'Video cinematic',
                        'All file in flashdisk 16GB',
                    ],
                ],
            ],
        ],
        [
            'judul' => 'Akad Only',
            'catatan' => '',
            'items' => [
                [
                    'nama' => 'Foto & Video',
                    'harga' => 3500000,
                    'fitur' => [
                        '1 fotografer',
                        '4 hours on duty',
                        '100 edited file',
                        'Video cinematic',
                        'Album magnetic',
                        'All file in flashdisk',
                        'Cetak 10RS 2 lembar',
                    ],
                ],
                [
                    'nama' => 'Foto Saja',
                    'harga' => 1000000,
                    'fitur' => [
                        '1 fotografer',
                        '4 hours on duty',
                        '100 edited file',
                        'All file in google drive',
                    ],
                ],
            ],
        ],
        [
            'judul' => 'Graduation',
            'catatan' => '',
            'items' => [
                [
                    'nama' => 'Only Photo',
                    'harga' => 500000,
                    'fitur' => [
                        'Foto unlimited',
                        'Edit all file',
                        '3 hours on duty',
                    ],
                ],
                [
                    'nama' => 'Photo & Studio',
                    'harga' => 800000,
                    'fitur' => [
                        'Foto unlimited',
                        'Edit all file',
                        '3 hours on duty',
                        'Studio MJ',
                    ],
                ],
            ],
        ],
    ];

    $faq = [
        [
            'tanya' => 'Bagaimana alur pemesanan paket?',
            'jawab' =>
                'Pilih paket yang sesuai, lalu isi formulir booking dan tentukan tanggal di kalender. Setelah itu Anda membayar DP melalui Midtrans Snap. Slot baru terkunci setelah pembayaran DP diterima.',
        ],
        [
            'tanya' => 'Metode pembayaran apa saja yang tersedia?',
            'jawab' =>
                'Pembayaran diproses melalui Midtrans Snap: transfer bank (virtual account), e-wallet seperti GoPay, OVO, DANA, dan ShopeePay, kartu kredit/debit, serta QRIS.',
        ],
        [
            'tanya' => 'Apakah harga sudah termasuk transportasi?',
            'jawab' =>
                'Belum. Biaya transportasi di luar area belum termasuk dan dihitung terpisah. Untuk lokasi di luar Sidoarjo, Surabaya, dan Mojokerto, kami akan informasikan biayanya sebelum booking dikonfirmasi.',
        ],
        [
            'tanya' => 'Berapa lama file bisa diakses?',
            'jawab' =>
                'File tersimpan di Google Drive selama 60 hari sejak diunggah. Mohon unduh seluruh file sebelum masa berlaku habis, karena setelah itu tautan tidak dapat dibuka kembali.',
        ],
        [
            'tanya' => 'Area mana saja yang dilayani?',
            'jawab' =>
                'Prewedding dan sesi lain melayani area Sidoarjo, Surabaya, dan Mojokerto. Untuk area di luar itu, silakan hubungi kami terlebih dahulu untuk memastikan ketersediaan.',
        ],
        [
            'tanya' => 'Bisakah paket disesuaikan dengan kebutuhan?',
            'jawab' =>
                'Bisa. Paket dapat ditambah atau dikurangi isinya sesuai rencana acara Anda. Hubungi kami melalui WhatsApp untuk menyusun paket custom beserta estimasi harganya.',
        ],
    ];
@endphp



@section('content')

    @include('partials.site-header')

    <main>

        {{-- ============================================================
             HERO HALAMAN PAKET
        ============================================================ --}}
        <section class="mx-auto max-w-7xl px-5 pt-12 md:px-10 md:pt-16">
            <div class="grid items-end gap-10 lg:grid-cols-[1.3fr_1fr]">
                <div>
                    <p class="eyebrow">Packages &amp; Pricing · 2026</p>
                    <h1 class="mt-6 font-editorial text-5xl leading-[1.02] font-light tracking-wider uppercase md:text-7xl">
                        An investment <em class="lowercase">in memories</em> that last
                    </h1>
                    <p class="mt-8 max-w-xl font-body text-sm leading-relaxed text-stone md:text-base">
                        Pricelist resmi 2026, dari pre-wedding, engagement, siraman, hingga paket
                        wedding lengkap. Isi paket dan harganya kami tulis apa adanya, tanpa biaya tersembunyi.
                    </p>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <img src="{{ asset('img/hero/mjp_2862.webp') }}"
                         alt="Pasangan pengantin di depan backdrop bertema galaksi - MujaPhotography"
                         class="aspect-[3/4] w-full rounded-none object-cover">
                    <img src="{{ asset('SCRL_0046.webp') }}"
                         alt="Detail sesi foto MujaPhotography"
                         class="mt-10 aspect-[3/4] w-full rounded-none object-cover"
                         loading="lazy">
                </div>
            </div>

            {{-- Navigasi kategori --}}
            <nav class="mt-16 flex flex-wrap gap-x-8 gap-y-3 border-y border-neutral-300 py-5" aria-label="Kategori paket">
                <a href="#paket-wedding" class="font-editorial text-xl text-ink italic hover:text-stone">wedding</a>
                @foreach ($kategoriLain as $kategori)
                    <a href="#kategori-{{ \Illuminate\Support\Str::slug($kategori['judul']) }}"
                       class="font-editorial text-xl text-ink italic hover:text-stone">
                        {{ strtolower($kategori['judul']) }}
                    </a>
                @endforeach
                <a href="#faq" class="ml-auto font-body text-[0.65rem] tracking-[0.22em] text-stone uppercase hover:text-ink">FAQ</a>
            </nav>
        </section>

        {{-- ============================================================
             PAKET WEDDING - pemilih lokasi acara
        ============================================================ --}}
        <section id="paket-wedding" class="scroll-mt-24">
            <div id="daftar-paket" class="mx-auto max-w-7xl px-5 py-20 md:px-10 md:py-28">
                <div class="flex flex-col items-start justify-between gap-8 md:flex-row md:items-end">
                    <div>
                        <p class="eyebrow">01 · Wedding</p>
                        <h2 class="mt-4 font-editorial text-4xl font-light tracking-wider uppercase md:text-6xl">
                            The <em class="lowercase">wedding</em> Collection
                        </h2>
                        <p class="mt-5 max-w-lg font-body text-sm leading-relaxed text-stone">
                            Untuk akad, temu keluarga, dan resepsi. Pilih dulu lokasi acaranya, isi paket dan harganya menyesuaikan.
                        </p>
                    </div>

                    <div class="flex border border-neutral-800" role="tablist" aria-label="Lokasi acara">
                        <button type="button" data-venue-tab="rumah" role="tab" aria-selected="true"
                                class="venue-tab bg-ink px-5 py-2.5 font-body text-xs tracking-widest text-cream uppercase transition-colors">
                            Wedding Rumah
                        </button>
                        <button type="button" data-venue-tab="gedung" role="tab" aria-selected="false"
                                class="venue-tab px-5 py-2.5 font-body text-xs tracking-widest text-ink uppercase transition-colors">
                            Wedding Gedung
                        </button>
                    </div>
                </div>

                @foreach (['rumah' => $weddingRumah, 'gedung' => $weddingGedung] as $venue => $venuePackages)
                    <div data-venue-panel="{{ $venue }}" @class(['mt-14 grid gap-6 lg:grid-cols-3', 'hidden' => $venue === 'gedung'])>
                        @foreach ($venuePackages as $item)
                            <article @class([
                                'relative flex flex-col rounded-none border p-8',
                                'border-ink bg-charcoal text-cream' => $item['unggulan'],
                                'border-neutral-300 bg-cream' => ! $item['unggulan'],
                            ])>
                                @if ($item['unggulan'])
                                    <span class="absolute top-0 right-8 -translate-y-1/2 border border-ink bg-cream px-3 py-1 font-body text-[0.6rem] tracking-[0.2em] text-ink uppercase">
                                        Paling Diminati
                                    </span>
                                @endif

                                <p @class(['eyebrow', 'text-neutral-500' => $item['unggulan']])>Wedding {{ ucfirst($venue) }}</p>
                                <h3 class="mt-3 font-editorial text-4xl italic">{{ strtolower($item['nama']) }}</h3>

                                <div @class([
                                    'mt-6 border-y py-5',
                                    'border-neutral-800' => $item['unggulan'],
                                    'border-neutral-300' => ! $item['unggulan'],
                                ])>
                                    <p class="font-editorial text-4xl font-light">
                                        <span class="align-top font-body text-xs tracking-widest">Rp</span>
                                        {{ number_format($item['harga'], 0, ',', '.') }}
                                    </p>
                                    <p @class(['mt-1 font-body text-[0.62rem] tracking-[0.2em] uppercase', 'text-neutral-500' => $item['unggulan'], 'text-stone' => ! $item['unggulan']])>
                                        Akad · Temu · Resepsi
                                    </p>
                                </div>

                                <ul @class(['mt-6 flex-1 space-y-3 font-body text-sm', 'text-neutral-300' => $item['unggulan'], 'text-stone' => ! $item['unggulan']])>
                                    @foreach ($item['fitur'] as $fitur)
                                        <li>{{ $fitur }}</li>
                                    @endforeach
                                </ul>

                                <a href="{{ route('booking', ['paket' => 'wedding-'.$venue.'-'.\Illuminate\Support\Str::slug($item['nama'])]) }}"
                                   @class([
                                       'mt-8 inline-flex justify-center rounded-none border px-6 py-3 font-body text-xs tracking-widest uppercase transition-colors duration-300',
                                       'border-cream bg-cream text-ink hover:bg-transparent hover:text-cream' => $item['unggulan'],
                                       'border-neutral-800 text-ink hover:bg-ink hover:text-cream' => ! $item['unggulan'],
                                   ])>
                                    Pilih Paket {{ $item['nama'] }}
                                </a>
                            </article>
                        @endforeach
                    </div>
                @endforeach

                <p class="mt-10 font-body text-xs leading-relaxed text-stone">
                    Harga belum termasuk transportasi. File hanya bertahan 60 hari di Google Drive.
                    Butuh kombinasi lain? <a href="{{ route('kontak') }}" class="border-b border-neutral-800 text-ink">Hubungi kami</a> untuk paket custom.
                </p>
            </div>
        </section>

        {{-- ============================================================
             PAKET LAINNYA - daftar editorial
        ============================================================ --}}
        <section id="paket-lain" class="bg-charcoal text-cream">
            <div class="mx-auto max-w-7xl px-5 py-20 md:px-10 md:py-28">
                <p class="eyebrow text-neutral-500">02 · Sessions</p>
                <h2 class="mt-4 font-editorial text-4xl font-light tracking-wider uppercase md:text-6xl">
                    Intimate <em class="lowercase">sessions</em>
                </h2>
                <p class="mt-5 max-w-lg font-body text-sm leading-relaxed text-neutral-400">
                    Engagement, pre-wedding, siraman, akad only, hingga wisuda, masing-masing punya paket sendiri dengan isi yang jelas.
                </p>

                <div class="mt-14 divide-y divide-neutral-800 border-y border-neutral-800">
                    @foreach ($kategoriLain as $kategori)
                        <div id="kategori-{{ \Illuminate\Support\Str::slug($kategori['judul']) }}"
                             class="grid scroll-mt-24 gap-8 py-12 lg:grid-cols-[1fr_3fr]">
                            <div>
                                <p class="font-body text-xs text-neutral-500">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                                <h3 class="mt-2 font-editorial text-4xl italic">+ {{ strtolower($kategori['judul']) }}</h3>
                                @if ($kategori['catatan'])
                                    <p class="mt-3 font-body text-[0.62rem] tracking-[0.2em] text-neutral-500 uppercase">{{ $kategori['catatan'] }}</p>
                                @endif
                            </div>

                            <div class="grid gap-5 md:grid-cols-2">
                                @foreach ($kategori['items'] as $item)
                                    <div class="flex flex-col rounded-none border border-neutral-800 p-6">
                                        <div class="flex items-start justify-between gap-4 border-b border-neutral-800 pb-4">
                                            <h4 class="font-editorial text-2xl">{{ $item['nama'] }}</h4>
                                            <p class="shrink-0 font-editorial text-2xl font-light">
                                                <span class="font-body text-[0.6rem] tracking-widest">Rp</span>
                                                {{ number_format($item['harga'], 0, ',', '.') }}
                                            </p>
                                        </div>
                                        <ul class="mt-4 flex-1 space-y-2 font-body text-sm text-neutral-400">
                                            @foreach ($item['fitur'] as $fitur)
                                                <li>{{ $fitur }}</li>
                                            @endforeach
                                        </ul>
                                        <a href="{{ route('booking', ['paket' => \Illuminate\Support\Str::slug($kategori['judul'].' '.$item['nama'])]) }}"
                                           class="mt-6 self-start border-b border-neutral-500 pb-1 font-body text-[0.65rem] tracking-[0.22em] text-cream uppercase transition-colors hover:border-cream">
                                            Pesan paket ini â†’
                                        </a>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============================================================
             FAQ
        ============================================================ --}}
        <section id="faq" class="scroll-mt-24">
            <div class="mx-auto grid max-w-7xl gap-12 px-5 py-20 md:px-10 md:py-28 lg:grid-cols-[1fr_2fr]">
                <div>
                    <p class="eyebrow">FAQ</p>
                    <h2 class="mt-4 font-editorial text-4xl font-light tracking-wider uppercase md:text-5xl">
                        Before <em class="lowercase">you</em> Book
                    </h2>
                </div>

                <div class="divide-y divide-neutral-300 border-y border-neutral-300">
                    @foreach ($faq as $item)
                        <details class="group py-6">
                            <summary class="flex cursor-pointer list-none items-center justify-between gap-6 font-editorial text-2xl text-ink [&::-webkit-details-marker]:hidden">
                                <span>{{ $item['tanya'] }}</span>
                                <span class="font-body text-lg text-stone transition-transform duration-300 group-open:rotate-45">+</span>
                            </summary>
                            <p class="mt-4 max-w-2xl font-body text-sm leading-relaxed text-stone">{{ $item['jawab'] }}</p>
                        </details>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============================================================
             CTA
        ============================================================ --}}
        <section id="booking-cta" class="border-t border-neutral-300">
            <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-20 md:px-10 md:py-28 lg:grid-cols-2">
                <div class="border border-neutral-300 p-4">
                    <img src="{{ asset('img/hero/mjp_2682.webp') }}"
                         alt="Pengantin tertawa bersama di depan lampu gantung - MujaPhotography"
                         class="aspect-[4/3] w-full rounded-none object-cover"
                         loading="lazy">
                </div>
                <div>
                    <p class="eyebrow">Ready?</p>
                    <h2 class="mt-4 font-editorial text-4xl font-light tracking-wider uppercase md:text-6xl">
                        Found <em class="lowercase">your</em> Package?
                    </h2>
                    <p class="mt-6 max-w-md font-body text-sm leading-relaxed text-stone">
                        Amankan tanggal sebelum jadwal penuh. Konsultasi gratis, tanpa komitmen.
                    </p>
                    <div class="mt-10 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('booking') }}" class="btn-editorial-solid">Pesan Sekarang</a>
                        <a href="{{ route('kontak') }}" class="btn-editorial">Hubungi Kami</a>
                    </div>
                    <p class="mt-8 font-body text-xs tracking-wide text-stone">
                        WhatsApp 0857-0671-7773 · mujaphotographyy@gmail.com
                    </p>
                </div>
            </div>
        </section>

    </main>

    @include('partials.site-footer')

@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabs = document.querySelectorAll('[data-venue-tab]');
            const panels = document.querySelectorAll('[data-venue-panel]');

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    const venue = tab.dataset.venueTab;

                    tabs.forEach(function (other) {
                        const isActive = other === tab;
                        other.classList.toggle('bg-ink', isActive);
                        other.classList.toggle('text-cream', isActive);
                        other.classList.toggle('text-ink', !isActive);
                        other.setAttribute('aria-selected', String(isActive));
                    });

                    panels.forEach(function (panel) {
                        panel.classList.toggle('hidden', panel.dataset.venuePanel !== venue);
                    });
                });
            });
        });
    </script>
@endpush

