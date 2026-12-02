@php($isPickupJourney = $journey === 'pickup')
@php($progress = $isPickupJourney ? $order->pickupProgress() : $order->deliveryProgress())
@php($statusLabel = $isPickupJourney ? $order->pickupStatusLabel() : $order->deliveryStatusLabel())
@php($statusMessage = $isPickupJourney ? $order->pickupStatusMessage() : $order->deliveryStatusMessage())
@php($courierName = $isPickupJourney ? $order->pickupCourier?->name : $order->courier?->name)
@php($pickupIsReturning = $isPickupJourney && in_array($order->pickup_status, [\App\Models\LaundryOrder::PICKUP_RETURNING, \App\Models\LaundryOrder::PICKUP_RECEIVED], true))
@php($origin = $isPickupJourney ? ($pickupIsReturning ? $order->address : 'WashUp Laundry') : 'WashUp Laundry')
@php($destination = $isPickupJourney ? ($pickupIsReturning ? 'WashUp Laundry' : $order->address) : $order->address)
<section
    class="delivery-tracker"
    data-delivery-tracker
    data-order-id="{{ $order->id }}"
    data-journey="{{ $journey }}"
    aria-label="Perjalanan kurir pesanan nomor {{ $order->id }}: {{ $isPickupJourney ? 'penjemputan' : 'pengantaran' }}"
>
    <div class="delivery-tracker-heading">
        <div>
            <p class="delivery-tracker-kicker">{{ $isPickupJourney ? 'PERJALANAN PENJEMPUTAN' : 'PERJALANAN PENGANTARAN' }}</p>
            <strong data-delivery-label>{{ $statusLabel }}</strong>
        </div>
        <span class="delivery-tracker-order">Pesanan #{{ $order->id }}</span>
    </div>
    <p class="delivery-tracker-message" data-delivery-message>{{ $statusMessage }}</p>
    <div
        class="delivery-route"
        role="img"
        data-route
        aria-label="Rute dari {{ $origin }} ke {{ $destination }}"
    >
        <span class="delivery-route-point delivery-route-origin" aria-hidden="true"></span>
        <span class="delivery-route-line" aria-hidden="true">
            <span class="delivery-route-progress" style="width: {{ $progress }}%"></span>
        </span>
        <span
            class="delivery-courier-marker"
            data-delivery-marker
            style="left: {{ $progress }}%"
            aria-hidden="true"
        >🛵</span>
        <span class="delivery-route-point delivery-route-destination" aria-hidden="true"></span>
    </div>
    <div class="delivery-route-labels">
        <span data-route-origin>{{ $origin }}</span>
        <span class="delivery-destination" data-route-destination>{{ $destination }}</span>
    </div>
    <p class="delivery-courier-name">
        Kurir: <strong data-courier-name>{{ $courierName ?? 'Belum ditugaskan' }}</strong>
    </p>
</section>
