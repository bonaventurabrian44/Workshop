<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Models\Address;
use Illuminate\Support\Facades\DB;
use Midtrans\Config;
use Midtrans\Snap;
use Illuminate\Support\Str;

class CheckoutController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        // Ambil cart user
        $cart = Cart::with('items.product')->where('user_id', $user->id)->first();

        if (!$cart || $cart->items->count() == 0) {
            return redirect()->route('cart.page')->with('error', 'Keranjang masih kosong');
        }

        // Ambil alamat user untuk dipilih saat checkout
        $addresses = Address::where('user_id', $user->id)->get();

        return view('checkout', compact('cart', 'addresses'));
    }

    public function pay(Request $request)
    {
        $user = auth()->user();
        $cart = $user->cart()->with('items.product')->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'success' => false,
                'message' => 'Cart kosong'
            ]);
        }

        DB::beginTransaction();

        try {
            $total = $cart->items->sum(fn($i) => $i->price * $i->quantity);

            $invoice = Invoice::create([
                'user_id' => $user->id,
                'address_id' => $request->address_id,
                'order_number' => 'INV-' . date('Ymd') . '-' . strtoupper(Str::random(5)),
                'total_amount' => $total,
                'status' => 'pending',
            ]);

            // 🔥 SIMPAN DETAIL PRODUK
            foreach ($cart->items as $item) {
                InvoiceDetail::create([
                    'invoice_id' => $invoice->id,
                    'product_id' => $item->product_id,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->price * $item->quantity,
                ]);
            }

            // Midtrans
            \Midtrans\Config::$serverKey = config('midtrans.server_key');
            \Midtrans\Config::$isProduction = config('midtrans.is_production');

            $snapToken = \Midtrans\Snap::getSnapToken([
                'transaction_details' => [
                    'order_id' => $invoice->order_number,
                    'gross_amount' => $total,
                ],
                'customer_details' => [
                    'first_name' => $user->name,
                    'email' => $user->email,
                ],
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'snap_token' => $snapToken,
                'invoice_id' => $invoice->id
            ]);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }






}
