<?php

namespace App\Http\Controllers;

use App\Models\CourierPackage;
use App\Models\Customer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShipmentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:120'],
            'customer_email' => ['nullable', 'email', 'max:150'],
            'customer_phone' => ['required', 'string', 'max:40'],
            'customer_address' => ['required', 'string', 'max:255'],
            'recipient_name' => ['required', 'string', 'max:120'],
            'recipient_phone' => ['required', 'string', 'max:40'],
            'pickup_address' => ['required', 'string', 'max:255'],
            'delivery_address' => ['required', 'string', 'max:255'],
            'package_weight' => ['required', 'numeric', 'min:0.1', 'max:1000'],
            'service_type' => ['required', Rule::in(['standard', 'express', 'same_day'])],
            'fee' => ['required', 'numeric', 'min:0'],
            'delivery_agent_id' => ['nullable', 'exists:delivery_agents,id'],
            'expected_delivery_at' => ['nullable', 'date'],
        ]);

        $customerLookup = [
            'phone' => $validated['customer_phone'],
        ];

        $customer = Customer::query()->updateOrCreate($customerLookup, [
            'name' => $validated['customer_name'],
            'email' => $validated['customer_email'] ?? null,
            'address' => $validated['customer_address'],
        ]);

        $package = CourierPackage::query()->create([
            'tracking_number' => $this->trackingNumber(),
            'customer_id' => $customer->id,
            'delivery_agent_id' => $validated['delivery_agent_id'] ?? null,
            'recipient_name' => $validated['recipient_name'],
            'recipient_phone' => $validated['recipient_phone'],
            'pickup_address' => $validated['pickup_address'],
            'delivery_address' => $validated['delivery_address'],
            'package_weight' => $validated['package_weight'],
            'service_type' => $validated['service_type'],
            'fee' => $validated['fee'],
            'status' => 'booking',
            'expected_delivery_at' => $validated['expected_delivery_at'] ?? now()->addDays(3),
        ]);

        $package->events()->create([
            'status' => 'booking',
            'location' => 'Booking counter',
            'notes' => 'Shipment booked and awaiting pickup.',
            'occurred_at' => now(),
        ]);

        return to_route('dashboard')->with('success', "Shipment {$package->tracking_number} created.");
    }

    public function updateStatus(Request $request, CourierPackage $courierPackage): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(CourierPackage::STATUSES)],
            'location' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $courierPackage->update([
            'status' => $validated['status'],
            'delivered_at' => $validated['status'] === 'delivered' ? now() : $courierPackage->delivered_at,
        ]);

        $courierPackage->events()->create([
            'status' => $validated['status'],
            'location' => $validated['location'] ?: 'Operations hub',
            'notes' => ($validated['notes'] ?? null) ?: 'Shipment status updated.',
            'occurred_at' => now(),
        ]);

        return to_route('dashboard')->with('success', "Shipment {$courierPackage->tracking_number} updated.");
    }

    private function trackingNumber(): string
    {
        return 'CS'.now()->format('ymd').strtoupper(fake()->bothify('??####'));
    }
}
