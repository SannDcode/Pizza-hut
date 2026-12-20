<?php

namespace App\Http\Controllers\Backend;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $statusFilter = trim((string) $request->query('statusFilter', ''));
        $searchOrderId = trim((string) $request->query('searchOrderId', ''));

        $query = Order::with(['user', 'items'])->orderByDesc('order_id');

        if ($statusFilter !== '') {
            $query->where('order_status', $statusFilter);
        }

        if ($searchOrderId !== '') {
            $query->where('order_id', 'like', "%{$searchOrderId}%");
        }

        return view('backend.order.index', [
            'judul' => 'Manajemen Pesanan',
            'orders' => $query->get(),
            'statusFilter' => $statusFilter,
            'searchOrderId' => $searchOrderId,
        ]);
    }

    public function show(Order $order)
    {
        $order->load(['items', 'user']);

        return view('backend.order.show', [
            'judul' => 'Detail Pesanan #' . $order->order_id,
            'order' => $order,
        ]);
    }

    public function updateStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'order_status' => ['required', 'in:Pending,Processing,On the way,Completed,Cancelled'],
            'cancel_reason' => ['nullable', 'string', 'max:255'],
        ]);

        if ($validated['order_status'] === 'Cancelled' && trim((string) ($validated['cancel_reason'] ?? '')) === '') {
            return back()
                ->withInput()
                ->withErrors(['cancel_reason' => 'Alasan pembatalan wajib diisi saat status Cancelled.']);
        }

        $newStatus = $validated['order_status'];
        $autoPaymentStatus = match ($newStatus) {
            'Cancelled' => 'Rejected',
            'Completed' => 'Successful',
            'Processing', 'On the way' => $order->pmode === 'QRIS'
                ? 'Successful'
                : ($order->payment_status === 'Successful' ? 'Successful' : 'Pending'),
            default => $order->payment_status === 'Successful' ? 'Successful' : 'Pending',
        };

        $order->update([
            'order_status' => $newStatus,
            'payment_status' => $autoPaymentStatus,
            'cancel_reason' => $newStatus === 'Cancelled'
                ? $validated['cancel_reason']
                : null,
        ]);

        return redirect()->route('backend.order.show', $order->order_id)
            ->with('success', 'Status pesanan #' . $order->order_id . ' diperbarui ke tahap ' . $newStatus . ' (Pembayaran: ' . $autoPaymentStatus . ').');
    }

    public function updatePaymentStatus(Request $request, Order $order)
    {
        $validated = $request->validate([
            'payment_status' => ['required', 'in:Pending,Successful,Rejected'],
        ]);

        $order->update([
            'payment_status' => $validated['payment_status'],
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'payment_status' => $order->payment_status,
            ]);
        }

        return redirect()->route('backend.order.show', $order->order_id)
            ->with('success', 'Status pembayaran diperbarui menjadi ' . $validated['payment_status'] . '.');
    }

    public function formOrder()
    {
        return view('backend.laporan.form_order', [
            'judul' => 'Laporan Data Pesanan',
        ]);
    }

    public function cetakOrder(Request $request)
    {
        if ($request->isMethod('get') && ! $request->filled('tanggal_awal')) {
            return redirect()->route('backend.laporan.formorder');
        }

        $validated = $request->validate([
            'tanggal_awal' => ['required', 'date'],
            'tanggal_akhir' => ['required', 'date', 'after_or_equal:tanggal_awal'],
        ]);

        $cetak = Order::with(['items', 'user'])
            ->whereBetween('order_date', [
                $validated['tanggal_awal'] . ' 00:00:00',
                $validated['tanggal_akhir'] . ' 23:59:59',
            ])
            ->orderByDesc('order_date')
            ->get();

        $totalPendapatan = $cetak->where('payment_status', 'Successful')->sum('grand_total');

        return view('backend.laporan.cetak_order', [
            'judul' => 'Laporan Data Pesanan & Pendapatan',
            'tanggalAwal' => $validated['tanggal_awal'],
            'tanggalAkhir' => $validated['tanggal_akhir'],
            'cetak' => $cetak,
            'totalPendapatan' => $totalPendapatan,
        ]);
    }
}
