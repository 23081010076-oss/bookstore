<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    public function show(Order $order)
    {
        // Pastikan user hanya bisa akses payment ordernya sendiri
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        // Jika sudah dibayar, redirect ke order detail
        if ($order->payment_status !== 'unpaid') {
            return redirect()->route('orders.index')
                ->with('error', 'Pesanan ini sudah dibayar.');
        }

        return view('orders.payment', compact('order'));
    }

    public function submit(Request $request, Order $order)
    {
        // Pastikan user hanya bisa submit payment ordernya sendiri
        if ($order->user_id !== auth()->id()) {
            abort(403, 'Unauthorized access');
        }

        // Validasi
        $request->validate([
            'payment_method' => 'required|string|in:bank_transfer,e_wallet,cash',
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'payment_notes' => 'nullable|string|max:500',
        ]);

        // Upload bukti pembayaran
        if ($request->hasFile('payment_proof')) {
            $file = $request->file('payment_proof');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('payments', $filename, 'public');

            // Update order
            $order->update([
                'payment_method' => $request->payment_method,
                'payment_proof' => $path,
                'payment_date' => now(),
                'payment_notes' => $request->payment_notes,
                'payment_status' => 'paid',
            ]);

            return redirect()->route('orders.index')
                ->with('success', 'Bukti pembayaran berhasil dikirim. Menunggu verifikasi admin.');
        }

        return back()->with('error', 'Gagal mengupload bukti pembayaran.');
    }

    public function verify(Order $order)
    {
        // Update payment status dan order status
        $order->update([
            'payment_status' => 'verified',
            'status' => 'processing',
        ]);

        return back()->with('success', 'Pembayaran berhasil diverifikasi. Order akan diproses.');
    }

    public function reject(Request $request, Order $order)
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        // Reset payment data
        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $order->update([
            'payment_status' => 'unpaid',
            'payment_proof' => null,
            'payment_date' => null,
            'payment_notes' => $request->rejection_reason,
        ]);

        return back()->with('success', 'Pembayaran ditolak. User dapat mengupload ulang bukti pembayaran.');
    }
}
