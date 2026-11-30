<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Schedule;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Throwable;

class ScheduleController extends Controller
{
    /**
     * Tampilkan kalender mingguan jadwal pemotretan beserta daftar jadwal mendatang.
     */
    public function index(Request $request): View
    {
        $weekStart = $this->resolveWeekStart($request->string('minggu')->toString());
        $weekEnd = $weekStart->addDays(6);

        $weekSchedules = Schedule::query()
            ->with(['booking.customer', 'booking.package'])
            ->whereBetween('date', [$weekStart->toDateString(), $weekEnd->toDateString()])
            ->orderBy('date')
            ->orderBy('start_time')
            ->get();

        $days = collect(range(0, 6))->map(fn (int $offset): CarbonImmutable => $weekStart->addDays($offset));
        $hours = $this->resolveHourRange($weekSchedules);

        /** @var array<string, array<int, Collection<int, Schedule>>> $scheduleGrid */
        $scheduleGrid = $weekSchedules
            ->groupBy(fn (Schedule $schedule): string => $schedule->date->toDateString())
            ->map(fn (Collection $daySchedules): Collection => $daySchedules->groupBy(
                fn (Schedule $schedule): int => $this->startHour($schedule)
            ))
            ->all();

        $upcomingSchedules = Schedule::query()
            ->with(['booking.customer', 'booking.package'])
            ->whereDate('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->orderBy('start_time')
            ->limit(15)
            ->get();

        return view('admin.schedule', [
            'weekStart' => $weekStart,
            'weekEnd' => $weekEnd,
            'days' => $days,
            'hours' => $hours,
            'scheduleGrid' => $scheduleGrid,
            'weekScheduleCount' => $weekSchedules->count(),
            'upcomingSchedules' => $upcomingSchedules,
            'previousWeek' => $weekStart->subWeek()->toDateString(),
            'nextWeek' => $weekStart->addWeek()->toDateString(),
        ]);
    }

    /**
     * Tentukan tanggal Senin dari minggu yang diminta (default: minggu ini).
     */
    protected function resolveWeekStart(string $requestedDate): CarbonImmutable
    {
        try {
            $date = $requestedDate !== '' ? CarbonImmutable::parse($requestedDate) : CarbonImmutable::now();
        } catch (Throwable) {
            $date = CarbonImmutable::now();
        }

        return $date->startOfWeek(CarbonImmutable::MONDAY)->startOfDay();
    }

    /**
     * Rentang jam kalender: default 08:00-17:00, diperluas mengikuti jadwal yang ada.
     *
     * @param  Collection<int, Schedule>  $schedules
     * @return list<int>
     */
    protected function resolveHourRange(Collection $schedules): array
    {
        $startHours = $schedules->map(fn (Schedule $schedule): int => $this->startHour($schedule));

        $firstHour = min(8, $startHours->min() ?? 8);
        $lastHour = max(17, $startHours->max() ?? 17);

        return range($firstHour, $lastHour);
    }

    /**
     * Ambil jam mulai (0-23) dari string waktu jadwal seperti "09:30".
     */
    protected function startHour(Schedule $schedule): int
    {
        return min(23, max(0, (int) substr((string) $schedule->start_time, 0, 2)));
    }
}
