<?php

namespace Tests\Feature;

use App\Models\CourierPackage;
use App\Models\Customer;
use App\Models\DeliveryAgent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourierWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_loads(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('CourierSwift Operations');
    }

    public function test_operations_team_can_create_a_shipment(): void
    {
        $agent = DeliveryAgent::query()->create([
            'name' => 'Dispatch Rider',
            'phone' => '+8801700000001',
            'zone' => 'Dhaka',
            'status' => 'available',
        ]);

        $response = $this->post('/shipments', [
            'customer_name' => 'Acme Retail',
            'customer_email' => 'ops@acme.test',
            'customer_phone' => '+8801800000001',
            'customer_address' => 'Banani, Dhaka',
            'recipient_name' => 'Karim Uddin',
            'recipient_phone' => '+8801900000001',
            'pickup_address' => 'Banani, Dhaka',
            'delivery_address' => 'Uttara, Dhaka',
            'package_weight' => 2.4,
            'service_type' => 'express',
            'fee' => 320,
            'delivery_agent_id' => $agent->id,
        ]);

        $response->assertRedirect('/');
        $this->assertDatabaseHas('customers', ['phone' => '+8801800000001']);
        $this->assertDatabaseHas('courier_packages', [
            'recipient_phone' => '+8801900000001',
            'status' => 'booking',
            'delivery_agent_id' => $agent->id,
        ]);
        $this->assertDatabaseHas('shipment_events', ['status' => 'booking']);
    }

    public function test_operations_team_can_update_shipment_status(): void
    {
        $customer = Customer::query()->create([
            'name' => 'Acme Retail',
            'email' => 'ops@acme.test',
            'phone' => '+8801800000001',
            'address' => 'Banani, Dhaka',
        ]);

        $package = CourierPackage::query()->create([
            'tracking_number' => 'CS2606019999',
            'customer_id' => $customer->id,
            'recipient_name' => 'Karim Uddin',
            'recipient_phone' => '+8801900000001',
            'pickup_address' => 'Banani, Dhaka',
            'delivery_address' => 'Uttara, Dhaka',
            'package_weight' => 2.4,
            'service_type' => 'express',
            'fee' => 320,
            'status' => 'booking',
        ]);

        $this->patch("/shipments/{$package->id}/status", [
            'status' => 'delivered',
            'location' => 'Uttara',
        ])->assertRedirect('/');

        $this->assertDatabaseHas('courier_packages', [
            'id' => $package->id,
            'status' => 'delivered',
        ]);
        $this->assertDatabaseHas('shipment_events', [
            'courier_package_id' => $package->id,
            'status' => 'delivered',
            'location' => 'Uttara',
        ]);
        $this->assertNotNull($package->fresh()->delivered_at);
    }
}
