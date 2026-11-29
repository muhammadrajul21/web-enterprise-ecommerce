<?php

namespace App\Console\Commands;

use App\Models\Order;
use App\Models\User;
use App\Notifications\OrderEtaUnconfirmedNotification;
use Illuminate\Console\Command;

class NotifyAdminsAboutUnconfirmedOrders extends Command
{
    protected $signature = 'app:notify-admins-about-unconfirmed-orders';

    protected $description =
        'Mengirim notifikasi kepada Admin untuk pesanan yang melewati ETA dan belum dikonfirmasi Customer.';

    public function handle(): int
    {
        // Ambil semua akun Admin yang aktif.
        $admins = User::query()
            ->where('status', 'active')
            ->whereHas('role', function ($query) {
                $query->where('name', 'admin');
            })
            ->get();

        if ($admins->isEmpty()) {
            $this->warn('Tidak ditemukan akun Admin yang aktif.');

            return self::SUCCESS;
        }

        // Cari pesanan yang ETA-nya sudah tiba atau terlewati.
        $orders = Order::query()
            ->with('user')
            ->where('status', 'shipped')
            ->whereNotNull('estimated_delivery_end')
            ->whereDate(
                'estimated_delivery_end',
                '<=',
                today()->toDateString()
            )
            // Jangan kirim pengingat penyelesaian jika komplain
            // masih open atau investigating.
            ->whereDoesntHave('complaints', function ($query) {
                $query->whereIn('status', [
                    'open',
                    'investigating',
                ]);
            })
            ->orderBy('id')
            ->get();

        $sentCount = 0;
        $skippedCount = 0;

        foreach ($orders as $order) {
            foreach ($admins as $admin) {

                // Cegah notifikasi yang sama dikirim berulang.
                $alreadyNotified = $admin->notifications()
                    ->where(
                        'type',
                        OrderEtaUnconfirmedNotification::class
                    )
                    ->where('data->order_id', $order->id)
                    ->exists();

                if ($alreadyNotified) {
                    $skippedCount++;
                    continue;
                }

                // Kirim notifikasi database kepada Admin.
                $admin->notify(
                    new OrderEtaUnconfirmedNotification($order)
                );

                $sentCount++;
            }
        }

        $this->info(
            "Notifikasi berhasil dikirim: {$sentCount}."
        );

        $this->info(
            "Notifikasi duplikat dilewati: {$skippedCount}."
        );

        $this->info(
            "Pesanan yang diperiksa: {$orders->count()}."
        );

        return self::SUCCESS;
    }
}