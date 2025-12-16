<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    // ================== INDEX ==================
    public function index()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $total = $cartItems->sum(fn ($item) => $item->qty * $item->product->price);

        return view('user.cart', compact('cartItems', 'total'));
    }

    // ================== STORE ==================
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'qty'        => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        $cart = Cart::where('user_id', auth()->id())
            ->where('product_id', $request->product_id)
            ->first();

        $newQty = $request->qty + ($cart?->qty ?? 0);

        if ($newQty > $product->stock) {
            return $request->wantsJson()
                ? response()->json([
                    'success' => false,
                    'message' => 'Stok tidak cukup. Maksimal: ' . $product->stock
                ], 422)
                : back()->with('error', 'Stok tidak cukup. Maksimal: ' . $product->stock);
        }

        if ($cart) {
            $cart->update(['qty' => $newQty]);
        } else {
            Cart::create([
                'user_id'    => auth()->id(),
                'product_id' => $product->id,
                'qty'        => $request->qty,
            ]);
        }

        return $request->wantsJson()
            ? response()->json([
                'success'   => true,
                'message'   => 'Produk ditambahkan ke keranjang',
                'totalQty'  => Cart::where('user_id', auth()->id())->sum('qty')
            ])
            : back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    // ================== UPDATE ==================
    public function update(Request $request, Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) abort(403);

        $request->validate([
            'qty' => 'required|integer|min:1'
        ]);

        $product = $cart->product;

        if ($request->qty > $product->stock) {
            return $request->wantsJson()
                ? response()->json([
                    'success' => false,
                    'message' => 'Stok tidak cukup. Maksimal: ' . $product->stock
                ], 422)
                : back()->with('error', 'Stok tidak cukup. Maksimal: ' . $product->stock);
        }

        $cart->update(['qty' => $request->qty]);

        return $request->wantsJson()
            ? response()->json(['success' => true])
            : back()->with('success', 'Jumlah berhasil diperbarui.');
    }

    // ================== DESTROY ==================
    public function destroy(Cart $cart)
    {
        if ($cart->user_id !== auth()->id()) abort(403);

        $cart->delete();

        return request()->wantsJson()
            ? response()->json(['success' => true])
            : back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
