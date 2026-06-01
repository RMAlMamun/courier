<?php

namespace Database\Seeders;

use App\Models\CourierPackage;
use App\Models\Customer;
use App\Models\DeliveryAgent;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Operations Admin',
            'email' => 'admin@courierswift.test',
        ]);

        $agents = collect([
            ['name' => 'Arif Hossain', 'phone' => '+8801711000001', 'zone' => 'Dhaka North', 'status' => 'available'],
            ['name' => 'Nusrat Jahan', 'phone' => '+8801711000002', 'zone' => 'Dhaka South', 'status' => 'on_route'],
            ['name' => 'Reza Karim', 'phone' => '+8801711000003', 'zone' => 'Chattogram', 'status' => 'available'],
        ])->map(fn (array $agent) => DeliveryAgent::query()->create($agent));

        $customers = collect([
            ['name' => 'Nadia Traders', 'email' => 'ops@nadiatraders.test', 'phone' => '+8801811000001', 'address' => 'Banani, Dhaka'],
            ['name' => 'Bay Commerce', 'email' => 'dispatch@baycommerce.test', 'phone' => '+8801811000002', 'address' => 'Agrabad, Chattogram'],
            ['name' => 'Metro Pharmacy', 'email' => 'orders@metropharmacy.test', 'phone' => '+8801811000003', 'address' => 'Dhanmondi, Dhaka'],
        ])->map(fn (array $customer) => Customer::query()->create($customer));

        $samples = [
            ['status' => 'booking', 'service_type' => 'standard', 'recipient_name' => 'Mahmud Alam', 'recipient_phone' => '+8801911000001', 'pickup_address' => 'Banani, Dhaka', 'delivery_address' => 'Mirpur, Dhaka', 'package_weight' => 2.5, 'fee' => 180],
            ['status' => 'in_transit', 'service_type' => 'express', 'recipient_name' => 'Sadia Rahman', 'recipient_phone' => '+8801911000002', 'pickup_address' => 'Agrabad, Chattogram', 'delivery_address' => 'Uttara, Dhaka', 'package_weight' => 4.2, 'fee' => 520],
            ['status' => 'out_for_delivery', 'service_type' => 'same_day', 'recipient_name' => 'Tanvir Ahmed', 'recipient_phone' => '+8801911000003', 'pickup_address' => 'Dhanmondi, Dhaka', 'delivery_address' => 'Gulshan, Dhaka', 'package_weight' => 1.1, 'fee' => 260],
            ['status' => 'delivered', 'service_type' => 'standard', 'recipient_name' => 'Farhana Islam', 'recipient_phone' => '+8801911000004', 'pickup_address' => 'Banani, Dhaka', 'delivery_address' => 'Savar, Dhaka', 'package_weight' => 7.8, 'fee' => 450],
        ];

        foreach ($samples as $index => $sample) {
            $package = CourierPackage::query()->create([
                ...$sample,
                'tracking_number' => 'CS260601'.str_pad((string) ($index + 1), 4, '0', STR_PAD_LEFT),
                'customer_id' => $customers[$index % $customers->count()]->id,
                'delivery_agent_id' => $agents[$index % $agents->count()]->id,
                'expected_delivery_at' => now()->addDays($index + 1),
                'delivered_at' => $sample['status'] === 'delivered' ? now() : null,
            ]);

            $package->events()->create([
                'status' => $sample['status'],
                'location' => $sample['status'] === 'booking' ? 'Booking counter' : 'Regional hub',
                'notes' => 'Seeded shipment status for demo operations.',
                'occurred_at' => now()->subHours($index + 1),
            ]);
        }
    }
}
