@extends('layouts.app')

@section('title', 'Beranda')
@section('meta_description',
    'MujaPhotography - Jasa fotografi profesional untuk wedding, pre-wedding, sesi personal,
    dan peliputan acara publik di Surabaya. Pesan sesi sekarang.')

@php
    /**
     * Foto cadangan per slot galeri (dipakai jika slot belum diatur dari Dashboard Admin).
     */
    $defaultFallbacks = [
        1 => 'img/hero/mjp_2866.webp',
        2 => 'SCRL_0044.webp',
        3 => 'img/hero/mjp_2862.webp',
        4 => 'SCRL_0006.webp',
        5 => 'SCRL_0052.webp',
        6 => 'img/hero/mjp_2609.webp',
        7 => 'SCRL_0037.webp',
        8 => 'SCRL_0060.webp',
        9 => 'img/hero/mjp_2862.webp',
        10 => 'SCRL_0043.webp',
        11 => 'SCRL_0051.webp',
        12 => 'img/hero/mjp_2609.webp',
        13 => 'SCRL_0036.webp',
        14 => 'img/hero/mjp_2599.webp',
        15 => 'SCRL_0046.webp',
        16 => 'SCRL_0053.webp',
        17 => 'img/hero/mjp_2614.webp',
    ];

    $slotImage = function (int $position) use ($galleryItems, $defaultFallbacks): array {
        $item = isset($galleryItems) ? $galleryItems->get($position) : null;

        return [
            'url' => $item && $item->is_active ? $item->image_url : asset($defaultFallbacks[$position] ?? 'img/hero/mjp_2866.webp'),
            'alt' => $item?->alt_text ?? $item?->title ?? 'Karya MujaPhotography',
        ];
    };

    $heroImages = collect([1, 2, 3, 4])->map(fn (int $position): array => $slotImage($position));
    $accentImage = $slotImage(5);
    $selectedWorks = collect(range(6, 14))->map(fn (int $position): array => $slotImage($position));

    $categories = [
        ['name' => 'wedding', 'caption' => 'Akad · Temu · Resepsi', 'image' => 'img/hero/mjp_2866.webp', 'anchor' => 'paket-wedding'],
        ['name' => 'pre-wedding', 'caption' => 'Indoor & Outdoor', 'image' => 'SCRL_0044.webp', 'anchor' => 'kategori-prewedding'],
        ['name' => 'engagement', 'caption' => 'Home & Gedung', 'image' => 'img/hero/mjp_2599.webp', 'anchor' => 'kategori-engagement'],
        ['name' => 'siraman', 'caption' => 'Tradisi & Keluarga', 'image' => 'SCRL_0052.webp', 'anchor' => 'kategori-siraman'],
        ['name' => 'akad only', 'caption' => 'Momen Sakral', 'image' => 'img/hero/mjp_2609.webp', 'anchor' => 'kategori-akad-only'],
        ['name' => 'graduation', 'caption' => 'Wisuda & Studio', 'image' => 'SCRL_0037.webp', 'anchor' => 'kategori-graduation'],
    ];
@endphp

@section('content')
    @include('partials.site-header')

    <main class="overflow-x-hidden">
        {{-- ============================================================
             HERO - galeri portrait + headline editorial
        ============================================================ --}}
        <section class="mx-auto max-w-7xl px-5 pt-6 md:px-10 md:pt-10">
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4 md:gap-5">
                @foreach ($heroImages as $image)
                    <div @class([
                        'aspect-[3/4] overflow-hidden bg-neutral-200',
                        'hidden md:block' => $loop->index >= 2,
                    ])>
                        <img src="{{ $image['url'] }}"
                             alt="{{ $image['alt'] }}"
                             class="size-full rounded-none object-cover transition-transform duration-[1.5s] ease-out hover:scale-105"
                             @if (! $loop->first) loading="lazy" @endif>
                    </div>
                @endforeach
            </div>

            <div class="mx-auto max-w-4xl py-14 text-center md:py-24">
                <p class="eyebrow">Wedding &amp; Studio Photography · Surabaya</p>
                <h1 class="mt-6 font-editorial text-4xl leading-[1.05] font-light tracking-wider text-ink uppercase sm:text-5xl md:text-7xl">
                    Captivating Photography
                    <em class="font-light lowercase">for the modern</em>
                    Romantic
                </h1>

                <div class="mx-auto mt-10 w-64 border border-neutral-300 bg-cream p-2 sm:w-80">
                    <img src="{{ $accentImage['url'] }}"
                         alt="{{ $accentImage['alt'] }}"
                         class="aspect-[16/10] w-full rounded-none object-cover"
                         loading="lazy">
                </div>

                <p class="mx-auto mt-8 max-w-lg font-body text-sm leading-relaxed text-stone md:text-base">
                    Dari momen sakral pernikahan hingga hari kelulusan, setiap jepretan kami merekam
                    cerita yang nyata, tenang, dan abadi.
                </p>
                <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <a href="{{ route('paket') }}" class="btn-editorial-solid w-full sm:w-auto">Lihat Paket</a>
                    <a href="{{ route('booking') }}" class="btn-editorial w-full sm:w-auto">Book Now</a>
                </div>
            </div>
        </section>

        {{-- ============================================================
             KATEGORI LAYANAN - framed editorial cards
        ============================================================ --}}
        <section id="layanan" class="border-t border-neutral-300">
            <div class="mx-auto max-w-7xl px-5 py-20 md:px-10 md:py-28">
                <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
                    <div>
                        <p class="eyebrow">Our Services</p>
                        <h2 class="mt-4 font-editorial text-4xl font-light tracking-wider uppercase md:text-6xl">
                            Moments <em class="lowercase">we</em> Capture
                        </h2>
                    </div>
                    <p class="max-w-sm font-body text-sm leading-relaxed text-stone">
                        Pilih kategori sesi untuk melihat detail isi paket dan harga resmi 2026.
                    </p>
                </div>

                <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($categories as $category)
                        <a href="{{ route('paket') }}#{{ $category['anchor'] }}"
                           class="group block rounded-none border border-neutral-300 bg-cream p-4 transition-colors duration-300 hover:border-neutral-800">
                            <div class="aspect-[4/5] overflow-hidden bg-neutral-200">
                                <img src="{{ asset($category['image']) }}"
                                     alt="Sesi {{ $category['name'] }} MujaPhotography"
                                     class="size-full rounded-none object-cover transition-transform duration-700 group-hover:scale-105"
                                     loading="lazy">
                            </div>
                            <div class="flex items-end justify-between gap-4 pt-5 pb-1">
                                <span class="font-editorial text-3xl text-ink italic">{{ $category['name'] }}</span>
                                <span class="font-body text-[0.62rem] tracking-[0.2em] text-stone uppercase">{{ $category['caption'] }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============================================================
             ABOUT / PHILOSOPHY - dark contrast section
        ============================================================ --}}
        <section id="tentang-kami" class="bg-charcoal text-cream">
            <div class="mx-auto grid max-w-7xl items-center gap-14 px-5 py-24 md:px-10 md:py-32 lg:grid-cols-2">
                <div class="border border-neutral-800 p-4">
                    <img src="{{ asset('img/hero/mjp_2609.webp') }}"
                         alt="Pengantin mengenakan busana ivory tersenyum di depan pelaminan - MujaPhotography"
                         class="aspect-[4/5] w-full rounded-none object-cover"
                         loading="lazy">
                </div>
                <div>
                    <p class="eyebrow text-neutral-500">Our Philosophy</p>
                    <h2 class="mt-5 font-editorial text-4xl leading-tight font-light tracking-wider uppercase md:text-6xl">
                        Every moment <em class="lowercase">has its own</em> story
                    </h2>
                    <div class="mt-8 space-y-5 font-body text-sm leading-relaxed text-neutral-400 md:text-base">
                        <p>
                            Muja Photography hadir untuk merekam hari-hari yang tak akan terulang.
                            Kami percaya bahwa fotografi bukan sekadar gambar, melainkan cara
                            paling jujur untuk menyimpan perasaan.
                        </p>
                        <p>
                            Dari pernikahan intim hingga perayaan besar, kami menjaga setiap
                            detail, emosi, dan tatapan agar tetap hidup dalam setiap frame.
                        </p>
                    </div>
                    <div class="mt-12 grid grid-cols-3 divide-x divide-neutral-800 border-y border-neutral-800">
                        <div class="py-6 pr-4">
                            <p class="font-editorial text-4xl font-light">01</p>
                            <p class="mt-2 font-body text-[0.62rem] tracking-[0.2em] text-neutral-500 uppercase">Pilih Paket</p>
                        </div>
                        <div class="px-4 py-6">
                            <p class="font-editorial text-4xl font-light">02</p>
                            <p class="mt-2 font-body text-[0.62rem] tracking-[0.2em] text-neutral-500 uppercase">Amankan Jadwal</p>
                        </div>
                        <div class="py-6 pl-4">
                            <p class="font-editorial text-4xl font-light">03</p>
                            <p class="mt-2 font-body text-[0.62rem] tracking-[0.2em] text-neutral-500 uppercase">Lacak Pesanan</p>
                        </div>
                    </div>
                    <p class="mt-10 font-editorial text-xl text-neutral-300 italic">Muja Photography, Surabaya</p>
                </div>
            </div>
        </section>

        {{-- ============================================================
             SELECTED WORKS - data galeri dari Dashboard Admin
        ============================================================ --}}
        <section id="portofolio-preview" class="bg-charcoal pb-24 text-cream md:pb-32">
            <div class="mx-auto max-w-7xl border-t border-neutral-800 px-5 pt-20 md:px-10 md:pt-28">
                <p class="eyebrow text-center text-neutral-500">Portfolio</p>
                <h2 class="relative z-10 mt-4 text-center font-editorial text-5xl leading-none font-light tracking-wider uppercase md:text-8xl">
                    Selected <em class="lowercase">Works</em>
                </h2>

                <div class="-mt-6 grid gap-5 sm:grid-cols-2 md:-mt-10 lg:grid-cols-3">
                    @foreach ($selectedWorks as $work)
                        <figure @class([
                            'overflow-hidden bg-neutral-900',
                            'lg:mt-16' => $loop->index % 3 === 1,
                        ])>
                            <img src="{{ $work['url'] }}"
                                 alt="{{ $work['alt'] }}"
                                 class="aspect-[3/4] w-full rounded-none object-cover opacity-90 transition duration-700 hover:scale-[1.03] hover:opacity-100"
                                 loading="lazy">
                        </figure>
                    @endforeach
                </div>
            </div>
        </section>

        {{-- ============================================================
             INTERACTIVE EDITORIAL LIST - kategori menuju detail paket
        ============================================================ --}}
        <section id="kategori" class="mx-auto max-w-7xl px-5 py-20 md:px-10 md:py-28">
            <div class="grid gap-12 lg:grid-cols-[1fr_2fr]">
                <div>
                    <p class="eyebrow">Explore</p>
                    <h2 class="mt-4 font-editorial text-4xl font-light tracking-wider uppercase md:text-5xl">
                        Find <em class="lowercase">your</em> Session
                    </h2>
                    <p class="mt-6 max-w-xs font-body text-sm leading-relaxed text-stone">
                        Klik kategori untuk langsung menuju detail isi paket dan harganya.
                    </p>
                </div>

                <ul class="divide-y divide-neutral-300 border-y border-neutral-300">
                    @foreach ($categories as $category)
                        <li>
                            <a href="{{ route('paket') }}#{{ $category['anchor'] }}"
                               class="group flex items-center gap-6 py-6 transition-colors md:py-7">
                                <span class="w-8 font-body text-xs text-stone">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="flex-1 font-editorial text-3xl text-ink italic transition-transform duration-300 group-hover:translate-x-2 md:text-5xl">
                                    + {{ $category['name'] }}
                                </span>
                                <span class="hidden h-16 w-12 overflow-hidden opacity-0 transition-opacity duration-300 group-hover:opacity-100 md:block">
                                    <img src="{{ asset($category['image']) }}" alt="" class="size-full rounded-none object-cover" loading="lazy">
                                </span>
                                <span class="font-body text-[0.62rem] tracking-[0.2em] text-stone uppercase">Lihat Paket</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>

        {{-- ============================================================
             TESTIMONIAL
        ============================================================ --}}
        <section id="testimoni" class="border-t border-neutral-300">
            <div class="mx-auto max-w-4xl px-5 py-20 text-center md:py-28">
                <p class="eyebrow">Kind Words</p>
                <blockquote class="mt-8 font-editorial text-2xl leading-relaxed font-light text-ink italic md:text-4xl">
                    "Foto-fotonya bukan sekadar dokumentasi. Mereka berhasil menangkap perasaan
                    yang bahkan kami sendiri tidak sadar sedang kami rasakan di hari itu."
                </blockquote>
                <p class="mt-8 font-body text-[0.68rem] tracking-[0.25em] text-stone uppercase">Risky &amp; Rahma · Surabaya, 2024</p>
            </div>
        </section>
    </main>

    @include('partials.site-footer')
@endsection
