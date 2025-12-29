<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentVerificationController extends Controller
{
    public function index(Request $request)
    {
        // Query utama dengan eager loading
        $query = Payment::with(['order.user'])->latest();

        // Filter berdasarkan status jika ada
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Get all payments for count (untuk filter tabs)
        $allPayments = Payment::get();

        // Get filtered payments
        $filteredPayments = $query->get();

        // Hitung jumlah per status untuk filter tabs
        $pendingCount = $allPayments->where('status', 'pending')->count();
        $approvedCount = $allPayments->where('status', 'approved')->count();
        $rejectedCount = $allPayments->where('status', 'rejected')->count();

        // Pass both to view
        return view('admin.payments.index', [
            'payments' => $filteredPayments,
            'allPayments' => $allPayments,
            'pendingCount' => $pendingCount,
            'approvedCount' => $approvedCount,
            'rejectedCount' => $rejectedCount,
            'currentStatus' => $request->status
        ]);
    }

    public function approve(Payment $payment)
    {
        // Update payment status
        $payment->update(['status' => 'approved']);

        // Update order status
        $payment->order->update(['status' => 'approved']);

        return back()->with('success', 'Pembayaran berhasil disetujui');
    }

    public function reject(Payment $payment)
    {
        // Update payment status
        $payment->update(['status' => 'rejected']);

        // Update order status
        $payment->order->update(['status' => 'rejected']);

        return back()->with('success', 'Pembayaran ditolak');
    }

    public function destroy(Payment $payment)
    {
        try {
            // Hanya bisa menghapus jika status bukan pending
            if ($payment->status === 'pending') {
                return back()->with('error', 'Tidak dapat menghapus pembayaran yang masih menunggu verifikasi.');
            }

            // Hapus file bukti pembayaran jika ada
            if ($payment->proof_image && Storage::exists('public/' . $payment->proof_image)) {
                Storage::delete('public/' . $payment->proof_image);
            }

            $payment->delete();

            return redirect()->route('admin.payments.index')
                ->with('success', 'Data pembayaran berhasil dihapus.');

        } catch (\Exception $e) {
            return redirect()->route('admin.payments.index')
                ->with('error', 'Gagal menghapus data pembayaran: ' . $e->getMessage());
        }
    }
}
