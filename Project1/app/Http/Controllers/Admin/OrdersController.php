<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;

class OrdersController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['orderItems.product'])
            ->orderBy('created_at', 'desc');

        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', '%' . $search . '%')
                  ->orWhere('customer_name', 'like', '%' . $search . '%')
                  ->orWhere('customer_email', 'like', '%' . $search . '%');
            });
        }

        if ($request->has('status') && $request->status != '') {
            $query->where('payment_status', $request->status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return Inertia::render('Admin/Orders', [
            'orders'  => $orders,
            'filters' => $request->only(['search', 'status']),
            'admin'   => [
                'name'  => Auth::user()->name,
                'email' => Auth::user()->email,
            ],
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => 'required|in:pending,paid,cancelled,expired',
        ]);

        $oldStatus = $order->payment_status;
        $newStatus = $validated['payment_status'];

        $updateData = ['payment_status' => $newStatus];

        if ($newStatus === 'paid' && !$order->paid_at) {
            $updateData['paid_at'] = now();
        }

        DB::beginTransaction();
        try {
            $order->update($updateData);

            $waUrl = null;

            // If the order is set to 'cancelled' and it was not previously cancelled,
            // we should return the stock.
            if ($newStatus === 'cancelled' && $oldStatus !== 'cancelled') {
                $order->load('orderItems.product');
                foreach ($order->orderItems as $item) {
                    if ($item->product) {
                        $item->product->increment('stock', $item->quantity);
                    }
                }

                // Prepare WA message for customer
                // "produk tidak dapat diproses dana anda akan dikembalikan segera"
                $customerPhone = $order->customer_phone;
                // clean up phone number to make sure it starts with country code, assumed 62
                if (str_starts_with($customerPhone, '0')) {
                    $customerPhone = '62' . substr($customerPhone, 1);
                }
                
                $message = "Halo {$order->customer_name},\n\nMohon maaf, pesanan Anda dengan No. Invoice *{$order->order_number}* telah dibatalkan. Produk tidak dapat diproses, dana anda akan dikembalikan segera.";
                
                $waUrl = "https://wa.me/{$customerPhone}?text=" . urlencode($message);
            }

            // If previously cancelled, and now set to something else, we should re-deduct stock
            if ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                $order->load('orderItems.product');
                foreach ($order->orderItems as $item) {
                    if ($item->product) {
                        $item->product->decrement('stock', $item->quantity);
                    }
                }
            }

            DB::commit();

            if ($waUrl) {
                return redirect()->back()
                    ->with('success', 'Status pembayaran diperbarui dan stok telah dikembalikan.')
                    ->with('wa_url', $waUrl);
            }

            return redirect()->back()->with('success', 'Status pembayaran berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->withErrors(['error' => 'Gagal memperbarui status: ' . $e->getMessage()]);
        }
    }
}
