<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Buat entri jadwal untuk booking lama yang belum memiliki jadwal.
     */
    public function up(): void
    {
        $bookingsWithoutSchedule = DB::table('bookings')
            ->leftJoin('schedules', 'schedules.booking_id', '=', 'bookings.id')
            ->leftJoin('customers', 'customers.id', '=', 'bookings.customer_id')
            ->leftJoin('packages', 'packages.id', '=', 'bookings.package_id')
            ->whereNull('schedules.id')
            ->select([
                'bookings.id',
                'bookings.session_date',
                'bookings.start_time',
                'bookings.end_time',
                'bookings.studio_room',
                'bookings.photographer_name',
                'bookings.notes',
                'customers.name as customer_name',
                'packages.category as package_category',
            ])
            ->get();

        foreach ($bookingsWithoutSchedule as $booking) {
            DB::table('schedules')->insert([
                'booking_id' => $booking->id,
                'title' => $booking->customer_name ?? 'Pelanggan',
                'session_type' => $booking->package_category ?? 'client',
                'date' => $booking->session_date,
                'start_time' => $booking->start_time,
                'end_time' => $booking->end_time,
                'studio_room' => $booking->studio_room,
                'photographer_name' => $booking->photographer_name,
                'status' => 'scheduled',
                'notes' => $booking->notes,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Data jadwal hasil backfill tidak dihapus saat rollback.
     */
    public function down(): void
    {
        //
    }
};
