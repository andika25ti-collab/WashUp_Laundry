<?php

namespace App\Http\Controllers;

use App\Models\LaundryOrder;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LaundryOrderController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['required', 'string', 'max:1000'],
            'pickup_method' => ['required', Rule::in([
                LaundryOrder::PICKUP_COURIER,
                LaundryOrder::PICKUP_SELF_DROPOFF,
            ])],
            'service' => ['required', 'string', Rule::in(LaundryOrder::SERVICES)],
        ]);

        $customer = $request->user();
        abort_unless($customer instanceof User, 403);

        $order = $customer->laundryOrders()->create([
            ...$validated,
            'status' => LaundryOrder::STATUS_PENDING,
        ]);
        $successMessage = $order->pickup_method === LaundryOrder::PICKUP_COURIER
            ? "Pesanan #{$order->id} berhasil dikirim dan menunggu kurir menjemput."
            : "Pesanan #{$order->id} berhasil dikirim. Silakan antar pakaian ke WashUp.";

        return redirect()
            ->to(route('user.dashboard').'#pesan')
            ->with('success', $successMessage);
    }

    public function advanceStatus(LaundryOrder $order): RedirectResponse
    {
        abort_if(
            $order->status === LaundryOrder::STATUS_PENDING
            && $order->pickup_method === LaundryOrder::PICKUP_COURIER
            && $order->pickup_status !== LaundryOrder::PICKUP_RECEIVED,
            409,
            'Pesanan belum dapat diproses sebelum kurir menjemput pakaian.',
        );

        $nextStatus = match ($order->status) {
            LaundryOrder::STATUS_PENDING => LaundryOrder::STATUS_PROCESSING,
            LaundryOrder::STATUS_PROCESSING => LaundryOrder::STATUS_FINISHED,
            default => null,
        };

        abort_if($nextStatus === null, 409, 'Pesanan ini sudah selesai.');

        $updated = LaundryOrder::query()
            ->whereKey($order->getKey())
            ->where('status', $order->status)
            ->when(
                $order->status === LaundryOrder::STATUS_PENDING
                    && $order->pickup_method === LaundryOrder::PICKUP_COURIER,
                fn ($query) => $query->where('pickup_status', LaundryOrder::PICKUP_RECEIVED),
            )
            ->update(['status' => $nextStatus]);

        abort_unless($updated === 1, 409, 'Status pesanan sudah berubah. Muat ulang halaman.');

        $message = $nextStatus === LaundryOrder::STATUS_PROCESSING
            ? 'Pesanan diterima dan sedang diproses.'
            : 'Pesanan ditandai selesai.';

        return redirect()
            ->to(route('admin.dashboard').'#pesanan')
            ->with('status', $message);
    }

    public function assignPickupCourier(Request $request, LaundryOrder $order): RedirectResponse
    {
        abort_unless($order->pickup_method === LaundryOrder::PICKUP_COURIER, 409, 'Pesanan ini diantar sendiri oleh pelanggan.');
        abort_unless($order->status === LaundryOrder::STATUS_PENDING, 409, 'Penjemputan hanya dapat ditugaskan saat pesanan menunggu.');
        abort_if(
            \in_array($order->pickup_status, [
                LaundryOrder::PICKUP_IN_TRANSIT,
                LaundryOrder::PICKUP_RETURNING,
                LaundryOrder::PICKUP_RECEIVED,
            ], true),
            409,
            'Kurir penjemput tidak dapat diganti setelah perjalanan dimulai.',
        );

        $validated = $request->validate([
            'pickup_courier_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'courier')),
            ],
        ]);

        $updated = LaundryOrder::query()
            ->whereKey($order->getKey())
            ->where('status', LaundryOrder::STATUS_PENDING)
            ->where('pickup_method', LaundryOrder::PICKUP_COURIER)
            ->where(function ($query) {
                $query->whereNull('pickup_status')
                    ->orWhere('pickup_status', LaundryOrder::PICKUP_ASSIGNED);
            })
            ->update([
                'pickup_courier_id' => $validated['pickup_courier_id'],
                'pickup_status' => LaundryOrder::PICKUP_ASSIGNED,
                'pickup_started_at' => null,
                'picked_up_at' => null,
                'updated_at' => now(),
            ]);

        abort_unless($updated === 1, 409, 'Status perjalanan sudah berubah. Muat ulang halaman.');

        return redirect()
            ->to(route('admin.dashboard').'#pesanan')
            ->with('status', "Kurir penjemput berhasil ditugaskan untuk pesanan #{$order->id}.");
    }

    public function setReturnMethod(Request $request, LaundryOrder $order): RedirectResponse
    {
        abort_unless($order->status === LaundryOrder::STATUS_FINISHED, 409, 'Pilihan pengambilan tersedia setelah laundry selesai.');
        abort_if(
            \in_array($order->delivery_status, [LaundryOrder::DELIVERY_IN_TRANSIT, LaundryOrder::DELIVERY_DELIVERED], true),
            409,
            'Pilihan tidak dapat diubah setelah pengantaran dimulai.',
        );

        $validated = $request->validate([
            'return_method' => [
                'required',
                Rule::in([
                    LaundryOrder::RETURN_COURIER_DELIVERY,
                    LaundryOrder::RETURN_CUSTOMER_PICKUP,
                ]),
            ],
            'courier_id' => [
                'required_if:return_method,'.LaundryOrder::RETURN_COURIER_DELIVERY,
                'nullable',
                'integer',
                Rule::exists('users', 'id')->where(fn ($query) => $query->where('role', 'courier')),
            ],
        ]);
        $isCourierDelivery = $validated['return_method'] === LaundryOrder::RETURN_COURIER_DELIVERY;

        $updated = LaundryOrder::query()
            ->whereKey($order->getKey())
            ->where('status', LaundryOrder::STATUS_FINISHED)
            ->where(function ($query) {
                $query->whereNull('delivery_status')
                    ->orWhere('delivery_status', LaundryOrder::DELIVERY_ASSIGNED);
            })
            ->update([
                'return_method' => $validated['return_method'],
                'courier_id' => $isCourierDelivery ? $validated['courier_id'] : null,
                'delivery_status' => $isCourierDelivery ? LaundryOrder::DELIVERY_ASSIGNED : null,
                'delivery_started_at' => null,
                'delivered_at' => null,
                'updated_at' => now(),
            ]);

        abort_unless($updated === 1, 409, 'Status pengambilan sudah berubah. Muat ulang halaman.');

        $message = $isCourierDelivery
            ? "Kurir pengantar berhasil ditugaskan untuk pesanan #{$order->id}."
            : "Pesanan #{$order->id} menunggu diambil oleh pelanggan.";

        return redirect()
            ->to(route('admin.dashboard').'#pesanan')
            ->with('status', $message);
    }

    public function startPickup(Request $request, LaundryOrder $order): RedirectResponse
    {
        $courier = $request->user();
        abort_unless($courier instanceof User, 403);
        abort_unless((int) $order->pickup_courier_id === $courier->id, 404);
        abort_unless($order->status === LaundryOrder::STATUS_PENDING, 409, 'Penjemputan tidak dapat dimulai pada status pesanan ini.');
        abort_unless($order->pickup_status === LaundryOrder::PICKUP_ASSIGNED, 409, 'Tugas penjemputan ini tidak dapat dimulai.');

        $updated = LaundryOrder::query()
            ->whereKey($order->getKey())
            ->where('pickup_courier_id', $courier->id)
            ->where('pickup_status', LaundryOrder::PICKUP_ASSIGNED)
            ->where('status', LaundryOrder::STATUS_PENDING)
            ->update([
                'pickup_status' => LaundryOrder::PICKUP_IN_TRANSIT,
                'pickup_started_at' => now(),
                'updated_at' => now(),
            ]);

        abort_unless($updated === 1, 409, 'Status penjemputan sudah berubah. Muat ulang halaman.');

        return redirect()
            ->to(route('courier.dashboard').'#tugas')
            ->with('status', "Kurir sedang menjemput pakaian pesanan #{$order->id}.");
    }

    public function completePickup(Request $request, LaundryOrder $order): RedirectResponse
    {
        $courier = $request->user();
        abort_unless($courier instanceof User, 403);
        abort_unless((int) $order->pickup_courier_id === $courier->id, 404);
        abort_unless($order->pickup_status === LaundryOrder::PICKUP_IN_TRANSIT, 409, 'Kurir belum mengonfirmasi penjemputan.');

        $updated = LaundryOrder::query()
            ->whereKey($order->getKey())
            ->where('pickup_courier_id', $courier->id)
            ->where('pickup_status', LaundryOrder::PICKUP_IN_TRANSIT)
            ->update([
                'pickup_status' => LaundryOrder::PICKUP_RETURNING,
                'picked_up_at' => now(),
                'updated_at' => now(),
            ]);

        abort_unless($updated === 1, 409, 'Status perjalanan sudah berubah. Muat ulang halaman.');

        return redirect()
            ->to(route('courier.dashboard').'#tugas')
            ->with('status', "Pakaian pesanan #{$order->id} sudah dijemput. Kurir sedang menuju tempat laundry.");
    }

    public function arriveAtLaundry(Request $request, LaundryOrder $order): RedirectResponse
    {
        $courier = $request->user();
        abort_unless($courier instanceof User, 403);
        abort_unless((int) $order->pickup_courier_id === $courier->id, 404);
        abort_unless($order->pickup_status === LaundryOrder::PICKUP_RETURNING, 409, 'Perjalanan kembali ke tempat laundry belum dimulai.');

        $updated = LaundryOrder::query()
            ->whereKey($order->getKey())
            ->where('pickup_courier_id', $courier->id)
            ->where('pickup_status', LaundryOrder::PICKUP_RETURNING)
            ->update([
                'pickup_status' => LaundryOrder::PICKUP_RECEIVED,
                'pickup_arrived_at' => now(),
                'updated_at' => now(),
            ]);

        abort_unless($updated === 1, 409, 'Status perjalanan sudah berubah. Muat ulang halaman.');

        return redirect()
            ->to(route('courier.dashboard').'#tugas')
            ->with('status', "Pakaian pesanan #{$order->id} sudah tiba di tempat laundry.");
    }

    public function startDelivery(Request $request, LaundryOrder $order): RedirectResponse
    {
        $courier = $request->user();
        abort_unless($courier instanceof User, 403);
        abort_unless((int) $order->courier_id === $courier->id, 404);
        abort_unless($order->status === LaundryOrder::STATUS_FINISHED, 409, 'Laundry belum selesai diproses.');
        abort_unless($order->delivery_status === LaundryOrder::DELIVERY_ASSIGNED, 409, 'Perjalanan ini tidak dapat dimulai.');

        $updated = LaundryOrder::query()
            ->whereKey($order->getKey())
            ->where('courier_id', $courier->id)
            ->where('delivery_status', LaundryOrder::DELIVERY_ASSIGNED)
            ->update([
                'delivery_status' => LaundryOrder::DELIVERY_IN_TRANSIT,
                'delivery_started_at' => now(),
                'updated_at' => now(),
            ]);

        abort_unless($updated === 1, 409, 'Status perjalanan sudah berubah. Muat ulang halaman.');

        return redirect()
            ->to(route('courier.dashboard').'#tugas')
            ->with('status', "Perjalanan pesanan #{$order->id} dimulai.");
    }

    public function completeDelivery(Request $request, LaundryOrder $order): RedirectResponse
    {
        $courier = $request->user();
        abort_unless($courier instanceof User, 403);
        abort_unless((int) $order->courier_id === $courier->id, 404);
        abort_unless($order->delivery_status === LaundryOrder::DELIVERY_IN_TRANSIT, 409, 'Perjalanan ini belum dimulai.');

        $updated = LaundryOrder::query()
            ->whereKey($order->getKey())
            ->where('courier_id', $courier->id)
            ->where('delivery_status', LaundryOrder::DELIVERY_IN_TRANSIT)
            ->update([
                'delivery_status' => LaundryOrder::DELIVERY_DELIVERED,
                'delivered_at' => now(),
                'updated_at' => now(),
            ]);

        abort_unless($updated === 1, 409, 'Status perjalanan sudah berubah. Muat ulang halaman.');

        return redirect()
            ->to(route('courier.dashboard').'#tugas')
            ->with('status', "Pesanan #{$order->id} telah sampai di tujuan.");
    }

    public function destroyByCustomer(Request $request, LaundryOrder $order): RedirectResponse
    {
        $customer = $request->user();
        abort_unless($customer instanceof User, 403);
        abort_unless((int) $order->user_id === $customer->id, 404);

        $orderId = $order->id;
        $deleted = LaundryOrder::query()
            ->whereKey($order->getKey())
            ->where('user_id', $customer->id)
            ->delete();

        abort_unless($deleted === 1, 409, 'Pesanan ini sudah tidak tersedia.');

        return redirect()
            ->to(route('user.dashboard').'#pesanan')
            ->with('success', "Pesanan #{$orderId} berhasil dihapus.");
    }

    public function destroyByAdmin(LaundryOrder $order): RedirectResponse
    {
        $orderId = $order->id;
        $deleted = LaundryOrder::query()->whereKey($order->getKey())->delete();

        abort_unless($deleted === 1, 409, 'Pesanan ini sudah tidak tersedia.');

        return redirect()
            ->to(route('admin.dashboard').'#pesanan')
            ->with('status', "Pesanan #{$orderId} berhasil dihapus.");
    }
}
