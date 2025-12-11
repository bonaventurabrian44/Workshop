<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Produk;

class CartController extends Controller
{
    // Ambil cart user
    private function getUserCart()
    {
        $user = auth()->user();

        // Buat cart jika belum ada
        return Cart::firstOrCreate(['user_id' => $user->id]);
    }

    // Tambah item ke cart
    public function add(Request $request)
    {

        $request->validate([
            'product_id' => 'required|exists:tblproduk,id_produk',
            'quantity'   => 'required|integer|min:1',
        ]);

        $cart = Cart::firstOrCreate(['user_id' => auth()->id()]);

        $product = Produk::findOrFail($request->product_id);

        $item = CartItem::where('cart_id', $cart->id)
                        ->where('product_id', $request->product_id)
                        ->first();

        if ($item) {
            $item->quantity += $request->quantity;
            $item->save();
        } else {
            CartItem::create([
                'cart_id'    => $cart->id,
                'product_id' => $product->id_produk,
                'quantity'   => $request->quantity,
                'price'      => $product->harga,
            ]);
        }

        return response()->json(['success' => true]);
    }


    // Tampil halaman cart
    public function index()
    {
        // Buat cart jika belum ada
        $cart = Cart::firstOrCreate(
            ['user_id' => auth()->id()],
            ['total' => 0]
        );

        // Load relasi items + product
        $cart->load('items.product');

        return view('cart', compact('cart'));
    }

    // Hapus item
    public function delete($id)
    {
        $item = CartItem::where('id', $id)
            ->whereHas('cart', function ($q) {
                $q->where('user_id', auth()->id());
            })
            ->first();

        if (!$item) {
            return response()->json(['success' => false, 'message' => 'Item not found']);
        }

        $item->delete();

        return response()->json(['success' => true]);
    }

    // Update jumlah item
    public function update(Request $request)
    {
        $request->validate([
            'item_id'  => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $item = CartItem::where('id', $request->item_id)
                        ->whereHas('cart', function ($q) {
                            $q->where('user_id', auth()->id());
                        })
                        ->first();

        if (!$item) {
            return response()->json(['success' => false], 404);
        }

        $item->quantity = $request->quantity;
        $item->save();

        return response()->json(['success' => true]);
    }


}

