@extends('layouts.admin')

@section('title', 'Customer')

@section('content')
<div x-data="{
    createModalOpen: false,
    detailModalOpen: false,
    editModalOpen: false,
    selectedCustomer: null,
    editForm: {
        id: null,
        name: '',
        email: '',
        phone: '',
        instagram: '',
        address: '',
        notes: ''
    },
    openDetail(customer) {
        this.selectedCustomer = customer;
        this.detailModalOpen = true;
    },
    openEdit(customer) {
        this.editForm = {
            id: customer.id,
            name: customer.name || '',
            email: customer.email || '',
            phone: customer.phone || '',
            instagram: customer.instagram || '',
            address: customer.address || '',
            notes: customer.notes || ''
        };
        this.editModalOpen = true;
    }
}" class="space-y-6 max-w-7xl mx-auto">

    <!-- Flash Messages -->
    @if (session('success'))
        <div class="flex items-center gap-3 p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-400 text-sm">
            <i data-lucide="check-circle" class="w-5 h-5 flex-shrink-0 text-emerald-400"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div class="p-4 rounded-xl bg-red-500/10 border border-red-500/30 text-red-400 text-sm space-y-1">
            <div class="flex items-center gap-2 font-semibold">
                <i data-lucide="alert-triangle" class="w-4 h-4"></i>
                <span>Gagal menyimpan data pelanggan:</span>
            </div>
            <ul class="list-disc list-inside pl-2 space-y-0.5 text-xs text-red-300">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Header & Action -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-white tracking-tight">Customer</h1>
            <p class="text-xs text-admin-muted mt-0.5">Kelola data pelanggan yang pernah melakukan booking paket.</p>
        </div>
        <div class="flex items-center gap-3">
            <button type="button" @click="createModalOpen = true" class="btn-admin-gold">
                <i data-lucide="user-plus" class="w-4 h-4"></i>
                <span>Tambah Customer</span>
            </button>
        </div>
    </div>

    <!-- Main Table Container -->
    <div class="bg-admin-card border border-admin rounded-xl p-6">

        <!-- Search Bar Inside Table Box -->
        <form method="GET" action="{{ route('admin.customer') }}" class="mb-5 flex flex-col sm:flex-row sm:items-center gap-3 justify-between">
            <input type="hidden" name="per_page" value="{{ $perPage }}">
            <div class="relative max-w-md w-full">
                <i data-lucide="search" class="w-4 h-4 text-admin-dim absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="text"
                       name="q"
                       value="{{ $search }}"
                       placeholder="Cari nama, email, telepon, atau Instagram..."
                       class="admin-input pl-10 text-xs py-2 bg-[#17171a] rounded-lg">
            </div>
            <div class="flex items-center gap-2">
                <button type="submit" class="px-3.5 py-2 rounded-lg border border-admin text-xs text-white hover:border-admin-gold transition-colors">
                    Cari
                </button>
                @if ($search !== '')
                    <a href="{{ route('admin.customer', ['per_page' => $perPage]) }}" class="px-3 py-2 text-xs text-admin-muted hover:text-white">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        <!-- Customer Table -->
        <div class="overflow-x-auto custom-scrollbar">
            <table class="w-full text-left text-xs">
                <thead>
                    <tr class="text-admin-dim border-b border-admin-subtle">
                        <th class="pb-3.5 font-medium">Nama</th>
                        <th class="pb-3.5 font-medium">Email</th>
                        <th class="pb-3.5 font-medium">Telepon</th>
                        <th class="pb-3.5 font-medium text-center">Total Booking</th>
                        <th class="pb-3.5 font-medium">Terakhir Booking</th>
                        <th class="pb-3.5 font-medium text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-admin-subtle/70">
                    @forelse ($customers as $customer)
                        @php
                            $lastBookingDate = $customer->bookings_max_session_date
                                ? \Carbon\Carbon::parse($customer->bookings_max_session_date)->translatedFormat('d M Y')
                                : $customer->created_at->translatedFormat('d M Y');

                            $customerPayload = [
                                'id' => $customer->id,
                                'name' => $customer->name,
                                'email' => $customer->email,
                                'phone' => $customer->phone,
                                'instagram' => $customer->instagram,
                                'address' => $customer->address,
                                'notes' => $customer->notes,
                                'bookings_count' => $customer->bookings_count,
                                'bookings' => $customer->bookings->map(fn ($booking) => [
                                    'booking_code' => $booking->booking_code,
                                    'package_name' => $booking->package?->name ?? 'Paket Studio',
                                    'session_date' => $booking->session_date->translatedFormat('d M Y'),
                                    'start_time' => $booking->start_time,
                                    'status' => $booking->status,
                                ])->values()->all(),
                            ];
                        @endphp
                        <tr class="hover:bg-white/[0.02] transition-colors group">
                            <td class="py-4 font-semibold text-white">
                                {{ $customer->name }}
                                @if ($customer->instagram)
                                    <div class="text-[0.68rem] text-admin-dim font-normal">{{ $customer->instagram }}</div>
                                @endif
                            </td>
                            <td class="py-4 text-admin-muted">{{ $customer->email ?: '-' }}</td>
                            <td class="py-4 text-admin-muted font-mono">{{ $customer->phone }}</td>
                            <td class="py-4 text-center font-semibold text-admin-gold">{{ $customer->bookings_count }}</td>
                            <td class="py-4 text-admin-dim">{{ $lastBookingDate }}</td>
                            <td class="py-4 text-right">
                                <div class="inline-flex items-center gap-2 text-admin-dim group-hover:text-admin-muted">
                                    <button type="button"
                                            @click='openDetail(@json($customerPayload))'
                                            title="Lihat detail"
                                            class="hover:text-white p-1">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    </button>
                                    <button type="button"
                                            @click='openEdit(@json($customerPayload))'
                                            title="Edit pelanggan"
                                            class="hover:text-admin-gold p-1">
                                        <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                                    </button>
                                    <form action="{{ route('admin.customer.destroy', $customer) }}" method="POST"
                                          onsubmit="return confirm('Hapus data pelanggan {{ addslashes($customer->name) }}? Semua booking terkait juga akan terhapus.');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus pelanggan" class="hover:text-red-400 p-1">
                                            <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-admin-muted">
                                @if ($search !== '')
                                    Tidak ditemukan pelanggan dengan kata kunci "{{ $search }}".
                                @else
                                    Belum ada data pelanggan. Data akan muncul otomatis saat customer mengisi form booking paket.
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-5 border-t border-admin-subtle mt-4 text-xs text-admin-muted">
            <form method="GET" action="{{ route('admin.customer') }}" class="flex items-center gap-2">
                <input type="hidden" name="q" value="{{ $search }}">
                <span>Show</span>
                <select name="per_page" onchange="this.form.submit()" class="bg-[#17171a] border border-admin rounded px-2 py-1 text-white text-xs">
                    @foreach ([5, 10, 25] as $option)
                        <option value="{{ $option }}" @selected($perPage === $option)>{{ $option }} items</option>
                    @endforeach
                </select>
                <span class="text-admin-dim ml-2">
                    Menampilkan {{ $customers->firstItem() ?? 0 }}-{{ $customers->lastItem() ?? 0 }} dari {{ $customers->total() }} pelanggan
                </span>
            </form>

            @if ($customers->hasPages())
                <div class="flex items-center gap-1.5">
                    @if ($customers->onFirstPage())
                        <span class="w-6 h-6 rounded flex items-center justify-center border border-admin text-admin-dim opacity-40">&lt;</span>
                    @else
                        <a href="{{ $customers->previousPageUrl() }}" class="w-6 h-6 rounded flex items-center justify-center border border-admin text-admin-muted hover:text-white">&lt;</a>
                    @endif

                    @foreach ($customers->getUrlRange(1, $customers->lastPage()) as $page => $url)
                        @if ($page == $customers->currentPage())
                            <span class="w-6 h-6 rounded flex items-center justify-center bg-admin-gold text-[#0d0d0d] font-bold">{{ $page }}</span>
                        @else
                            <a href="{{ $url }}" class="w-6 h-6 rounded flex items-center justify-center border border-admin text-admin-muted hover:text-white">{{ $page }}</a>
                        @endif
                    @endforeach

                    @if ($customers->hasMorePages())
                        <a href="{{ $customers->nextPageUrl() }}" class="w-6 h-6 rounded flex items-center justify-center border border-admin text-admin-muted hover:text-white">&gt;</a>
                    @else
                        <span class="w-6 h-6 rounded flex items-center justify-center border border-admin text-admin-dim opacity-40">&gt;</span>
                    @endif
                </div>
            @endif
        </div>
    </div>

    <!-- Total Pelanggan Wave Chart Card -->
    <div class="bg-admin-card border border-admin rounded-xl p-6 relative overflow-hidden flex flex-col justify-between">
        <div class="relative z-10 mb-4">
            <div class="flex items-center gap-2 text-admin-muted text-xs mb-1">
                <i data-lucide="users" class="w-4 h-4 text-admin-gold"></i>
                <span class="font-medium">Total Pelanggan</span>
            </div>
            <div class="flex items-baseline gap-3">
                <h3 class="text-3xl font-bold text-white tracking-tight">{{ $totalCustomers }}</h3>
                <span class="text-xs text-admin-green font-medium">+{{ $newCustomersThisWeek }} baru dalam 7 hari terakhir</span>
            </div>
        </div>

        <!-- Ambient Golden Mountain Wave Graph -->
        <div class="h-28 w-full relative -mb-2">
            <svg class="w-full h-full overflow-hidden" viewBox="0 0 700 120" preserveAspectRatio="none">
                <defs>
                    <linearGradient id="waveGoldGradient" x1="0" y1="0" x2="0" y2="1">
                        <stop offset="0%" stop-color="#c9a96e" stop-opacity="0.6" />
                        <stop offset="50%" stop-color="#9a783e" stop-opacity="0.3" />
                        <stop offset="100%" stop-color="#141415" stop-opacity="0.0" />
                    </linearGradient>
                </defs>
                <path d="M 0,100
                         C 120,40 160,110 260,85
                         C 340,65 390,95 480,45
                         C 570,-5 640,60 700,20
                         L 700,120 L 0,120 Z"
                      fill="url(#waveGoldGradient)" />
                <path d="M 0,100
                         C 120,40 160,110 260,85
                         C 340,65 390,95 480,45
                         C 570,-5 640,60 700,20"
                      fill="none" stroke="#e5c384" stroke-width="2" />
            </svg>
        </div>
    </div>

    <!-- Modal: Detail Customer -->
    <div x-show="detailModalOpen" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4"
         @click.self="detailModalOpen = false">
        <div class="bg-admin-card border border-admin rounded-xl max-w-lg w-full p-6 space-y-4">
            <div class="flex items-center justify-between border-b border-admin-subtle pb-3">
                <h3 class="text-base font-semibold text-white">Detail Pelanggan</h3>
                <button type="button" @click="detailModalOpen = false" class="text-admin-dim hover:text-white">&times;</button>
            </div>
            <template x-if="selectedCustomer">
                <div class="space-y-4 text-xs">
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <div class="text-admin-dim">Nama</div>
                            <div class="text-white font-semibold mt-0.5" x-text="selectedCustomer.name"></div>
                        </div>
                        <div>
                            <div class="text-admin-dim">Telepon / WhatsApp</div>
                            <div class="text-white font-mono mt-0.5" x-text="selectedCustomer.phone"></div>
                        </div>
                        <div>
                            <div class="text-admin-dim">Email</div>
                            <div class="text-admin-muted mt-0.5" x-text="selectedCustomer.email || '-'"></div>
                        </div>
                        <div>
                            <div class="text-admin-dim">Instagram</div>
                            <div class="text-admin-muted mt-0.5" x-text="selectedCustomer.instagram || '-'"></div>
                        </div>
                    </div>
                    <div>
                        <div class="text-admin-dim">Alamat</div>
                        <div class="text-admin-muted mt-0.5" x-text="selectedCustomer.address || '-'"></div>
                    </div>
                    <div x-show="selectedCustomer.notes">
                        <div class="text-admin-dim">Catatan</div>
                        <div class="text-admin-muted mt-0.5" x-text="selectedCustomer.notes"></div>
                    </div>
                    <div>
                        <div class="text-admin-dim mb-2">Riwayat Booking Terbaru (<span x-text="selectedCustomer.bookings_count"></span>)</div>
                        <div class="space-y-2 max-h-44 overflow-y-auto custom-scrollbar">
                            <template x-if="selectedCustomer.bookings.length === 0">
                                <div class="text-admin-dim italic">Belum ada riwayat booking.</div>
                            </template>
                            <template x-for="b in selectedCustomer.bookings" :key="b.booking_code">
                                <div class="flex items-center justify-between bg-[#17171a] border border-admin-subtle rounded-lg px-3 py-2">
                                    <div>
                                        <div class="text-admin-gold font-semibold" x-text="b.booking_code"></div>
                                        <div class="text-admin-muted" x-text="b.package_name"></div>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-white" x-text="b.session_date + ' · ' + b.start_time"></div>
                                        <div class="text-[0.68rem] text-admin-dim uppercase" x-text="b.status"></div>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <!-- Modal: Tambah Customer -->
    <div x-show="createModalOpen" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4"
         @click.self="createModalOpen = false">
        <div class="bg-admin-card border border-admin rounded-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between border-b border-admin-subtle pb-3 mb-4">
                <h3 class="text-base font-semibold text-white">Tambah Customer</h3>
                <button type="button" @click="createModalOpen = false" class="text-admin-dim hover:text-white">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.customer.store') }}" class="space-y-3 text-xs">
                @csrf
                <div>
                    <label class="block text-admin-muted mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" required class="admin-input py-2 bg-[#17171a] rounded-lg">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-admin-muted mb-1">No. Telepon / WA *</label>
                        <input type="text" name="phone" required class="admin-input py-2 bg-[#17171a] rounded-lg">
                    </div>
                    <div>
                        <label class="block text-admin-muted mb-1">Email</label>
                        <input type="email" name="email" class="admin-input py-2 bg-[#17171a] rounded-lg">
                    </div>
                </div>
                <div>
                    <label class="block text-admin-muted mb-1">Instagram</label>
                    <input type="text" name="instagram" placeholder="@username" class="admin-input py-2 bg-[#17171a] rounded-lg">
                </div>
                <div>
                    <label class="block text-admin-muted mb-1">Alamat</label>
                    <textarea name="address" rows="2" class="admin-input py-2 bg-[#17171a] rounded-lg"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="createModalOpen = false" class="px-4 py-2 rounded-lg border border-admin text-admin-muted hover:text-white">Batal</button>
                    <button type="submit" class="btn-admin-gold">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal: Edit Customer -->
    <div x-show="editModalOpen" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center bg-black/75 p-4"
         @click.self="editModalOpen = false">
        <div class="bg-admin-card border border-admin rounded-xl max-w-md w-full p-6">
            <div class="flex items-center justify-between border-b border-admin-subtle pb-3 mb-4">
                <h3 class="text-base font-semibold text-white">Edit Customer</h3>
                <button type="button" @click="editModalOpen = false" class="text-admin-dim hover:text-white">&times;</button>
            </div>
            <form method="POST" :action="'{{ url('/admin/customer') }}/' + editForm.id" class="space-y-3 text-xs">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-admin-muted mb-1">Nama Lengkap *</label>
                    <input type="text" name="name" x-model="editForm.name" required class="admin-input py-2 bg-[#17171a] rounded-lg">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-admin-muted mb-1">No. Telepon / WA *</label>
                        <input type="text" name="phone" x-model="editForm.phone" required class="admin-input py-2 bg-[#17171a] rounded-lg">
                    </div>
                    <div>
                        <label class="block text-admin-muted mb-1">Email</label>
                        <input type="email" name="email" x-model="editForm.email" class="admin-input py-2 bg-[#17171a] rounded-lg">
                    </div>
                </div>
                <div>
                    <label class="block text-admin-muted mb-1">Instagram</label>
                    <input type="text" name="instagram" x-model="editForm.instagram" class="admin-input py-2 bg-[#17171a] rounded-lg">
                </div>
                <div>
                    <label class="block text-admin-muted mb-1">Alamat</label>
                    <textarea name="address" rows="2" x-model="editForm.address" class="admin-input py-2 bg-[#17171a] rounded-lg"></textarea>
                </div>
                <div>
                    <label class="block text-admin-muted mb-1">Catatan</label>
                    <textarea name="notes" rows="2" x-model="editForm.notes" class="admin-input py-2 bg-[#17171a] rounded-lg"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="editModalOpen = false" class="px-4 py-2 rounded-lg border border-admin text-admin-muted hover:text-white">Batal</button>
                    <button type="submit" class="btn-admin-gold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
