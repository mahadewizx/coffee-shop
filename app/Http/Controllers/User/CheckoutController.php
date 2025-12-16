<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = Cart::with('product')->where('user_id', Auth::id())->get();

        if ($cart->isEmpty()) {
            return redirect()->route('user.dashboard')->with('error', 'Keranjang kosong!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item->qty * $item->product->price;
        }

        return view('user.checkout', compact('cart', 'total'));
    }

    public function process(Request $request)
{
    // Ambil data keranjang belanjaan
    $cart = Cart::with('product')->where('user_id', Auth::id())->get();

    if ($cart->isEmpty()) {
        return redirect()->route('user.dashboard')->with('error', 'Keranjang kosong!');
    }

    // Hitung total harga
    $total = 0;
    foreach ($cart as $item) {
        $total += $item->qty * $item->product->price;
    }

    // Validasi input
    $request->validate([
        'name'           => 'required|string|max:255',
        'address'        => 'required|string|max:255',
        'phone'          => 'required|digits_between:10,15',
        'payment_method' => 'required|in:transfer,qr,cash',  // Menambahkan 'cash' pada validasi
        'cash_amount'    => 'nullable|numeric|min:' . $total,  // Validasi cash_amount
    ]);

    // Cek jika metode pembayaran adalah cash, apakah uang yang diterima cukup
    if ($request->payment_method === 'cash') {
        $cashAmount = $request->cash_amount;
        if ($cashAmount < $total) {
            return back()->with('error', 'Uang yang diterima kurang dari total pembayaran!');
        }
    }

    // Lanjutkan proses checkout
    $transaction = Transaction::create([
        'user_id'     => Auth::id(),
        'invoice'     => 'INV-' . strtoupper(uniqid()),
        'total_price' => $total,
        'items'       => $cart->toArray(),
    ]);

    // Menyimpan detail transaksi dengan cash_amount jika pembayaran cash
    $transaction->detail()->create([
        'name'    => $request->name,
        'address' => $request->address,
        'phone'   => $request->phone,
        'payment' => $request->payment_method,
        'cash_amount' => $request->cash_amount ?? null,  // Menyimpan uang yang diterima jika pembayaran cash
    ]);

    // Mengurangi stok produk
    foreach ($cart as $item) {
        $product = $item->product;
        $product->stock -= $item->qty;
        if ($product->stock < 0) $product->stock = 0;
        $product->save();
    }

    // Hapus cart setelah checkout berhasil
    Cart::where('user_id', Auth::id())->delete();

    return redirect()->route('user.transactions.struk', $transaction->id)
                     ->with('success', 'Checkout berhasil!');
}


    public function buyNow(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'size'       => 'required|in:S,M,L',
            'qty'        => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stock <= 0) {
            return back()->with('error', 'Produk habis, tidak bisa ditambahkan!');
        }

        $cartItem = Cart::where('user_id', Auth::id())
                        ->where('product_id', $product->id)
                        ->where('size', $request->size)
                        ->first();

        if ($cartItem) {
            $newQty = $cartItem->qty + $request->qty;
            if ($newQty > $product->stock) {
                return back()->with('error', "Stok {$product->name} hanya tersisa {$product->stock}, tidak bisa menambahkan {$request->qty}.");
            }
            $cartItem->qty = $newQty;
            $cartItem->save();
        } else {
            if ($request->qty > $product->stock) {
                return back()->with('error', "Stok {$product->name} hanya tersisa {$product->stock}, tidak bisa menambahkan {$request->qty}.");
            }

            Cart::create([
                'user_id'    => Auth::id(),
                'product_id' => $product->id,
                'size'       => $request->size,
                'qty'        => $request->qty,
                'price'      => match ($request->size) {
                    'S' => $product->price_s,
                    'M' => $product->price_m,
                    'L' => $product->price_l,
                }
            ]);
        }

        return redirect()->route('user.checkout');
    }

    public function updateCartItem(Request $request, Cart $cart)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        if ($cart->user_id !== Auth::id()) abort(403);

        $product = $cart->product;
        if ($request->qty > $product->stock) {
            return back()->with('error', "Jumlah tidak boleh melebihi stok {$product->stock}.");
        }

        $cart->qty = $request->qty;
        $cart->save();

        return back()->with('success', 'Qty berhasil diperbarui!');
    }

    public function removeCartItem(Cart $cart)
    {
        if ($cart->user_id !== Auth::id()) abort(403);

        $cart->delete();

        return back()->with('success', 'Produk berhasil dihapus!');
    }
}
