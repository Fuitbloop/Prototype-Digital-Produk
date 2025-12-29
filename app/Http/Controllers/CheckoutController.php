<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('products.index')->with('error', 'Keranjang belanja kosong');
        }

        // Hitung total dari cart
        $total = collect($cart)->sum(function($item) {
            return $item['price'] * ($item['quantity'] ?? 1);
        });

        // Ambil semua rekening aktif
        $banks = BankAccount::where('is_active', true)->get();

        if ($banks->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Belum ada rekening bank tersedia untuk pembayaran');
        }

        return view('checkout.index', compact('cart', 'total', 'banks'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'bank_id' => 'required|exists:bank_accounts,id',
            'proof_image' => 'required|image|max:2048',
        ]);

        $cart = session()->get('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja kosong');
        }

        // Hitung total dari cart
        $total = collect($cart)->sum(function($item) {
            return $item['price'] * ($item['quantity'] ?? 1);
        });

        // Ambil data bank
        $bank = BankAccount::findOrFail($request->bank_id);

        // 1. Create Order
        $order = Order::create([
            'user_id' => Auth::id(),
            'total_price' => $total,
            'status' => 'pending',
        ]);

        // 2. Create Order Items
        foreach ($cart as $productId => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $productId,
            ]);
        }

        // 3. Upload bukti transfer
        $path = $request->file('proof_image')->store('payments', 'public');

        // 4. Create Payment
        Payment::create([
            'order_id' => $order->id,
            'bank_name' => $bank->bank_name,
            'account_number' => $bank->account_number,
            'account_name' => $bank->account_owner,
            'proof_image' => $path,
            'status' => 'pending',
        ]);

        // 5. Hapus cart
        session()->forget('cart');

        return redirect()->route('orders.show', $order->id)
            ->with('success', 'Pesanan berhasil dibuat! Silakan tunggu verifikasi pembayaran.');
    }
}
