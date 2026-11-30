<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CustomerController extends Controller
{
    /**
     * Tampilkan daftar pelanggan beserta pencarian, paginasi, dan ringkasan booking.
     */
    public function index(Request $request): View
    {
        $search = trim($request->string('q')->toString());
        $perPage = (int) $request->integer('per_page', 10);

        if (! in_array($perPage, [5, 10, 25], true)) {
            $perPage = 10;
        }

        $customers = Customer::query()
            ->withCount('bookings')
            ->withMax('bookings', 'session_date')
            ->with([
                'bookings' => fn ($query) => $query
                    ->with('package')
                    ->orderByDesc('session_date')
                    ->orderByDesc('id')
                    ->limit(5),
            ])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($subQuery) use ($search): void {
                    $subQuery
                        ->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%')
                        ->orWhere('instagram', 'like', '%'.$search.'%');
                });
            })
            ->latest('updated_at')
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();

        $totalCustomers = Customer::query()->count();
        $newCustomersThisWeek = Customer::query()
            ->where('created_at', '>=', now()->subDays(7))
            ->count();

        return view('admin.customer', compact(
            'customers',
            'search',
            'perPage',
            'totalCustomers',
            'newCustomersThisWeek',
        ));
    }

    /**
     * Simpan data pelanggan baru yang ditambahkan manual oleh admin.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        Customer::query()->create($validated);

        return redirect()
            ->route('admin.customer')
            ->with('success', 'Data pelanggan berhasil ditambahkan.');
    }

    /**
     * Perbarui data pelanggan yang sudah ada.
     */
    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'instagram' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:1000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $customer->update($validated);

        return redirect()
            ->route('admin.customer')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    /**
     * Hapus data pelanggan beserta riwayat booking terkait.
     */
    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()
            ->route('admin.customer')
            ->with('success', 'Data pelanggan berhasil dihapus.');
    }
}
