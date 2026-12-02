@extends('layouts.app')

@section('title', 'Portofolio')
@section('meta_description', 'Lookbook karya fotografi MujaPhotography — dikurasi per kategori mulai dari Wedding, Pre-Wedding, Engagement, Siraman, hingga Graduation.')

@php
    $slotUrl = function (int $position, string $fallback) use ($galleryItems): string {
        $item = isset($galleryItems) ? $galleryItems->get($position) : null;

        return $item && $item->is_active ? $item->image_url : asset($fallback);
    };

    $portfolioChapters = [
        [
            'slug' => 'wedding',
            'number' => '01',
            'eyebrow' => 'Chapter 01 · Wedding',
            'title' => 'Wedding',
            'italic' => 'Stories',
            'description' => 'Dokumentasi lengkap hari pernikahan — dari persiapan, akad sakral, temu manten, hingga resepsi dengan pendekatan editorial yang tenang dan abadi.',
            'dark' => false,
            'paketSlug' => 'wedding-rumah-gold',
            'paketLabel' => 'Lihat Paket Wedding',
            'paketAnchor' => route('paket').'#paket-wedding',
            'works' => [
                [
                    'title' => 'Akad & Pelaminan',
                    'caption' => 'Surabaya · Wedding Gedung',
                    'image' => $slotUrl(1, 'img/hero/mjp_2866.webp'),
                ],
                [
                    'title' => 'Crystal Chandelier',
                    'caption' => 'Sidoarjo · Wedding Rumah',
                    'image' => $slotUrl(14, 'img/hero/mjp_2599.webp'),
                ],
                [
                    'title' => 'Ivory & Grace',
                    'caption' => 'Surabaya · Resepsi',
                    'image' => $slotUrl(6, 'img/hero/mjp_2609.webp'),
                ],
            ],
        ],
        [
            'slug' => 'pre-wedding',
            'number' => '02',
            'eyebrow' => 'Chapter 02 · Pre-Wedding',
            'title' => 'Pre-Wedding',
            'italic' => 'Sessions',
            'description' => 'Sesi intim sebelum hari besar. Indoor studio maupun outdoor di Surabaya, Sidoarjo, dan Mojokerto dengan arahan pose yang natural.',
            'dark' => true,
            'paketSlug' => 'prewedding-outdoor',
            'paketLabel' => 'Lihat Paket Pre-Wedding',
            'paketAnchor' => route('paket').'#kategori-prewedding',
            'works' => [
                [
                    'title' => 'Timeless Silhouette',
                    'caption' => 'Outdoor · Surabaya',
                    'image' => $slotUrl(2, 'SCRL_0044.webp'),
                ],
                [
                    'title' => 'Golden Serenity',
                    'caption' => 'Indoor Studio MJ',
                    'image' => $slotUrl(3, 'img/hero/mjp_2862.webp'),
                ],
                [
                    'title' => 'Intimate Frame',
                    'caption' => 'Outdoor · Mojokerto',
                    'image' => $slotUrl(15, 'SCRL_0046.webp'),
                ],
            ],
        ],
        [
            'slug' => 'engagement',
            'number' => '03',
            'eyebrow' => 'Chapter 03 · Engagement & Siraman',
            'title' => 'Engagement',
            'italic' => '& Siraman',
            'description' => 'Momen lamaran hangat bersama dua keluarga dan prosesi adat siraman yang penuh makna, direkam dengan detail yang lembut.',
            'dark' => false,
            'paketSlug' => 'engagement-home-package',
            'paketLabel' => 'Lihat Paket Engagement',
            'paketAnchor' => route('paket').'#kategori-engagement',
            'works' => [
                [
                    'title' => 'The Promise',
                    'caption' => 'Engagement · Home Package',
                    'image' => $slotUrl(17, 'img/hero/mjp_2614.webp'),
                ],
                [
                    'title' => 'Warmth of Family',
                    'caption' => 'Siraman · Surabaya',
                    'image' => $slotUrl(5, 'SCRL_0052.webp'),
                ],
                [
                    'title' => 'Sacred Details',
                    'caption' => 'Engagement · Gedung',
                    'image' => $slotUrl(4, 'SCRL_0006.webp'),
                ],
            ],
        ],
        [
            'slug' => 'graduation',
            'number' => '04',
            'eyebrow' => 'Chapter 04 · Graduation',
            'title' => 'Graduation',
            'italic' => 'Portraits',
            'layout' => 'editorial-overlap',
            'description' => 'Merayakan pencapaian akademik bersama sahabat dan keluarga di kampus maupun di Studio MJ dengan hasil foto yang bersih dan berkarakter.',
            'dark' => false,
            'paketSlug' => 'graduation-photo-studio',
            'paketLabel' => 'Lihat Paket Graduation',
            'paketAnchor' => route('paket').'#kategori-graduation',
            'works' => [
                [
                    'title' => 'Milestone Portrait',
                    'caption' => 'Campus Session · Surabaya',
                    'image' => asset('gradu1.webp'),
                ],
                [
                    'title' => 'Studio Classic',
                    'caption' => 'Studio MJ · Graduation',
                    'image' => asset('gradu2.webp'),
                ],
                [
                    'title' => 'Editorial Joy',
                    'caption' => 'Outdoor · Graduation',
                    'image' => asset('gradu1.webp'),
                ],
            ],
        ],
    ];
@endphp

@section('content')
    @include('partials.site-header')

    <main class="overflow-x-hidden">
        {{-- ============================================================
             HERO EDITORIAL PORTOFOLIO
        ============================================================ --}}
        <section class="mx-auto max-w-7xl px-5 pt-12 pb-10 md:px-10 md:pt-16">
            <div class="mx-auto max-w-3xl text-center">
                <p class="eyebrow">Portfolio · Lookbook</p>
                <h1 class="mt-5 font-editorial text-5xl leading-[1.03] font-light tracking-wider text-ink uppercase md:text-7xl">
                    Curated <em class="lowercase">stories</em> in Frame
                </h1>
                <div class="mx-auto mt-6 h-px w-16 bg-neutral-400"></div>
                <p class="mx-auto mt-6 max-w-xl font-body text-sm leading-relaxed text-stone md:text-base">
                    Setiap kategori memiliki karakter, pencahayaan, dan ritme cerita yang berbeda.
                    Jelajahi karya kami berdasarkan jenis sesi Anda.
                </p>
            </div>

            {{-- Filter Kategori Editorial --}}
            <div class="mt-12 flex flex-wrap items-center justify-center gap-x-8 gap-y-3 border-y border-neutral-300 py-5" role="tablist" aria-label="Filter kategori portofolio">
                <button type="button"
                        data-portfolio-filter="all"
                        aria-pressed="true"
                        class="portfolio-filter border-b border-ink pb-0.5 font-editorial text-xl text-ink italic transition-colors">
                    all stories
                </button>
                @foreach ($portfolioChapters as $chapter)
                    <button type="button"
                            data-portfolio-filter="{{ $chapter['slug'] }}"
                            aria-pressed="false"
                            class="portfolio-filter border-b border-transparent pb-0.5 font-editorial text-xl text-stone italic transition-colors hover:text-ink">
                        + {{ strtolower($chapter['title']) }}
                    </button>
                @endforeach
            </div>
        </section>

        {{-- ============================================================
             CHAPTERS PER KATEGORI
        ============================================================ --}}
        @foreach ($portfolioChapters as $chapter)
            @php $isDark = $chapter['dark']; @endphp
            <section id="portofolio-{{ $chapter['slug'] }}"
                     data-portfolio-section="{{ $chapter['slug'] }}"
                     @class([
                         'scroll-mt-24 transition-all',
                         'bg-charcoal text-cream' => $isDark,
                         'bg-cream text-ink' => ! $isDark,
                     ])>
                <div @class([
                    'mx-auto max-w-7xl px-5 py-20 md:px-10 md:py-28',
                    'border-t border-neutral-300' => ! $isDark && ! $loop->first,
                ])>
                    {{-- Header Bab + Editorial Layout --}}
                    @if (($chapter['layout'] ?? null) === 'editorial-overlap')
                        <div class="grid items-center gap-12 lg:grid-cols-[1.05fr_0.95fr] lg:gap-16">
                            {{-- Kolom Kiri: Dua Foto Portrait Bertumpuk --}}
                            <div class="relative mx-auto w-full max-w-lg">
                                <div class="w-[74%] overflow-hidden bg-neutral-200">
                                    <img src="{{ $chapter['works'][0]['image'] }}"
                                         alt="{{ $chapter['works'][0]['title'] }} - MujaPhotography"
                                         class="aspect-[3/4] w-full rounded-none object-cover"
                                         loading="lazy">
                                </div>
                                <div class="relative z-10 -mt-[58%] ml-auto w-[64%] overflow-hidden bg-neutral-200 shadow-lg">
                                    <img src="{{ $chapter['works'][1]['image'] }}"
                                         alt="{{ $chapter['works'][1]['title'] }} - MujaPhotography"
                                         class="aspect-[3/4] w-full rounded-none object-cover"
                                         loading="lazy">
                                </div>
                            </div>

                            {{-- Kolom Kanan: Judul Serif + Editorial Copy --}}
                            <div class="max-w-md lg:mx-auto">
                                <p class="eyebrow">{{ $chapter['eyebrow'] }}</p>
                                <h2 class="mt-4 font-editorial text-4xl leading-[1.05] font-light tracking-wider text-ink uppercase md:text-5xl">
                                    Celebrating <em class="lowercase">every</em> milestone <em class="lowercase">with</em> grace.
                                </h2>

                                <div class="mt-7 space-y-4 font-body text-sm leading-relaxed text-stone">
                                    <p>
                                        Komposisi, cahaya, dan ekspresi tulus selalu menjadi cara kami memaknai hari kelulusan.
                                        Setiap potret bukan sekadar dokumentasi toga, melainkan penanda perjalanan panjang yang penuh perjuangan.
                                    </p>
                                    <p>
                                        Baik di halaman kampus bersama sahabat maupun di dalam Studio MJ bersama orang tua tercinta,
                                        setiap sesi kami arahkan dengan tenang agar setiap frame terasa personal, rapi, dan abadi.
                                    </p>
                                    <p>
                                        Pilih paket <em class="font-editorial text-base text-ink italic">Only Photo</em> untuk sesi outdoor fleksibel
                                        atau <em class="font-editorial text-base text-ink italic">Photo &amp; Studio</em> untuk potret keluarga yang lebih intim.
                                    </p>
                                </div>

                                <div class="mt-8 flex flex-wrap items-center gap-6">
                                    <a href="{{ $chapter['paketAnchor'] }}"
                                       class="border-b border-ink pb-0.5 font-editorial text-lg text-ink italic transition-colors hover:border-stone hover:text-stone">
                                        {{ $chapter['paketLabel'] }}
                                    </a>
                                    <a href="{{ route('booking', ['paket' => $chapter['paketSlug']]) }}"
                                       class="btn-editorial-solid">
                                        Pesan Sesi
                                    </a>
                                </div>
                            </div>
                        </div>
                    @elseif ($isDark)
                        <div class="text-center">
                            <p class="eyebrow text-neutral-500">{{ $chapter['eyebrow'] }}</p>
                            <h2 class="relative z-10 mt-4 font-editorial text-5xl leading-none font-light tracking-wider uppercase md:text-8xl">
                                {{ $chapter['title'] }} <em class="lowercase">{{ $chapter['italic'] }}</em>
                            </h2>
                        </div>

                        <div class="-mt-5 grid gap-6 sm:grid-cols-2 md:-mt-9 lg:grid-cols-3">
                            @foreach ($chapter['works'] as $work)
                                <figure @class([
                                    'group overflow-hidden border border-neutral-800 bg-neutral-900 p-3',
                                    'lg:mt-14' => $loop->index === 1,
                                ])>
                                    <div class="aspect-[3/4] overflow-hidden bg-neutral-950">
                                        <img src="{{ $work['image'] }}"
                                             alt="{{ $work['title'] }} - MujaPhotography"
                                             class="size-full rounded-none object-cover opacity-90 transition duration-700 group-hover:scale-105 group-hover:opacity-100"
                                             loading="lazy">
                                    </div>
                                    <figcaption class="flex items-end justify-between gap-4 pt-4 pb-1">
                                        <span class="font-editorial text-2xl text-cream italic">{{ $work['title'] }}</span>
                                        <span class="font-body text-[0.6rem] tracking-[0.2em] text-neutral-500 uppercase">{{ $work['caption'] }}</span>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>

                        <div class="mt-14 flex flex-col items-center justify-between gap-6 border-t border-neutral-800 pt-8 md:flex-row">
                            <p class="max-w-xl font-body text-sm leading-relaxed text-neutral-400">
                                {{ $chapter['description'] }}
                            </p>
                            <div class="flex shrink-0 flex-wrap gap-3">
                                <a href="{{ $chapter['paketAnchor'] }}"
                                   class="rounded-none border border-neutral-600 px-5 py-2.5 font-body text-xs tracking-widest text-cream uppercase transition-colors hover:bg-cream hover:text-charcoal">
                                    {{ $chapter['paketLabel'] }}
                                </a>
                                <a href="{{ route('booking', ['paket' => $chapter['paketSlug']]) }}"
                                   class="rounded-none border border-cream bg-cream px-5 py-2.5 font-body text-xs tracking-widest text-charcoal uppercase transition-colors hover:bg-transparent hover:text-cream">
                                    Pesan Sesi
                                </a>
                            </div>
                        </div>
                    @else
                        <div class="flex flex-col items-start justify-between gap-6 md:flex-row md:items-end">
                            <div>
                                <p class="eyebrow">{{ $chapter['eyebrow'] }}</p>
                                <h2 class="mt-4 font-editorial text-4xl font-light tracking-wider uppercase md:text-6xl">
                                    {{ $chapter['title'] }} <em class="lowercase">{{ $chapter['italic'] }}</em>
                                </h2>
                            </div>
                            <p class="max-w-md font-body text-sm leading-relaxed text-stone">
                                {{ $chapter['description'] }}
                            </p>
                        </div>

                        <div class="mt-14 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach ($chapter['works'] as $work)
                                <figure class="group rounded-none border border-neutral-300 bg-cream p-4 transition-colors duration-300 hover:border-neutral-800">
                                    <div class="aspect-[4/5] overflow-hidden bg-neutral-200">
                                        <img src="{{ $work['image'] }}"
                                             alt="{{ $work['title'] }} - MujaPhotography"
                                             class="size-full rounded-none object-cover transition-transform duration-700 group-hover:scale-105"
                                             loading="lazy">
                                    </div>
                                    <figcaption class="flex items-end justify-between gap-4 pt-5 pb-1">
                                        <span class="font-editorial text-2xl text-ink italic">{{ $work['title'] }}</span>
                                        <span class="font-body text-[0.6rem] tracking-[0.2em] text-stone uppercase">{{ $work['caption'] }}</span>
                                    </figcaption>
                                </figure>
                            @endforeach
                        </div>

                        <div class="mt-10 flex flex-wrap items-center justify-end gap-3">
                            <a href="{{ $chapter['paketAnchor'] }}" class="btn-editorial">
                                {{ $chapter['paketLabel'] }}
                            </a>
                            <a href="{{ route('booking', ['paket' => $chapter['paketSlug']]) }}" class="btn-editorial-solid">
                                Pesan Sesi
                            </a>
                        </div>
                    @endif
                </div>
            </section>
        @endforeach
    </main>

    @include('partials.site-footer')
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const buttons = document.querySelectorAll('[data-portfolio-filter]');
            const sections = document.querySelectorAll('[data-portfolio-section]');

            buttons.forEach(function (button) {
                button.addEventListener('click', function () {
                    const selected = button.dataset.portfolioFilter;

                    buttons.forEach(function (other) {
                        const isActive = other === button;
                        other.classList.toggle('border-ink', isActive);
                        other.classList.toggle('text-ink', isActive);
                        other.classList.toggle('border-transparent', !isActive);
                        other.classList.toggle('text-stone', !isActive);
                        other.setAttribute('aria-pressed', String(isActive));
                    });

                    sections.forEach(function (section) {
                        const match = selected === 'all' || section.dataset.portfolioSection === selected;
                        section.classList.toggle('hidden', !match);
                    });
                });
            });
        });
    </script>
@endpush

