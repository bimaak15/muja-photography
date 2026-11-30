<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Customer;
use App\Models\Payment;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan ringkasan statistik, grafik, booking terbaru, dan aktivitas studio secara dinamis.
     */
    public function index(): View
    {
        $currentWindowStart = now()->subDays(6)->startOfDay();
        $previousWindowStart = now()->subDays(13)->startOfDay();
        $previousWindowEnd = now()->subDays(7)->endOfDay();

        $totalBookings = Booking::query()->count();
        $bookingGrowth = $this->calculateGrowth(
            Booking::query()->where('created_at', '>=', $currentWindowStart)->count(),
            Booking::query()->whereBetween('created_at', [$previousWindowStart, $previousWindowEnd])->count(),
        );

        $totalCustomers = Customer::query()->count();
        $customerGrowth = $this->calculateGrowth(
            Customer::query()->where('created_at', '>=', $currentWindowStart)->count(),
            Customer::query()->whereBetween('created_at', [$previousWindowStart, $previousWindowEnd])->count(),
        );

        $packagesSold = Booking::query()
            ->whereIn('status', ['confirmed', 'completed'])
            ->count();
        $packagesSoldGrowth = $this->calculateGrowth(
            Booking::query()->whereIn('status', ['confirmed', 'completed'])->where('created_at', '>=', $currentWindowStart)->count(),
            Booking::query()->whereIn('status', ['confirmed', 'completed'])->whereBetween('created_at', [$previousWindowStart, $previousWindowEnd])->count(),
        );

        $totalRevenue = (int) Payment::query()
            ->where('status', 'paid')
            ->sum('amount');
        $revenueGrowth = $this->calculateGrowth(
            (int) Payment::query()->where('status', 'paid')->where('paid_at', '>=', $currentWindowStart)->sum('amount'),
            (int) Payment::query()->where('status', 'paid')->whereBetween('paid_at', [$previousWindowStart, $previousWindowEnd])->sum('amount'),
        );

        $bookingChart = $this->buildWeeklyBookingChart();
        $popularPackages = $this->buildPopularPackagesChart();

        $recentBookings = Booking::query()
            ->with(['customer', 'package'])
            ->latest('id')
            ->limit(5)
            ->get();

        $recentActivities = $this->buildRecentActivities();

        return view('admin.dashboard', compact(
            'totalBookings',
            'bookingGrowth',
            'totalCustomers',
            'customerGrowth',
            'packagesSold',
            'packagesSoldGrowth',
            'totalRevenue',
            'revenueGrowth',
            'bookingChart',
            'popularPackages',
            'recentBookings',
            'recentActivities',
        ));
    }

    /**
     * Hitung persentase pertumbuhan periode 7 hari terakhir dibanding 7 hari sebelumnya.
     *
     * @return array{label: string, positive: bool}
     */
    protected function calculateGrowth(int $current, int $previous): array
    {
        if ($previous === 0) {
            if ($current === 0) {
                return ['label' => '0%', 'positive' => true];
            }

            return ['label' => '+100%', 'positive' => true];
        }

        $percentage = (int) round((($current - $previous) / $previous) * 100);

        return [
            'label' => ($percentage >= 0 ? '+' : '').$percentage.'%',
            'positive' => $percentage >= 0,
        ];
    }

    /**
     * Susun koordinat SVG line chart tingkat booking 7 hari terakhir.
     *
     * @return array{
     *     points: list<array{x: float, y: float, count: int, label: string}>,
     *     linePoints: string,
     *     areaPoints: string,
     *     peak: array{x: float, y: float, count: int, label: string}
     * }
     */
    protected function buildWeeklyBookingChart(): array
    {
        $days = collect(range(6, 0))->map(
            fn (int $offset): CarbonImmutable => CarbonImmutable::now()->subDays($offset)->startOfDay()
        );

        $countsByDate = Booking::query()
            ->where('created_at', '>=', $days->first())
            ->select(DB::raw('DATE(created_at) as date_key'), DB::raw('COUNT(*) as total'))
            ->groupBy('date_key')
            ->pluck('total', 'date_key');

        $dailyData = $days->map(fn (CarbonImmutable $day): array => [
            'label' => $day->translatedFormat('d M'),
            'count' => (int) ($countsByDate[$day->toDateString()] ?? 0),
        ])->values();

        $maxCount = max(1, (int) $dailyData->max('count'));
        $stepX = 470 / max(1, $dailyData->count() - 1);
        $baseY = 168.0;
        $usableHeight = 138.0;

        $points = $dailyData->map(function (array $item, int $index) use ($maxCount, $stepX, $baseY, $usableHeight): array {
            $x = round(15 + ($index * $stepX), 2);
            $y = round($baseY - (($item['count'] / $maxCount) * $usableHeight), 2);

            return [
                'x' => $x,
                'y' => $y,
                'count' => $item['count'],
                'label' => $item['label'],
            ];
        })->all();

        $linePoints = implode(' ', array_map(fn (array $p): string => "{$p['x']},{$p['y']}", $points));
        $firstX = $points[0]['x'];
        $lastX = $points[count($points) - 1]['x'];
        $areaPoints = "{$firstX},170 {$linePoints} {$lastX},170";

        $peak = collect($points)->sortByDesc('count')->first() ?? $points[count($points) - 1];

        return [
            'points' => $points,
            'linePoints' => $linePoints,
            'areaPoints' => $areaPoints,
            'peak' => $peak,
        ];
    }

    /**
     * Susun data donut chart distribusi kategori paket yang dipesan.
     *
     * @return array{
     *     total: int,
     *     slices: list<array{name: string, count: int, percentage: int, color: string, dash: string, offset: float}>
     * }
     */
    protected function buildPopularPackagesChart(): array
    {
        $rows = Booking::query()
            ->leftJoin('packages', 'packages.id', '=', 'bookings.package_id')
            ->where('bookings.status', '!=', 'cancelled')
            ->select(DB::raw("COALESCE(packages.category, 'Lainnya') as category_name"), DB::raw('COUNT(*) as total'))
            ->groupBy('category_name')
            ->orderByDesc('total')
            ->get();

        $total = (int) $rows->sum('total');

        if ($total === 0) {
            return ['total' => 0, 'slices' => []];
        }

        $topRows = $rows->take(4)->values();
        $otherTotal = (int) $rows->slice(4)->sum('total');

        if ($otherTotal > 0) {
            $topRows->push((object) [
                'category_name' => 'Lainnya',
                'total' => $otherTotal,
            ]);
        }

        $colors = ['#c9a96e', '#9a783e', '#52452e', '#383840', '#26262c'];
        $circumference = 238.76;
        $accumulatedOffset = 0.0;
        $slices = [];

        foreach ($topRows as $index => $row) {
            $count = (int) $row->total;
            $ratio = $count / $total;
            $length = round($ratio * $circumference, 2);
            $percentage = (int) round($ratio * 100);

            $slices[] = [
                'name' => (string) $row->category_name,
                'count' => $count,
                'percentage' => $percentage,
                'color' => $colors[$index % count($colors)],
                'dash' => "{$length} {$circumference}",
                'offset' => round(-$accumulatedOffset, 2),
            ];

            $accumulatedOffset += $length;
        }

        return [
            'total' => $total,
            'slices' => $slices,
        ];
    }

    /**
     * Gabungkan log aktivitas terbaru dari booking, pembayaran lunas, dan pelanggan baru.
     *
     * @return Collection<int, array{icon: string, iconBox: string, title: string, subtitle: string, time: string}>
     */
    protected function buildRecentActivities(): Collection
    {
        $bookingEvents = Booking::query()
            ->with(['customer', 'package'])
            ->latest('created_at')
            ->limit(4)
            ->get()
            ->map(fn (Booking $booking): array => [
                'timestamp' => $booking->created_at?->timestamp ?? 0,
                'icon' => 'calendar',
                'iconBox' => 'bg-admin-gold-bg text-admin-gold',
                'title' => 'Booking baru diterima',
                'subtitle' => ($booking->customer?->name ?? 'Pelanggan').' · '.($booking->package?->name ?? 'Paket Studio'),
                'time' => $booking->created_at?->translatedFormat('d M Y · H:i') ?? '-',
            ]);

        $paymentEvents = Payment::query()
            ->with(['booking.customer', 'booking.package'])
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->latest('paid_at')
            ->limit(4)
            ->get()
            ->map(fn (Payment $payment): array => [
                'timestamp' => $payment->paid_at?->timestamp ?? 0,
                'icon' => 'check-circle-2',
                'iconBox' => 'bg-admin-gold-bg text-admin-gold',
                'title' => 'Pembayaran berhasil',
                'subtitle' => ($payment->booking?->customer?->name ?? 'Pelanggan').' · '.($payment->booking?->package?->name ?? $payment->invoice_number),
                'time' => $payment->paid_at?->translatedFormat('d M Y · H:i') ?? '-',
            ]);

        $customerEvents = Customer::query()
            ->latest('created_at')
            ->limit(4)
            ->get()
            ->map(fn (Customer $customer): array => [
                'timestamp' => $customer->created_at?->timestamp ?? 0,
                'icon' => 'user-plus',
                'iconBox' => 'bg-admin-green-bg text-admin-green',
                'title' => 'Pelanggan baru mendaftar',
                'subtitle' => $customer->name,
                'time' => $customer->created_at?->translatedFormat('d M Y · H:i') ?? '-',
            ]);

        return collect()
            ->merge($bookingEvents)
            ->merge($paymentEvents)
            ->merge($customerEvents)
            ->sortByDesc('timestamp')
            ->take(4)
            ->values();
    }
}
