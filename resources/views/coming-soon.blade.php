@extends('layouts.app')

@section('title', 'Segera Hadir')
@section('meta_description', 'Halaman ini sedang dalam tahap pengembangan. Pantau terus MujaPhotography.')

@section('content')
    @include('partials.site-header')

    <main class="grid min-h-[70vh] place-items-center px-5 py-20 text-center">
        <div class="max-w-md">
            <p class="eyebrow">Coming Soon</p>
            <h1 class="mt-4 font-editorial text-4xl font-light tracking-wider text-ink uppercase md:text-5xl">
                Segera <em class="lowercase">Hadir</em>
            </h1>
            <p class="mt-4 font-body text-sm leading-relaxed text-stone">
                Halaman ini sedang kami siapkan untuk pengalaman terbaik Anda.
            </p>
            <a href="{{ route('home') }}" class="btn-editorial mt-8">
                ← Kembali ke Beranda
            </a>
        </div>
    </main>

    @include('partials.site-footer')
@endsection
