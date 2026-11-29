<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\ShipmentUpdate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    /**
     * Menampilkan daftar order.
     */
    public function index(Request $request)
    {
        $query = Order::with([
            'user',
            'payments',
        ])->latest();

        // Filter status order
        if ($request->filled('status')) {
            $query->where(
                'status',
                $request->status
            );
        }

        // Search berdasarkan order code / nama customer
        if ($request->filled('search')) {

            $search = $request->search;

            $query->where(function ($q) use ($search) {

                $q->where(
                    'order_code',
                    'like',
                    '%' . $search . '%'
                )

                    ->orWhereHas(
                        'user',
                        function ($userQuery) use ($search) {

                            $userQuery->where(
                                'name',
                                'like',
                                '%' . $search . '%'
                            );
                        }
                    );
            });
        }

        $orders = $query
            ->paginate(10)
            ->withQueryString();

        return view(
            'admin.orders.index',
            compact('orders')
        );
    }


    /**
     * Menampilkan detail order.
     */
    public function show(Order $order)
    {
        $order->load([
            'user',
            'voucher',
            'items.variant.product',
            'payments.verifier',
            'shipmentUpdates.updatedBy',
            'complaints',
        ]);

        return view(
            'admin.orders.show',
            compact('order')
        );
    }
    /**
     * Admin menyelesaikan pesanan secara manual
     * setelah ETA terlewati dengan bukti foto kurir.
     */
    public function complete(Request $request, Order $order)
    {
        $validated = $request->validate([
            'proof_image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:5120',
            ],

            'note' => [
                'nullable',
                'string',
                'max:1000',
            ],
        ]);

        $proofPath = null;

        try {
            $result = DB::transaction(function () use (
                $request,
                $order,
                $validated,
                &$proofPath
            ) {
                $lockedOrder = Order::query()
                    ->lockForUpdate()
                    ->findOrFail($order->id);

                // Hanya pesanan Shipped yang bisa diselesaikan.
                if ($lockedOrder->status !== 'shipped') {
                    return 'invalid_status';
                }
                // Pesanan dengan komplain aktif tidak boleh diselesaikan.
                $hasActiveComplaint = $lockedOrder->complaints()
                    ->whereIn('status', ['open', 'investigating'])
                    ->exists();

                if ($hasActiveComplaint) {
                    return 'active_complaint';
                }

                // ETA akhir wajib sudah terlewati.
                if (
                    !$lockedOrder->estimated_delivery_end
                    || now()->toDateString()
                    <= $lockedOrder->estimated_delivery_end->toDateString()
                ) {
                    return 'eta_not_passed';
                }

                // Simpan foto bukti kurir.
                $proofPath = $request->file('proof_image')
                    ->store('shipment-proofs', 'local');

                if (!$proofPath) {
                    throw new \RuntimeException(
                        'Gagal menyimpan foto bukti pengiriman.'
                    );
                }

                $completedAt = now();

                // Simpan bukti sebagai catatan internal Admin.
                ShipmentUpdate::create([
                    'order_id' => $lockedOrder->id,
                    'updated_by' => auth()->id(),
                    'status' => 'admin_completed',
                    'note' => $validated['note']
                        ?? 'Penyelesaian manual oleh Admin berdasarkan bukti kurir.',
                    'proof_image' => $proofPath,
                    'occurred_at' => $completedAt,
                ]);

                // Ubah status pesanan.
                $lockedOrder->update([
                    'status' => 'completed',
                    'completed_at' => $completedAt,
                    'completion_reason' => 'admin_manual',
                ]);

                return 'completed';
            });
        } catch (\Throwable $exception) {
            if ($proofPath) {
                Storage::disk('local')->delete($proofPath);
            }

            throw $exception;
        }

        if ($result !== 'completed') {
            if ($proofPath) {
                Storage::disk('public')->delete($proofPath);
            }

            if ($result === 'invalid_status') {
                return back()->with(
                    'error',
                    'Hanya pesanan Shipped yang dapat diselesaikan.'
                );
            }

            if ($result === 'active_complaint') {
                return back()->with(
                    'error',
                    'Pesanan tidak dapat diselesaikan karena masih memiliki komplain aktif.'
                );
            }

            if ($result === 'eta_not_passed') {
                return back()->with(
                    'error',
                    'Pesanan hanya dapat diselesaikan setelah tanggal ETA akhir terlewati.'
                );
            }
        }

        return back()->with(
            'success',
            'Pesanan berhasil diselesaikan secara manual oleh Admin.'
        );
    }
    /**
     * Menampilkan foto bukti penyelesaian secara privat.
     * Hanya Admin yang dapat mengakses melalui route ini.
     */
    public function completionProof(Order $order)
    {
        $proof = $order->shipmentUpdates()
            ->where('status', 'admin_completed')
            ->whereNotNull('proof_image')
            ->latest('occurred_at')
            ->first();

        abort_unless($proof, 404);

        $disk = Storage::disk('local');

        abort_unless(
            $disk->exists($proof->proof_image),
            404
        );

        return $disk->response(
            $proof->proof_image,
            null,
            [
                'Content-Type' => $disk->mimeType($proof->proof_image)
                    ?? 'application/octet-stream',
                'Cache-Control' => 'private, no-store',
            ],
            'inline'
        );
    }
}
