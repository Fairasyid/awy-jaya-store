<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    /**
     * Single-product order page.
     */
    public function create(Product $product)
    {
        $product->load('category');

        return Inertia::render('Order', [
            'product' => $product,
        ]);
    }

    /**
     * Cart / multi-product checkout page.
     */
    public function checkout()
    {
        return Inertia::render('Checkout');
    }

    /**
     * Midtrans payment notification webhook (kept in case it is still needed).
     * This is now a no-op since ordering is done via WhatsApp.
     */
    public function notification(Request $request)
    {
        return response()->json(['message' => 'OK']);
    }

    /**
     * Order status page (kept for backward compatibility with existing links).
     */
    public function status(Order $order)
    {
        $order->load(['product.category', 'orderItems.product']);

        return Inertia::render('OrderStatus', [
            'order' => $order,
        ]);
    }
    /**
     * Store the order, reduce stock, and return WhatsApp redirect URL.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name' => 'required|string|max:255',
            'customer_phone' => 'required|string|max:20',
            'customer_address' => 'required|string',
            'delivery_time' => 'required|date',
            'payment_method' => 'required|string|in:whatsapp,qris,bank',
            'items' => 'required|array',
            'items.*.id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
        ]);

        DB::beginTransaction();

        try {
            $orderNumber = 'ORD-' . strtoupper(Str::random(8));
            
            // Calculate totals
            $subtotal = 0;
            $itemsData = [];
            
            foreach ($validated['items'] as $item) {
                $product = Product::lockForUpdate()->findOrFail($item['id']);
                
                if ($product->stock < $item['quantity']) {
                    throw new \Exception("Stock for product {$product->name} is insufficient.");
                }
                
                $itemSubtotal = $product->price * $item['quantity'];
                $subtotal += $itemSubtotal;
                
                $itemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'subtotal' => $itemSubtotal,
                    'product' => $product,
                ];
            }
            
            $tax = $subtotal * 0.11;
            $totalAmount = $subtotal + $tax;

            // Create Order
            $order = Order::create([
                'order_number' => $orderNumber,
                'customer_name' => $validated['customer_name'],
                'customer_email' => 'whatsapp@order.com', // Placeholder
                'customer_phone' => $validated['customer_phone'],
                'customer_address' => $validated['customer_address'],
                'delivery_time' => $validated['delivery_time'],
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total_amount' => $totalAmount,
                'payment_method' => $validated['payment_method'],
                'payment_status' => 'pending',
            ]);

            // Create Order Items and reduce stock
            $itemListStr = [];
            foreach ($itemsData as $data) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $data['product_id'],
                    'quantity' => $data['quantity'],
                    'unit_price' => $data['unit_price'],
                    'subtotal' => $data['subtotal'],
                ]);
                
                $data['product']->decrement('stock', $data['quantity']);
                $itemListStr[] = "{$data['product']->name} x{$data['quantity']}";
            }

            DB::commit();

            // Construct WhatsApp URL
            $waNumber = env('WHATSAPP_NUMBER', '6281327370987');
            
            $paymentMethodLabel = match($validated['payment_method']) {
                'qris' => 'QRIS',
                'bank' => 'Transfer Bank',
                default => 'Cash/WA',
            };

            $message = "Halo, saya ingin pesan produk:\n" . implode("\n", $itemListStr) . "\n\n" .
                       "Nama: {$validated['customer_name']}\n" .
                       "No WA: {$validated['customer_phone']}\n" .
                       "Alamat: {$validated['customer_address']}\n" .
                       "Waktu Kirim: {$validated['delivery_time']}\n" .
                       "Metode Pembayaran: {$paymentMethodLabel}\n" .
                       "Order ID: {$orderNumber}\n" .
                       "Total Pembayaran: Rp " . number_format($totalAmount, 0, ',', '.');
                       
            $waUrl = "https://wa.me/{$waNumber}?text=" . urlencode($message);

            return response()->json([
                'success' => true,
                'wa_url' => $waUrl,
                'order_id' => $order->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 422);
        }
    }
}
