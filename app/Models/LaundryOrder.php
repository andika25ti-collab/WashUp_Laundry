<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * @property int $id
 * @property int $user_id
 * @property int|null $courier_id
 * @property int|null $pickup_courier_id
 * @property string $customer_name
 * @property string $service
 * @property string $status
 * @property string $pickup_method
 * @property string|null $delivery_status
 * @property string|null $pickup_status
 * @property string|null $return_method
 */
class LaundryOrder extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PROCESSING = 'processing';

    public const STATUS_FINISHED = 'finished';

    public const DELIVERY_ASSIGNED = 'assigned';

    public const DELIVERY_IN_TRANSIT = 'in_transit';

    public const DELIVERY_DELIVERED = 'delivered';

    public const PICKUP_COURIER = 'courier_pickup';

    public const PICKUP_SELF_DROPOFF = 'self_dropoff';

    public const PICKUP_ASSIGNED = 'assigned';

    public const PICKUP_IN_TRANSIT = 'in_transit';

    public const PICKUP_COLLECTED = 'collected';

    public const PICKUP_RETURNING = 'returning';

    public const PICKUP_RECEIVED = 'received';

    public const RETURN_COURIER_DELIVERY = 'courier_delivery';

    public const RETURN_CUSTOMER_PICKUP = 'customer_pickup';

    public const SERVICES = [
        'Cuci & lipat reguler',
        'Setrika',
        'Cuci & setrika express',
        'Cuci satuan',
    ];

    protected $fillable = [
        'user_id',
        'courier_id',
        'pickup_courier_id',
        'customer_name',
        'phone',
        'address',
        'pickup_method',
        'pickup_status',
        'pickup_started_at',
        'picked_up_at',
        'pickup_arrived_at',
        'service',
        'status',
        'return_method',
        'delivery_status',
        'delivery_started_at',
        'delivered_at',
    ];

    protected function casts(): array
    {
        return [
            'delivery_started_at' => 'datetime',
            'delivered_at' => 'datetime',
            'pickup_started_at' => 'datetime',
            'picked_up_at' => 'datetime',
            'pickup_arrived_at' => 'datetime',
        ];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function courier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'courier_id');
    }

    public function pickupCourier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pickup_courier_id');
    }

    public function pickupProgress(): int
    {
        return match ($this->pickup_status) {
            self::PICKUP_IN_TRANSIT => 55,
            self::PICKUP_RETURNING => 55,
            self::PICKUP_RECEIVED => 100,
            default => 0,
        };
    }

    public function pickupStatusLabel(): string
    {
        return match ($this->pickup_status) {
            self::PICKUP_ASSIGNED => 'Kurir siap menjemput',
            self::PICKUP_IN_TRANSIT => 'Kurir menuju alamat jemput',
            self::PICKUP_COLLECTED => 'Pakaian sudah dijemput',
            self::PICKUP_RETURNING => 'Pakaian menuju tempat laundry',
            self::PICKUP_RECEIVED => 'Pakaian tiba di tempat laundry',
            default => 'Menunggu kurir ditugaskan',
        };
    }

    public function pickupStatusMessage(): string
    {
        return match ($this->pickup_status) {
            self::PICKUP_ASSIGNED => 'Kurir telah ditugaskan untuk menjemput pakaian.',
            self::PICKUP_IN_TRANSIT => 'Kurir sedang menuju alamat penjemputan.',
            self::PICKUP_COLLECTED => 'Pakaian telah diambil. Menunggu perjalanan kembali ke WashUp.',
            self::PICKUP_RETURNING => 'Kurir sedang membawa pakaian ke WashUp.',
            self::PICKUP_RECEIVED => 'Pakaian sudah sampai dan diterima di tempat laundry.',
            default => 'Admin akan menugaskan kurir untuk menjemput pakaian.',
        };
    }

    public function deliveryProgress(): int
    {
        return match ($this->delivery_status) {
            self::DELIVERY_IN_TRANSIT => 55,
            self::DELIVERY_DELIVERED => 100,
            default => 0,
        };
    }

    public function deliveryStatusLabel(): string
    {
        return match ($this->delivery_status) {
            self::DELIVERY_ASSIGNED => 'Siap berangkat',
            self::DELIVERY_IN_TRANSIT => 'Dalam perjalanan',
            self::DELIVERY_DELIVERED => 'Tiba di tujuan',
            default => $this->status === self::STATUS_FINISHED
                ? 'Menunggu kurir'
                : 'Menunggu laundry selesai',
        };
    }

    public function deliveryStatusMessage(): string
    {
        return match ($this->delivery_status) {
            self::DELIVERY_ASSIGNED => 'Kurir siap berangkat dari WashUp.',
            self::DELIVERY_IN_TRANSIT => 'Kurir sedang menuju alamat tujuan.',
            self::DELIVERY_DELIVERED => 'Kurir telah tiba di tujuan.',
            default => $this->status === self::STATUS_FINISHED
                ? 'Menunggu admin menugaskan kurir.'
                : 'Pengantaran dimulai setelah laundry selesai.',
        };
    }

    /**
     * @return array{
     *     id: int,
     *     status: string,
     *     pickup_method: string,
     *     pickup_status: ?string,
     *     delivery_status: ?string,
     *     progress: int,
     *     courier_name: ?string,
     *     status_label: string,
     *     status_message: string,
     *     return_method: ?string,
     *     pickup: array{
     *         pickup_status: ?string,
     *         progress: int,
     *         courier_name: ?string,
     *         status_label: string,
     *         status_message: string,
     *         origin: string,
     *         destination: string
     *     }
     * }
     */
    public function trackingData(): array
    {
        return [
            'id' => $this->id,
            'status' => $this->status,
            'pickup_method' => $this->pickup_method,
            'pickup_status' => $this->pickup_status,
            'delivery_status' => $this->delivery_status,
            'progress' => $this->deliveryProgress(),
            'courier_name' => $this->courier?->name,
            'status_label' => $this->deliveryStatusLabel(),
            'status_message' => $this->deliveryStatusMessage(),
            'return_method' => $this->return_method,
            'pickup' => [
                'pickup_status' => $this->pickup_status,
                'progress' => $this->pickupProgress(),
                'courier_name' => $this->pickupCourier?->name,
                'status_label' => $this->pickupStatusLabel(),
                'status_message' => $this->pickupStatusMessage(),
                'origin' => in_array($this->pickup_status, [
                    self::PICKUP_RETURNING,
                    self::PICKUP_RECEIVED,
                ], true) ? $this->address : 'WashUp Laundry',
                'destination' => in_array($this->pickup_status, [
                    self::PICKUP_RETURNING,
                    self::PICKUP_RECEIVED,
                ], true) ? 'WashUp Laundry' : $this->address,
            ],
        ];
    }
}
