<?php

namespace Tests\Feature;

use App\Models\LaundryOrder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LaundryOrderWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_order_is_saved_as_pending_and_shown_to_admin(): void
    {
        $customer = $this->createUser('user');

        $this->actingAs($customer)
            ->post(route('user.orders.store'), [
                'customer_name' => $customer->name,
                'phone' => '081234567890',
                'address' => 'Jl. Mawar No. 10',
                'pickup_method' => LaundryOrder::PICKUP_SELF_DROPOFF,
                'service' => 'Cuci & lipat reguler',
            ])
            ->assertRedirect(route('user.dashboard').'#pesan')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('laundry_orders', [
            'user_id' => $customer->id,
            'customer_name' => $customer->name,
            'phone' => '081234567890',
            'service' => 'Cuci & lipat reguler',
            'status' => LaundryOrder::STATUS_PENDING,
        ]);

        $this->actingAs($this->createUser('admin'))
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pesanan baru masuk')
            ->assertSee($customer->name)
            ->assertSee('Cuci & lipat reguler')
            ->assertSee('Pending')
            ->assertSee('Terima');
    }

    public function test_admin_can_advance_order_from_pending_to_processing_to_finished(): void
    {
        $customer = $this->createUser('user');
        $admin = $this->createUser('admin');
        $order = $this->createOrder($customer);

        $this->actingAs($admin)
            ->patch(route('admin.orders.advance-status', $order))
            ->assertRedirect(route('admin.dashboard').'#pesanan');

        $this->assertDatabaseHas('laundry_orders', [
            'id' => $order->id,
            'status' => LaundryOrder::STATUS_PROCESSING,
        ]);

        $this->patch(route('admin.orders.advance-status', $order))
            ->assertSessionHas('status', 'Pesanan ditandai selesai.')
            ->assertRedirect(route('admin.dashboard').'#pesanan');

        $this->assertDatabaseHas('laundry_orders', [
            'id' => $order->id,
            'status' => LaundryOrder::STATUS_FINISHED,
        ]);

        $this->patch(route('admin.orders.advance-status', $order))
            ->assertStatus(409);
    }

    public function test_admin_notification_endpoint_reports_new_orders_after_a_cursor(): void
    {
        $customer = $this->createUser('user');
        $admin = $this->createUser('admin');
        $order = $this->createOrder($customer);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('admin-notifications.js');

        $this->getJson(route('admin.orders.notifications', ['after' => 0]))
            ->assertOk()
            ->assertJsonPath('pendingOrdersCount', 1)
            ->assertJsonPath('newOrders.0.id', $order->id)
            ->assertJsonPath('newOrders.0.customer_name', $customer->name);

        $this->getJson(route('admin.orders.notifications', ['after' => $order->id]))
            ->assertOk()
            ->assertJsonPath('pendingOrdersCount', 1)
            ->assertJsonCount(0, 'newOrders');
    }

    public function test_admin_can_select_courier_delivery_for_a_finished_order(): void
    {
        $customer = $this->createUser('user');
        $admin = $this->createUser('admin');
        $courier = $this->createUser('courier');
        $order = $this->createOrder($customer, status: LaundryOrder::STATUS_FINISHED);
        $unfinishedOrder = $this->createOrder($customer);

        $this->actingAs($admin)
            ->patch(route('admin.orders.set-return-method', $order), [
                'return_method' => LaundryOrder::RETURN_COURIER_DELIVERY,
                'courier_id' => $courier->id,
            ])
            ->assertRedirect(route('admin.dashboard').'#pesanan')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('laundry_orders', [
            'id' => $order->id,
            'courier_id' => $courier->id,
            'delivery_status' => LaundryOrder::DELIVERY_ASSIGNED,
            'return_method' => LaundryOrder::RETURN_COURIER_DELIVERY,
        ]);

        $this->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee($courier->name)
            ->assertSee('PERJALANAN PENGANTARAN')
            ->assertSee('Jl. Mawar No. 10');

        $this->patch(route('admin.orders.set-return-method', $unfinishedOrder), [
            'return_method' => LaundryOrder::RETURN_COURIER_DELIVERY,
            'courier_id' => $courier->id,
        ])
            ->assertStatus(409);

        $this->patch(route('admin.orders.set-return-method', $order), [
            'return_method' => LaundryOrder::RETURN_COURIER_DELIVERY,
            'courier_id' => $customer->id,
        ])
            ->assertSessionHasErrors('courier_id');
    }

    public function test_customer_pickup_request_creates_a_courier_task_before_processing(): void
    {
        $customer = $this->createUser('user');
        $admin = $this->createUser('admin');
        $courier = $this->createUser('courier');

        $this->actingAs($customer)
            ->post(route('user.orders.store'), [
                'customer_name' => $customer->name,
                'phone' => '081234567890',
                'address' => 'Jl. Mawar No. 10',
                'pickup_method' => LaundryOrder::PICKUP_COURIER,
                'service' => 'Cuci & lipat reguler',
            ])
            ->assertRedirect(route('user.dashboard').'#pesan');

        $order = LaundryOrder::query()->firstOrFail();
        $this->assertSame(LaundryOrder::PICKUP_COURIER, $order->pickup_method);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Minta dijemput kurir')
            ->assertSee('Tugaskan jemput');

        $this->patch(route('admin.orders.advance-status', $order))
            ->assertStatus(409);

        $this->patch(route('admin.orders.assign-pickup-courier', $order), [
            'pickup_courier_id' => $courier->id,
        ])->assertRedirect(route('admin.dashboard').'#pesanan');

        $this->assertDatabaseHas('laundry_orders', [
            'id' => $order->id,
            'pickup_courier_id' => $courier->id,
            'pickup_status' => LaundryOrder::PICKUP_ASSIGNED,
        ]);

        $this->actingAs($courier)
            ->get(route('courier.dashboard'))
            ->assertOk()
            ->assertSee('Mulai Jemput')
            ->assertSee('PERJALANAN PENJEMPUTAN');

        $this->patch(route('courier.orders.start-pickup', $order))
            ->assertRedirect(route('courier.dashboard').'#tugas');

        $this->actingAs($customer)
            ->getJson(route('user.orders.tracking'))
            ->assertJsonPath('trackedOrders.0.pickup.progress', 55)
            ->assertJsonPath('trackedOrders.0.pickup.courier_name', $courier->name)
            ->assertJsonPath('trackedOrders.0.pickup.origin', 'WashUp Laundry')
            ->assertJsonPath('trackedOrders.0.pickup.destination', 'Jl. Mawar No. 10');

        $this->actingAs($courier)
            ->patch(route('courier.orders.complete-pickup', $order))
            ->assertRedirect(route('courier.dashboard').'#tugas');

        $this->assertDatabaseHas('laundry_orders', [
            'id' => $order->id,
            'pickup_status' => LaundryOrder::PICKUP_RETURNING,
        ]);

        $this->actingAs($admin)
            ->getJson(route('admin.orders.notifications'))
            ->assertJsonFragment([
                'id' => $order->id,
                'pickup_status' => LaundryOrder::PICKUP_RETURNING,
                'origin' => 'Jl. Mawar No. 10',
                'destination' => 'WashUp Laundry',
            ]);

        $this->actingAs($admin)
            ->patch(route('admin.orders.advance-status', $order))
            ->assertStatus(409);

        $this->actingAs($courier)
            ->get(route('courier.dashboard'))
            ->assertOk()
            ->assertSee('Pakaian Tiba di Laundry');

        $this->patch(route('courier.orders.arrive-at-laundry', $order))
            ->assertRedirect(route('courier.dashboard').'#tugas');

        $this->assertDatabaseHas('laundry_orders', [
            'id' => $order->id,
            'pickup_status' => LaundryOrder::PICKUP_RECEIVED,
        ]);

        $this->actingAs($customer)
            ->getJson(route('user.orders.tracking'))
            ->assertJsonPath('trackedOrders.0.pickup.progress', 100)
            ->assertJsonPath('trackedOrders.0.pickup.origin', 'Jl. Mawar No. 10')
            ->assertJsonPath('trackedOrders.0.pickup.destination', 'WashUp Laundry')
            ->assertJsonPath('trackedOrders.0.pickup.status_label', 'Pakaian tiba di tempat laundry');

        $this->actingAs($admin)
            ->getJson(route('admin.orders.notifications'))
            ->assertJsonFragment([
                'id' => $order->id,
                'pickup_status' => LaundryOrder::PICKUP_RECEIVED,
                'status_label' => 'Pakaian tiba di tempat laundry',
            ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pakaian sudah tiba di laundry');

        $this->patch(route('admin.orders.advance-status', $order))
            ->assertRedirect(route('admin.dashboard').'#pesanan');

        $this->assertDatabaseHas('laundry_orders', [
            'id' => $order->id,
            'status' => LaundryOrder::STATUS_PROCESSING,
        ]);
    }

    public function test_admin_can_wait_for_customer_to_collect_finished_laundry(): void
    {
        $customer = $this->createUser('user');
        $admin = $this->createUser('admin');
        $courier = $this->createUser('courier');
        $order = $this->createOrder($customer, status: LaundryOrder::STATUS_FINISHED);

        $this->actingAs($admin)
            ->patch(route('admin.orders.set-return-method', $order), [
                'return_method' => LaundryOrder::RETURN_CUSTOMER_PICKUP,
            ])
            ->assertRedirect(route('admin.dashboard').'#pesanan');

        $this->assertDatabaseHas('laundry_orders', [
            'id' => $order->id,
            'return_method' => LaundryOrder::RETURN_CUSTOMER_PICKUP,
            'courier_id' => null,
            'delivery_status' => null,
        ]);

        $this->actingAs($customer)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('Saya jemput sendiri')
            ->assertSee('Pakaian bersih menunggu kamu untuk dijemput.');

        $this->actingAs($courier)
            ->get(route('courier.dashboard'))
            ->assertOk()
            ->assertSee('Belum ada tugas untuk ditampilkan');
    }

    public function test_courier_delivery_progress_is_scoped_and_visible_to_customer_and_admin(): void
    {
        $customer = $this->createUser('user');
        $otherCustomer = $this->createUser('other');
        $admin = $this->createUser('admin');
        $courier = $this->createUser('courier');
        $otherCourier = User::query()->create([
            'name' => 'Another Courier',
            'username' => 'another-courier',
            'email' => 'another-courier@example.test',
            'password' => 'WashUpTestPass!2026',
            'is_admin' => false,
            'role' => 'courier',
        ]);
        $order = $this->createOrder($customer, status: LaundryOrder::STATUS_FINISHED);
        $otherOrder = $this->createOrder($otherCustomer, status: LaundryOrder::STATUS_FINISHED);
        $order->update([
            'courier_id' => $courier->id,
            'return_method' => LaundryOrder::RETURN_COURIER_DELIVERY,
            'delivery_status' => LaundryOrder::DELIVERY_ASSIGNED,
        ]);

        $this->actingAs($otherCourier)
            ->patch(route('courier.orders.start', $order))
            ->assertNotFound();

        $this->actingAs($courier)
            ->get(route('courier.dashboard'))
            ->assertOk()
            ->assertSee($order->customer_name)
            ->assertSee('Mulai Antar')
            ->assertDontSee($otherOrder->customer_name);

        $this->patch(route('courier.orders.start', $order))
            ->assertRedirect(route('courier.dashboard').'#tugas');

        $this->assertDatabaseHas('laundry_orders', [
            'id' => $order->id,
            'delivery_status' => LaundryOrder::DELIVERY_IN_TRANSIT,
        ]);

        $this->actingAs($customer)
            ->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('Dalam perjalanan')
            ->assertSee('WashUp Laundry')
            ->assertSee('Jl. Mawar No. 10')
            ->assertSee('delivery-tracking.js');

        $this->getJson(route('user.orders.tracking'))
            ->assertOk()
            ->assertJsonCount(1, 'trackedOrders')
            ->assertJsonPath('trackedOrders.0.id', $order->id)
            ->assertJsonPath('trackedOrders.0.progress', 55)
            ->assertJsonPath('trackedOrders.0.courier_name', $courier->name);

        $this->actingAs($admin)
            ->getJson(route('admin.orders.notifications'))
            ->assertOk()
            ->assertJsonFragment([
                'id' => $order->id,
                'progress' => 55,
                'courier_name' => $courier->name,
            ]);

        $this->actingAs($courier)
            ->patch(route('courier.orders.arrive', $order))
            ->assertRedirect(route('courier.dashboard').'#tugas');

        $this->assertDatabaseHas('laundry_orders', [
            'id' => $order->id,
            'delivery_status' => LaundryOrder::DELIVERY_DELIVERED,
        ]);

        $this->actingAs($customer)
            ->getJson(route('user.orders.tracking'))
            ->assertJsonPath('trackedOrders.0.progress', 100)
            ->assertJsonPath('trackedOrders.0.status_label', 'Tiba di tujuan');
    }

    public function test_customer_can_permanently_delete_each_own_order_independently(): void
    {
        $customer = $this->createUser('user');
        $admin = $this->createUser('admin');
        $otherCustomer = $this->createUser('other');
        $pendingOrder = $this->createOrder($customer);
        $processingOrder = $this->createOrder(
            $customer,
            'Setrika',
            LaundryOrder::STATUS_PROCESSING,
        );
        $finishedOrder = $this->createOrder(
            $customer,
            'Cuci satuan',
            LaundryOrder::STATUS_FINISHED,
        );
        $otherFinishedOrder = $this->createOrder(
            $otherCustomer,
            'Cuci satuan',
            LaundryOrder::STATUS_FINISHED,
        );

        $adminDashboard = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->assertSame(4, substr_count($adminDashboard->getContent(), '>Hapus</button>'));

        $dashboard = $this->actingAs($customer)->get(route('user.dashboard'))->assertOk();
        $this->assertSame(3, substr_count($dashboard->getContent(), '>Hapus</button>'));

        $this->actingAs($admin)
            ->delete(route('user.orders.destroy', $finishedOrder))
            ->assertForbidden();

        $this->actingAs($customer)
            ->delete(route('user.orders.destroy', $otherFinishedOrder))
            ->assertNotFound();

        foreach ([$pendingOrder, $processingOrder, $finishedOrder] as $order) {
            $this->delete(route('user.orders.destroy', $order))
                ->assertRedirect(route('user.dashboard').'#pesanan')
                ->assertSessionHas('success', "Pesanan #{$order->id} berhasil dihapus.");

            $this->assertDatabaseMissing('laundry_orders', ['id' => $order->id]);
        }

        $this->assertDatabaseCount('laundry_orders', 1);
        $this->assertDatabaseHas('laundry_orders', ['id' => $otherFinishedOrder->id]);
    }

    public function test_admin_can_delete_each_order_without_changing_other_orders(): void
    {
        $customer = $this->createUser('user');
        $admin = $this->createUser('admin');
        $pendingOrder = $this->createOrder($customer);
        $processingOrder = $this->createOrder(
            $customer,
            'Setrika',
            LaundryOrder::STATUS_PROCESSING,
        );
        $finishedOrder = $this->createOrder(
            $customer,
            'Cuci satuan',
            LaundryOrder::STATUS_FINISHED,
        );

        $dashboard = $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->assertSame(3, substr_count($dashboard->getContent(), '>Hapus</button>'));

        foreach ([$pendingOrder, $processingOrder, $finishedOrder] as $order) {
            $this->delete(route('admin.orders.destroy', $order))
                ->assertRedirect(route('admin.dashboard').'#pesanan')
                ->assertSessionHas('status', "Pesanan #{$order->id} berhasil dihapus.");

            $this->assertDatabaseMissing('laundry_orders', ['id' => $order->id]);
        }

        $this->assertDatabaseCount('laundry_orders', 0);
    }

    public function test_customers_cannot_advance_order_status_or_see_other_customers_orders(): void
    {
        $customer = $this->createUser('user');
        $otherCustomer = $this->createUser('other');
        $order = $this->createOrder($customer, 'Cuci & lipat reguler');
        $otherOrder = $this->createOrder($otherCustomer, 'Cuci satuan');

        $this->actingAs($customer)
            ->patch(route('admin.orders.advance-status', $order))
            ->assertForbidden();

        $this->delete(route('user.orders.destroy', $otherOrder))
            ->assertNotFound();

        $this->delete(route('admin.orders.destroy', $order))
            ->assertForbidden();

        $this->getJson(route('admin.orders.notifications'))
            ->assertForbidden();

        $this->get(route('user.dashboard'))
            ->assertOk()
            ->assertSee('Cuci & lipat reguler')
            ->assertDontSee($otherCustomer->name);
    }

    public function test_customer_cannot_submit_an_unlisted_service(): void
    {
        $customer = $this->createUser('user');

        $this->actingAs($customer)
            ->from(route('user.dashboard'))
            ->post(route('user.orders.store'), [
                'customer_name' => $customer->name,
                'phone' => '081234567890',
                'address' => 'Jl. Mawar No. 10',
                'pickup_method' => LaundryOrder::PICKUP_SELF_DROPOFF,
                'service' => 'Invalid service',
            ])
            ->assertSessionHasErrors('service');

        $this->assertDatabaseCount('laundry_orders', 0);
    }

    private function createUser(string $role): User
    {
        return User::query()->create([
            'name' => ucfirst($role).' WashUp',
            'username' => $role,
            'email' => $role.'@example.test',
            'password' => 'WashUpTestPass!2026',
            'is_admin' => $role === 'admin',
            'role' => $role === 'other' ? 'user' : $role,
        ]);
    }

    private function createOrder(
        User $customer,
        string $service = 'Cuci & lipat reguler',
        string $status = LaundryOrder::STATUS_PENDING,
    ): LaundryOrder {
        return $customer->laundryOrders()->create([
            'customer_name' => $customer->name,
            'phone' => '081234567890',
            'address' => 'Jl. Mawar No. 10',
            'service' => $service,
            'status' => $status,
        ]);
    }
}
