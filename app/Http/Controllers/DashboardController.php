<?php

namespace App\Http\Controllers;

use App\Models\LaundryOrder;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        return view('admin.dashboard', [
            'orders' => LaundryOrder::query()->with(['customer', 'courier', 'pickupCourier'])->latest()->paginate(20),
            'couriers' => User::query()->where('role', 'courier')->orderBy('name')->get(),
            'latestOrderId' => LaundryOrder::query()->max('id') ?? 0,
            'ordersTodayCount' => LaundryOrder::query()->whereDate('created_at', today())->count(),
            'pendingOrdersCount' => LaundryOrder::query()->where('status', LaundryOrder::STATUS_PENDING)->count(),
            'processingOrdersCount' => LaundryOrder::query()->where('status', LaundryOrder::STATUS_PROCESSING)->count(),
            'finishedOrdersCount' => LaundryOrder::query()->where('status', LaundryOrder::STATUS_FINISHED)->count(),
        ]);
    }

    public function notifications(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'after' => ['sometimes', 'integer', 'min:0'],
        ]);
        $afterId = (int) ($validated['after'] ?? 0);
        $newOrders = LaundryOrder::query()
            ->where('id', '>', $afterId)
            ->oldest('id')
            ->limit(50)
            ->get(['id', 'customer_name', 'service']);
        $trackedOrderModels = LaundryOrder::query()
            ->with(['courier', 'pickupCourier'])
            ->latest('id')
            ->limit(20)
            ->get();
        $trackedOrders = [];

        foreach ($trackedOrderModels as $order) {
            /** @var LaundryOrder $order */
            $trackedOrders[] = $order->trackingData();
        }

        return response()->json([
            'pendingOrdersCount' => LaundryOrder::query()
                ->where('status', LaundryOrder::STATUS_PENDING)
                ->count(),
            'newOrders' => $newOrders,
            'lastOrderId' => $newOrders->last()?->id ?? $afterId,
            'trackedOrders' => $trackedOrders,
        ]);
    }

    public function customer(Request $request): View
    {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);

        return view('user.dashboard', [
            'orders' => $customer->laundryOrders()->with(['courier', 'pickupCourier'])->latest()->limit(10)->get(),
            'totalOrdersCount' => $customer->laundryOrders()->count(),
            'pendingOrdersCount' => $customer->laundryOrders()
                ->where('status', LaundryOrder::STATUS_PENDING)
                ->count(),
            'processingOrdersCount' => $customer->laundryOrders()
                ->where('status', LaundryOrder::STATUS_PROCESSING)
                ->count(),
            'finishedOrdersCount' => $customer->laundryOrders()
                ->where('status', LaundryOrder::STATUS_FINISHED)
                ->count(),
        ]);
    }

    public function customerTracking(Request $request): JsonResponse
    {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);

        $trackedOrders = $customer->laundryOrders()
            ->with(['courier', 'pickupCourier'])
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn (LaundryOrder $order) => $order->trackingData());

        return response()->json(['trackedOrders' => $trackedOrders]);
    }

    public function courier(Request $request): View
    {
        $courier = $request->user();
        abort_unless($courier instanceof User, 403);

        $orders = LaundryOrder::query()
            ->where(function ($query) use ($courier) {
                $query->where(function ($query) use ($courier) {
                    $query->where('pickup_courier_id', $courier->id)
                        ->whereIn('pickup_status', [
                            LaundryOrder::PICKUP_ASSIGNED,
                            LaundryOrder::PICKUP_IN_TRANSIT,
                            LaundryOrder::PICKUP_RETURNING,
                        ]);
                })->orWhere(function ($query) use ($courier) {
                    $query->where('courier_id', $courier->id)
                        ->whereIn('delivery_status', [
                            LaundryOrder::DELIVERY_ASSIGNED,
                            LaundryOrder::DELIVERY_IN_TRANSIT,
                        ]);
                });
            })
            ->with(['customer', 'courier', 'pickupCourier'])
            ->latest()
            ->get();

        return view('courier.dashboard', [
            'orders' => $orders,
            'newTasksCount' => $courier->pickupLaundryOrders()
                ->where('pickup_status', LaundryOrder::PICKUP_ASSIGNED)
                ->count() + $courier->assignedLaundryOrders()
                ->where('delivery_status', LaundryOrder::DELIVERY_ASSIGNED)
                ->count(),
            'activeTasksCount' => $courier->pickupLaundryOrders()
                ->where('pickup_status', LaundryOrder::PICKUP_IN_TRANSIT)
                ->count() + $courier->pickupLaundryOrders()
                ->where('pickup_status', LaundryOrder::PICKUP_RETURNING)
                ->count() + $courier->assignedLaundryOrders()
                ->where('delivery_status', LaundryOrder::DELIVERY_IN_TRANSIT)
                ->count(),
            'finishedTodayCount' => $courier->pickupLaundryOrders()
                ->where('pickup_status', LaundryOrder::PICKUP_RECEIVED)
                ->whereDate('pickup_arrived_at', today())
                ->count() + $courier->assignedLaundryOrders()
                ->where('delivery_status', LaundryOrder::DELIVERY_DELIVERED)
                ->whereDate('delivered_at', today())
                ->count(),
        ]);
    }
}
