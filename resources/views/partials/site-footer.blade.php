{{-- ============================================================
     FLOATING WHATSAPP BUTTON
     Muncul di semua halaman publik. Pesan template diisi lewat parameter URL wa.me.
============================================================ --}}
@php
    $waMessage = urlencode('Halo Muja Photography, saya ingin konsultasi mengenai sesi foto. Bisa bantu saya?');
    $waNumber = '6281234567890'; // Ganti dengan nomor WA resmi Muja Photography
    $waUrl = "https://wa.me/{$waNumber}?text={$waMessage}";
@endphp

<a href="{{ $waUrl }}"
   target="_blank"
   rel="noopener noreferrer"
   aria-label="Chat via WhatsApp"
   class="group fixed right-5 bottom-5 z-40 flex items-center gap-3 md:right-8 md:bottom-8">
    <span class="hidden rounded-none border border-neutral-300 bg-cream px-3 py-2 font-body text-[0.65rem] tracking-[0.2em] text-ink uppercase opacity-0 transition-opacity duration-300 group-hover:opacity-100 md:block">
        Chat WhatsApp
    </span>
    <span class="flex size-12 items-center justify-center rounded-none border border-ink bg-ink transition-colors duration-300 group-hover:bg-cream md:size-14">
        <img src="{{ asset('whatsapp-logo.webp') }}" alt="WhatsApp" width="28" height="28" class="size-6 md:size-7">
    </span>
</a>

{{-- ============================================================
     FOOTER
============================================================ --}}
<footer id="site-footer" class="bg-charcoal text-cream">
    {{-- Banner CTA dengan Kolase Foto Memanjang --}}
    @php
        $footerCollage = [
            'img/hero/mjp_2866.webp',
            'SCRL_0044.webp',
            'img/hero/mjp_2599.webp',
            'SCRL_0052.webp',
            'gradu1.webp',
            'SCRL_0046.webp',
        ];
    @endphp
    <div class="relative overflow-hidden border-b border-neutral-800">
        <div class="pointer-events-none absolute inset-0 overflow-hidden opacity-30" aria-hidden="true">
            <div class="animate-collage-left h-full">
                @foreach ([1, 2] as $pass)
                    @foreach ($footerCollage as $photo)
                        <div class="h-full w-44 shrink-0 overflow-hidden sm:w-56 md:w-64">
                            <img src="{{ asset($photo) }}" alt="" class="size-full object-cover grayscale-[25%]">
                        </div>
                    @endforeach
                @endforeach
            </div>
        </div>
        <div class="pointer-events-none absolute inset-0 bg-gradient-to-b from-charcoal/55 via-charcoal/45 to-charcoal/85" aria-hidden="true"></div>

        <div class="relative z-10 mx-auto max-w-7xl px-5 py-20 text-center md:px-10 md:py-24">
            <p class="eyebrow text-neutral-400">Let's create something timeless</p>
            <h2 class="mt-5 font-editorial text-4xl font-light tracking-wider uppercase md:text-6xl">
                Your story, <em class="lowercase">beautifully</em> told
            </h2>
            <a href="{{ route('booking') }}"
               class="mt-8 inline-flex rounded-none border border-neutral-400/70 bg-charcoal/50 px-6 py-3 font-body text-xs tracking-widest text-cream uppercase backdrop-blur-[2px] transition-colors duration-300 hover:bg-cream hover:text-charcoal">
                Book Your Session
            </a>
        </div>
    </div>

    <div class="mx-auto max-w-7xl px-5 pt-14 pb-10 md:px-10">
        <div class="grid gap-10 pb-14 sm:grid-cols-2 lg:grid-cols-4">
            <div>
                <a href="{{ route('home') }}" class="inline-block">
                    <img src="{{ asset('img/logo-muja.webp') }}"
                         alt="Muja Photography"
                         class="h-16 w-auto object-contain">
                </a>
                <p class="mt-5 max-w-xs font-body text-sm leading-relaxed text-neutral-400">
                    Jasa fotografi profesional untuk wedding, pre-wedding, sesi personal,
                    dan peliputan acara publik di Surabaya.
                </p>
            </div>

            <div>
                <p class="eyebrow text-neutral-500">Navigasi</p>
                <ul class="mt-5 space-y-3 font-body text-sm text-neutral-300">
                    <li><a href="{{ route('home') }}" class="hover:text-cream">Beranda</a></li>
                    <li><a href="{{ route('portofolio') }}" class="hover:text-cream">Portofolio</a></li>
                    <li><a href="{{ route('paket') }}" class="hover:text-cream">Paket &amp; Harga</a></li>
                </ul>
            </div>

            <div>
                <p class="eyebrow text-neutral-500">Layanan</p>
                <ul class="mt-5 space-y-3 font-body text-sm text-neutral-300">
                    <li><a href="{{ route('booking') }}" class="hover:text-cream">Booking Sesi</a></li>
                    <li><a href="{{ route('status') }}" class="hover:text-cream">Cek Status</a></li>
                    <li><a href="{{ $waUrl }}" target="_blank" rel="noopener" class="hover:text-cream">Konsultasi</a></li>
                </ul>
            </div>

            <div>
                <p class="eyebrow text-neutral-500">Kontak</p>
                <ul class="mt-5 space-y-3 font-body text-sm text-neutral-300">
                    <li><a href="https://www.instagram.com/muja_photography_/" target="_blank" rel="noopener" class="hover:text-cream">Instagram</a></li>
                    <li><a href="{{ $waUrl }}" target="_blank" rel="noopener" class="hover:text-cream">WhatsApp</a></li>
                    <li class="text-neutral-500">Surabaya, Indonesia</li>
                </ul>
            </div>
        </div>

        <div class="flex flex-col items-center justify-between gap-4 border-t border-neutral-800 pt-8 font-body text-xs text-neutral-500 sm:flex-row">
            <p>&copy; {{ date('Y') }} Muja Photography. All rights reserved.</p>
            <p class="font-editorial text-sm italic">Every moment, beautifully kept.</p>
        </div>
    </div>
</footer>
