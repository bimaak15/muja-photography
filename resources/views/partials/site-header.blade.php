{{-- ============================================================
     HEADER / NAVBAR - Luxury Editorial Boxed Minimalist
============================================================ --}}
@php
    $navLinks = [
        ['label' => 'Packages', 'href' => route('paket')],
        ['label' => 'Portfolio', 'href' => route('home').'#portofolio-preview'],
        ['label' => 'About', 'href' => route('home').'#tentang-kami'],
        ['label' => 'Track Order', 'href' => route('status')],
    ];
@endphp

<header id="site-header" class="sticky top-0 z-50 bg-cream/90 px-4 pt-3 backdrop-blur-sm md:px-10 md:pt-4">
    <div class="mx-auto max-w-7xl border border-neutral-300 bg-[#F4EFE8]/95">
        <div class="grid h-16 grid-cols-[1fr_auto_1fr] items-center gap-4 px-4 md:h-20 md:px-8">
            {{-- Menu kiri --}}
            <nav class="flex items-center" aria-label="Navigasi utama">
                <button type="button"
                        id="nav-toggle"
                        class="inline-flex size-9 items-center justify-center rounded-none border border-neutral-300 bg-cream/60 text-ink lg:hidden"
                        aria-controls="mobile-nav"
                        aria-expanded="false"
                        aria-label="Buka menu">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                        <path stroke-linecap="square" d="M3 7h18M3 12h18M3 17h18" />
                    </svg>
                </button>

                <ul class="hidden items-center gap-7 lg:flex">
                    @foreach ($navLinks as $link)
                        <li>
                            <a href="{{ $link['href'] }}"
                               class="font-body text-[0.65rem] font-medium tracking-[0.22em] text-ink uppercase transition-colors hover:text-stone">
                                {{ $link['label'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            </nav>

            {{-- Logo tengah --}}
            <a href="{{ route('home') }}" class="flex items-center justify-center">
                <img src="{{ asset('img/logo-muja.webp') }}"
                     alt="Muja Photography"
                     class="h-11 w-auto object-contain md:h-13">
            </a>

            {{-- Ikon sosial & Book Now kanan --}}
            <div class="flex items-center justify-end gap-4 md:gap-5">
                <a href="https://www.instagram.com/muja_photography_/"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="Instagram Muja Photography"
                   class="hidden text-ink transition-colors hover:text-stone sm:inline-flex">
                    <svg xmlns="http://www.w3.org/2000/svg" class="size-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="square" stroke-linejoin="miter">
                        <rect width="20" height="20" x="2" y="2" />
                        <circle cx="12" cy="12" r="4" />
                        <line x1="17.5" x2="17.51" y1="6.5" y2="6.5" />
                    </svg>
                </a>

                <a href="{{ route('booking') }}"
                   class="border-b border-neutral-800 pb-0.5 font-editorial text-base text-ink italic transition-colors hover:border-stone hover:text-stone md:text-lg">
                    Book Now
                </a>
            </div>
        </div>

        {{-- Menu mobile --}}
        <div id="mobile-nav" class="hidden border-t border-neutral-300 bg-[#F4EFE8] lg:hidden">
            <ul class="divide-y divide-neutral-300 px-5">
                @foreach ($navLinks as $link)
                    <li>
                        <a href="{{ $link['href'] }}"
                           class="flex items-center justify-between py-4 font-editorial text-2xl text-ink italic">
                            <span>{{ $link['label'] }}</span>
                            <span class="font-body text-xs not-italic text-stone">0{{ $loop->iteration }}</span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</header>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const toggle = document.getElementById('nav-toggle');
            const panel = document.getElementById('mobile-nav');

            if (!toggle || !panel) {
                return;
            }

            toggle.addEventListener('click', function () {
                const isOpen = !panel.classList.contains('hidden');
                panel.classList.toggle('hidden', isOpen);
                toggle.setAttribute('aria-expanded', String(!isOpen));
            });
        });
    </script>
@endpush
