<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Menampilkan halaman keranjang belanja
     */
    public function index()
    {
        $user = Auth::user();

        // Ambil cart user beserta item dan data produk
        $cart = Cart::with(['items.product'])
            ->firstOrCreate([
                'user_id' => $user->id
            ]);

        // Hitung total harga seluruh item
        $total = $cart->items->sum(function ($item) {
            return $item->quantity * ($item->product->price ?? 0);
        });

        return view('cart.index', compact('cart', 'total'));
    }

    /**
     * Menambahkan produk ke keranjang
     */
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity'   => 'required|integer|min:1',
        ]);

        $user = Auth::user();

        // Cari atau buat cart milik user
        $cart = Cart::firstOrCreate([
            'user_id' => $user->id
        ]);

        // Cek apakah produk sudah ada di cart
        $cartItem = CartItem::where('cart_id', $cart->id)
            ->where('product_id', $request->product_id)
            ->first();

        if ($cartItem) {
            // Jika sudah ada, tambah quantity
            $cartItem->quantity += $request->quantity;
            $cartItem->save();
        } else {
            // Jika belum ada, buat item baru
            CartItem::create([
                'cart_id'   => $cart->id,
                'product_id'=> $request->product_id,
                'quantity'  => $request->quantity,
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    /**
     * Update jumlah produk di keranjang
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $cartItem = CartItem::whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->findOrFail($id);

        $cartItem->update([
            'quantity' => $request->quantity
        ]);

        return redirect()
            ->back()
            ->with('success', 'Jumlah produk berhasil diubah!');
    }

    /**
     * Hapus produk dari keranjang
     */
    public function destroy($id)
    {
        $cartItem = CartItem::whereHas('cart', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->findOrFail($id);

        $cartItem->delete();

        return redirect()
            ->back()
            ->with('success', 'Produk berhasil dihapus dari keranjang.');
    }
}