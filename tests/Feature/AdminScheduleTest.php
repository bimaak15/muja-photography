<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Customer;
use App\Models\Package;
use App\Models\Schedule;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_schedule_page(): void
    {
        $this->get(route('admin.schedule'))->assertRedirect(route('login'));
    }

    public function test_customer_booking_creates_schedule_entry_with_customer_name(): void
    {
        $package = Package::factory()->create([
            'category' => 'Graduation',
            'duration_minutes' => 90,
        ]);
        $sessionDate = now()->addDays(3)->format('Y-m-d');

        $this->post(route('booking.store'), [
            'package_id' => $package->id,
            'name' => 'Rina Amelia',
            'phone' => '081211112222',
            'email' => 'rina@example.com',
            'address' => 'Jl. Pemuda No. 1, Surabaya',
            'session_date' => $sessionDate,
            'start_time' => '10:00',
            'payment_type' => 'deposit',
        ]);

        $booking = Booking::query()->firstOrFail();

        $this->assertDatabaseHas(Schedule::class, [
            'booking_id' => $booking->id,
            'title' => 'Rina Amelia',
            'session_type' => 'Graduation',
            'start_time' => '10:00',
            'end_time' => '11:30',
        ]);
    }

    public function test_schedule_page_shows_customer_bookings_for_selected_week(): void
    {
        $admin = User::factory()->create();
        $sessionDate = now()->addWeek()->startOfWeek()->addDays(2);

        $booking = Booking::factory()->create([
            'customer_id' => Customer::factory()->create(['name' => 'Budi Santoso']),
            'session_date' => $sessionDate->toDateString(),
            'status' => 'confirmed',
        ]);

        Schedule::factory()->create([
            'booking_id' => $booking->id,
            'title' => 'Budi Santoso',
            'date' => $sessionDate->toDateString(),
            'start_time' => '13:00',
            'end_time' => '15:00',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.schedule', [
            'minggu' => $sessionDate->toDateString(),
        ]));

        $response->assertOk();
        $response->assertSee('Budi Santoso');
        $response->assertSee($booking->booking_code);
        $response->assertSee('Terkonfirmasi');
        $response->assertSee('1</span> jadwal minggu ini', false);
    }

    public function test_schedule_page_excludes_schedules_outside_selected_week(): void
    {
        $admin = User::factory()->create();

        Schedule::factory()->create([
            'title' => 'Customer Bulan Lalu',
            'date' => now()->subMonth()->toDateString(),
        ]);

        $response = $this->actingAs($admin)->get(route('admin.schedule'));

        $response->assertOk();
        $response->assertDontSee('Customer Bulan Lalu');
    }
}
