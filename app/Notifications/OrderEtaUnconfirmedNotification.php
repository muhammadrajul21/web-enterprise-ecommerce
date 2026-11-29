<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Notification;

class OrderEtaUnconfirmedNotification extends Notification
{
    public function __construct(
        public Order $order
    ) {}

    /**
     * Notifikasi disimpan ke database.
     */
    public function via(object $notifiable): array
    {
        return ['database'];
    }

    /**
     * Data yang disimpan dalam tabel notifications.
     */
    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'Pesanan Belum Dikonfirmasi',

            'message' => 'Pesanan ' . $this->order->order_code
                . ' telah melewati estimasi kedatangan, '
                . 'tetapi Customer belum mengonfirmasi penerimaan.',

            'order_id' => $this->order->id,

            'order_code' => $this->order->order_code,

            'customer_name' => $this->order->user?->name ?? '-',

            'estimated_delivery_end' =>
                $this->order->estimated_delivery_end?->format('Y-m-d'),

            'url' => route(
                'admin.orders.show',
                $this->order
            ),
        ];
    }
}