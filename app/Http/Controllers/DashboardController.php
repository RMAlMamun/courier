<?php

namespace App\Http\Controllers;

use App\Models\CourierPackage;
use App\Models\DeliveryAgent;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $packages = CourierPackage::query();

        $metrics = [
            'totalShipments' => (clone $packages)->count(),
            'pendingPickups' => (clone $packages)->where('status', 'booking')->count(),
            'inTransit' => (clone $packages)->whereIn('status', ['picked_up', 'in_transit', 'out_for_delivery'])->count(),
            'deliveredToday' => (clone $packages)->whereDate('delivered_at', today())->count(),
            'monthlyRevenue' => (clone $packages)->whereMonth('created_at', now()->month)->sum('fee'),
        ];

        $shipments = CourierPackage::query()
            ->with(['customer', 'deliveryAgent'])
            ->latest()
            ->limit(12)
            ->get();

        $agents = DeliveryAgent::query()
            ->orderBy('zone')
            ->orderBy('name')
            ->get();

        return view('dashboard', [
            'metrics' => $metrics,
            'shipments' => $shipments,
            'agents' => $agents,
            'statuses' => CourierPackage::STATUSES,
        ]);
    }
}
