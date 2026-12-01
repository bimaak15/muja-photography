@extends('layouts.app')

@section('title', 'Form Pemesanan Paket')
@section('meta_description', 'Formulir pemesanan paket fotografi MujaPhotography. Lengkapi data diri, pilih jadwal sesi, dan lanjutkan ke pembayaran aman lewat Midtrans.')

@section('content')
    @include('partials.site-header')

    <main class="overflow-x-hidden">
        <section class="mx-auto max-w-7xl px-5 py-14 md:px-10 md:py-20">
            <!-- Header -->
            <div class="mx-auto max-w-2xl text-center">
                <p class="eyebrow">Reservasi Sesi</p>
                <h1 class="mt-4 font-editorial text-4xl font-light tracking-wider text-ink uppercase md:text-6xl">
                    Lengkapi Data <em class="lowercase">Pemesanan</em>
                </h1>
                <div class="mx-auto mt-6 h-px w-16 bg-neutral-400"></div>
                <p class="mt-6 font-body text-sm leading-relaxed text-stone">
                    Isi informasi diri dan jadwal acara Anda di bawah ini. Setelah itu Anda akan langsung diarahkan ke halaman pembayaran Midtrans.
                </p>
            </div>

            @if ($errors->any())
                <div class="mx-auto mt-10 max-w-5xl rounded-none border border-red-800/40 bg-red-50 px-6 py-5 text-sm text-red-900">
                    <strong class="font-medium">Mohon periksa kembali isian Anda:</strong>
                    <ul class="mt-2 list-disc pl-5 text-xs leading-relaxed">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('booking.store') }}" class="mt-14 grid items-start gap-10 lg:grid-cols-[1.35fr_0.95fr]">
                @csrf

                <!-- Form Data Pemesan & Jadwal -->
                <div class="rounded-none border border-neutral-300 bg-cream p-6 sm:p-10">
                    <div class="border-b border-neutral-300 pb-4">
                        <h2 class="font-editorial text-2xl font-normal text-ink md:text-3xl">1. Pilih Paket &amp; Jadwal</h2>
                    </div>

                    <div class="mt-6">
                        <label for="package_id" class="field-label">Paket Fotografi *</label>
                        <select id="package_id" name="package_id" required class="field-line cursor-pointer">
                            @foreach ($packages as $pkg)
                                <option value="{{ $pkg->id }}"
                                        data-price="{{ $pkg->price }}"
                                        data-dp="{{ $pkg->deposit_percentage }}"
                                        data-name="{{ $pkg->name }}"
                                        data-category="{{ $pkg->category }}"
                                        data-features="{{ json_encode($pkg->features ?? []) }}"
                                        @selected(old('package_id', $selectedPackage?->id) == $pkg->id)>
                                    {{ $pkg->name }} - Rp {{ number_format($pkg->price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mt-7 grid gap-7 sm:grid-cols-2">
                        <div>
                            <label for="session_date" class="field-label">Tanggal Acara / Sesi *</label>
                            <input id="session_date"
                                   type="date"
                                   name="session_date"
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ old('session_date') }}"
                                   required
                                   class="field-line">
                        </div>
                        <div>
                            <label for="start_time" class="field-label">Jam Mulai *</label>
                            <input id="start_time"
                                   type="time"
                                   name="start_time"
                                   value="{{ old('start_time', '09:00') }}"
                                   required
                                   class="field-line">
                        </div>
                    </div>

                    <div class="mt-12 border-b border-neutral-300 pb-4">
                        <h2 class="font-editorial text-2xl font-normal text-ink md:text-3xl">2. Data Diri Pemesan</h2>
                    </div>

                    <div class="mt-6 grid gap-7 sm:grid-cols-2">
                        <div>
                            <label for="name" class="field-label">Nama Lengkap *</label>
                            <input id="name"
                                   type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   placeholder="Nama sesuai KTP / panggilan"
                                   class="field-line">
                        </div>
                        <div>
                            <label for="phone" class="field-label">No. WhatsApp / Telepon *</label>
                            <input id="phone"
                                   type="tel"
                                   name="phone"
                                   value="{{ old('phone') }}"
                                   required
                                   placeholder="08xxxxxxxxxx"
                                   class="field-line">
                        </div>
                    </div>

                    <div class="mt-7 grid gap-7 sm:grid-cols-2">
                        <div>
                            <label for="email" class="field-label">Alamat Email *</label>
                            <input id="email"
                                   type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   required
                                   placeholder="email@contoh.com"
                                   class="field-line">
                        </div>
                        <div>
                            <label for="instagram" class="field-label">Instagram (Opsional)</label>
                            <input id="instagram"
                                   type="text"
                                   name="instagram"
                                   value="{{ old('instagram') }}"
                                   placeholder="@username"
                                   class="field-line">
                        </div>
                    </div>

                    <div class="mt-7">
                        <label for="address" class="field-label">Alamat Lengkap / Lokasi Acara *</label>
                        <textarea id="address"
                                  name="address"
                                  rows="3"
                                  required
                                  placeholder="Tuliskan alamat lengkap rumah atau nama gedung lokasi pemotretan"
                                  class="field-line resize-y">{{ old('address') }}</textarea>
                    </div>

                    <div class="mt-7">
                        <label for="notes" class="field-label">Catatan Tambahan (Opsional)</label>
                        <textarea id="notes"
                                  name="notes"
                                  rows="2"
                                  placeholder="Contoh: konsep foto, warna busana, atau request khusus"
                                  class="field-line resize-y">{{ old('notes') }}</textarea>
                    </div>

                    <div class="mt-12 border-b border-neutral-300 pb-4">
                        <h2 class="font-editorial text-2xl font-normal text-ink md:text-3xl">3. Opsi Pembayaran</h2>
                    </div>

                    <div class="mt-6 grid gap-4 sm:grid-cols-2">
                        <label class="flex cursor-pointer items-start gap-3.5 rounded-none border border-neutral-300 p-4 transition-colors has-[:checked]:border-ink has-[:checked]:bg-neutral-100">
                            <input type="radio"
                                   name="payment_type"
                                   value="deposit"
                                   class="mt-1 accent-ink"
                                   @checked(old('payment_type', 'deposit') === 'deposit')>
                            <div>
                                <span class="block font-body text-xs font-medium tracking-wider text-ink uppercase">Down Payment (DP 30%)</span>
                                <span class="mt-1 block font-body text-xs leading-relaxed text-stone">Kunci tanggal terlebih dahulu, sisa dibayar saat hari H.</span>
                            </div>
                        </label>

                        <label class="flex cursor-pointer items-start gap-3.5 rounded-none border border-neutral-300 p-4 transition-colors has-[:checked]:border-ink has-[:checked]:bg-neutral-100">
                            <input type="radio"
                                   name="payment_type"
                                   value="full"
                                   class="mt-1 accent-ink"
                                   @checked(old('payment_type') === 'full')>
                            <div>
                                <span class="block font-body text-xs font-medium tracking-wider text-ink uppercase">Bayar Lunas (100%)</span>
                                <span class="mt-1 block font-body text-xs leading-relaxed text-stone">Langsung selesaikan seluruh tagihan paket sekarang.</span>
                            </div>
                        </label>
                    </div>
                </div>

                <!-- Ringkasan Paket & Tagihan -->
                <aside class="rounded-none border border-neutral-800 bg-charcoal p-6 text-cream sm:p-10 lg:sticky lg:top-28">
                    <p class="eyebrow text-neutral-500">Ringkasan Pesanan</p>
                    <h3 id="summary-name" class="mt-3 font-editorial text-3xl font-normal italic">
                        {{ $selectedPackage?->name ?? 'Pilih Paket' }}
                    </h3>
                    <p id="summary-category" class="mt-1 font-body text-[0.65rem] tracking-[0.2em] text-neutral-400 uppercase">
                        {{ $selectedPackage?->category ?? '' }}
                    </p>

                    <ul id="summary-features" class="mt-6 space-y-2.5 border-y border-neutral-800 py-6 font-body text-xs leading-relaxed text-neutral-300">
                        @foreach (($selectedPackage?->features ?? []) as $feat)
                            <li>{{ $feat }}</li>
                        @endforeach
                    </ul>

                    <div class="mt-6 space-y-3 font-body text-xs">
                        <div class="flex items-center justify-between text-neutral-400">
                            <span>Harga Paket</span>
                            <span id="summary-total" class="text-cream">Rp {{ number_format($selectedPackage?->price ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div class="flex items-center justify-between text-neutral-400">
                            <span>Jenis Pembayaran</span>
                            <span id="summary-type" class="text-cream">DP (30%)</span>
                        </div>
                        <div class="flex items-baseline justify-between border-t border-neutral-800 pt-4">
                            <span class="font-body text-[0.65rem] tracking-[0.2em] text-neutral-400 uppercase">Tagihan Sekarang</span>
                            <span id="summary-pay-now" class="font-editorial text-3xl font-light text-cream">
                                Rp {{ number_format((int) round(($selectedPackage?->price ?? 0) * 0.3), 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    <button type="submit"
                            class="mt-8 w-full rounded-none border border-cream bg-cream px-6 py-3.5 font-body text-xs tracking-widest text-charcoal uppercase transition-colors duration-300 hover:bg-transparent hover:text-cream">
                        Lanjutkan ke Pembayaran
                    </button>

                    <p class="mt-5 text-center font-body text-[0.7rem] leading-relaxed text-neutral-500">
                        Pembayaran aman melalui Midtrans (QRIS, Transfer Bank Virtual Account, GoPay, OVO, Kartu Kredit).
                    </p>
                </aside>
            </form>
        </section>
    </main>

    @include('partials.site-footer')
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const selectEl = document.getElementById('package_id');
        const radios = document.querySelectorAll('input[name="payment_type"]');
        const summaryName = document.getElementById('summary-name');
        const summaryCategory = document.getElementById('summary-category');
        const summaryFeatures = document.getElementById('summary-features');
        const summaryTotal = document.getElementById('summary-total');
        const summaryType = document.getElementById('summary-type');
        const summaryPayNow = document.getElementById('summary-pay-now');

        function formatRupiah(num) {
            return 'Rp ' + Number(num).toLocaleString('id-ID');
        }

        function updateSummary() {
            const opt = selectEl.options[selectEl.selectedIndex];
            if (!opt) return;

            const price = parseInt(opt.dataset.price || '0', 10);
            const dpPct = parseInt(opt.dataset.dp || '30', 10);
            const features = JSON.parse(opt.dataset.features || '[]');
            const selectedPayType = document.querySelector('input[name="payment_type"]:checked')?.value || 'deposit';

            summaryName.textContent = opt.dataset.name || '';
            summaryCategory.textContent = opt.dataset.category || '';
            summaryTotal.textContent = formatRupiah(price);

            summaryFeatures.innerHTML = '';
            features.forEach(function (f) {
                const li = document.createElement('li');
                li.textContent = f;
                summaryFeatures.appendChild(li);
            });

            if (selectedPayType === 'deposit') {
                summaryType.textContent = 'DP (' + dpPct + '%)';
                summaryPayNow.textContent = formatRupiah(Math.round(price * (dpPct / 100)));
            } else {
                summaryType.textContent = 'Bayar Lunas (100%)';
                summaryPayNow.textContent = formatRupiah(price);
            }
        }

        selectEl.addEventListener('change', updateSummary);
        radios.forEach(function (r) {
            r.addEventListener('change', updateSummary);
        });
        updateSummary();
    });
</script>
@endpush
