<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminCustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_customer_page(): void
    {
        $this->get(route('admin.customer'))->assertRedirect(route('login'));
    }

    public function test_customer_from_package_booking_appears_in_admin_customer_management(): void
    {
        $admin = User::factory()->create();
        $package = Package::factory()->create();

        $this->post(route('booking.store'), [
            'package_id' => $package->id,
            'name' => 'Nadia Putri',
            'phone' => '081299998888',
            'email' => 'nadia@example.com',
            'address' => 'Jl. Dharmahusada No. 12, Surabaya',
            'instagram' => '@nadiaputri',
            'session_date' => now()->addDays(5)->format('Y-m-d'),
            'start_time' => '10:00',
            'payment_type' => 'deposit',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.customer'));

        $response->assertOk();
        $response->assertSee('Nadia Putri');
        $response->assertSee('nadia@example.com');
        $response->assertSee('081299998888');
        $response->assertSee('@nadiaputri');
    }

    public function test_admin_can_search_customers_by_name_or_email(): void
    {
        $admin = User::factory()->create();

        Customer::factory()->create([
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
        ]);
        Customer::factory()->create([
            'name' => 'Andi Pratama',
            'email' => 'andi@example.com',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.customer', ['q' => 'Siti']));

        $response->assertOk();
        $response->assertSee('Siti Aminah');
        $response->assertDontSee('Andi Pratama');
    }

    public function test_admin_can_create_update_and_delete_customer(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.customer.store'), [
            'name' => 'Fajar Hidayat',
            'phone' => '081355556666',
            'email' => 'fajar@example.com',
            'instagram' => '@fajarh',
            'address' => 'Sidoarjo',
        ])->assertRedirect(route('admin.customer'));

        $customer = Customer::query()->where('phone', '081355556666')->firstOrFail();

        $this->actingAs($admin)->put(route('admin.customer.update', $customer), [
            'name' => 'Fajar Hidayatullah',
            'phone' => '081355556666',
            'email' => 'fajar@example.com',
        ])->assertRedirect(route('admin.customer'));

        $this->assertSame('Fajar Hidayatullah', $customer->fresh()->name);

        $this->actingAs($admin)->delete(route('admin.customer.destroy', $customer))
            ->assertRedirect(route('admin.customer'));

        $this->assertDatabaseMissing(Customer::class, ['id' => $customer->id]);
    }
}
