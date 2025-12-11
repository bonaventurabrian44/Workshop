<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Invoice;
use App\Models\InvoiceDetail;
use App\Models\Address;
use Illuminate\Support\Facades\DB;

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
        $cart = Cart::with('items.product')->where('user_id', $user->id)->first();

        if (!$cart || $cart->items->count() == 0) {
            return response()->json(['success' => false, 'message' => 'Keranjang kosong']);
        }

        $total = $cart->items->sum(fn($i) => $i->price * $i->quantity);

        // Create invoice
        $invoice = Invoice::create([
            'invoice_code' => "INV-" . strtoupper(uniqid()),
            'user_id' => $user->id,
            'total_amount' => $total,
            'status' => 'pending'
        ]);

        foreach ($cart->items as $item) {
            InvoiceDetail::create([
                'invoice_id' => $invoice->id,
                'product_id' => $item->product_id,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'subtotal' => $item->price * $item->quantity
            ]);
        }

        // Hapus cart
        CartItem::where('cart_id', $cart->id)->delete();

        // Midtrans token
        \Midtrans\Config::$serverKey = env('MIDTRANS_SERVER_KEY');
        \Midtrans\Config::$isProduction = false;
        \Midtrans\Config::$isSanitized = true;

        $params = [
            'transaction_details' => [
                'order_id' => $invoice->invoice_code,
                'gross_amount' => $total,
            ],
            'customer_details' => [
                'first_name' => $user->fullname ?? $user->name,
                'email' => $user->email,
            ]
        ];

        $snapToken = \Midtrans\Snap::getSnapToken($params);

        return response()->json([
            'success' => true,
            'invoice_id' => $invoice->id,
            'snap_token' => $snapToken
        ]);
    }



}
