<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function review(Request $request)
    {
        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'selected_items' => ['required', 'array', 'min:1'],
                'selected_items.*' => ['integer'],
                'payment_mode' => ['required', 'in:Cash,QRIS'],
            ], [
                'selected_items.required' => 'Pilih minimal satu menu di keranjang sebelum checkout.',
                'payment_mode.in' => 'Metode pembayaran yang tersedia adalah Cash atau QRIS.',
            ]);

            $selectedIds = $validated['selected_items'];
            $paymentMode = $validated['payment_mode'];

            $request->session()->put([
                'checkout.selected_items' => $selectedIds,
                'checkout.payment_mode' => $paymentMode,
            ]);
        } else {
            $selectedIds = (array) old('selected_items', $request->session()->get('checkout.selected_items', []));
            $paymentMode = (string) old('payment_mode', $request->session()->get('checkout.payment_mode', 'Cash'));

            if (empty($selectedIds)) {
                return redirect()->route('cart.index')
                    ->with('error', 'Pilih minimal satu menu di keranjang sebelum checkout.');
            }
        }

        $user = Auth::guard('web')->user();
        $items = Cart::where('email', $user->email)
            ->whereIn('id', $selectedIds)
            ->get();

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Item keranjang tidak ditemukan.');
        }

        $subtotal = $items->sum(fn ($item) => $item->price * $item->quantity);
        $deliveryFee = CartController::DELIVERY_FEE;
        $total = $subtotal + $deliveryFee;

        return view('frontend.order_review', [
            'judul' => 'Konfirmasi Pengiriman - Pizza Hut',
            'user' => $user,
            'items' => $items,
            'paymentMode' => in_array($paymentMode, ['Cash', 'QRIS'], true) ? $paymentMode : 'Cash',
            'subtotal' => $subtotal,
            'deliveryFee' => $deliveryFee,
            'total' => $total,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'contact' => ['required', 'string', 'min:10', 'max:15'],
            'address' => ['required', 'string', 'max:200'],
            'order_note' => ['nullable', 'string', 'max:255'],
            'payment_mode' => ['required', 'in:Cash,QRIS'],
            'selected_items' => ['required', 'array', 'min:1'],
            'selected_items.*' => ['integer'],
        ]);

        $user = Auth::guard('web')->user();
        $cartItems = Cart::where('email', $user->email)
            ->whereIn('id', $validated['selected_items'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang kosong atau item sudah diproses.');
        }

        $order = DB::transaction(function () use ($validated, $user, $cartItems) {
            $subtotal = $cartItems->sum(fn ($item) => $item->price * $item->quantity);
            $grandTotal = $subtotal + CartController::DELIVERY_FEE;

            $order = Order::create([
                'email' => $user->email,
                'firstName' => $validated['firstName'],
                'lastName' => $validated['lastName'],
                'phone' => $validated['contact'],
                'address' => $validated['address'],
                'pmode' => $validated['payment_mode'],
                'payment_status' => 'Pending',
                'sub_total' => $subtotal,
                'grand_total' => $grandTotal,
                'order_status' => 'Pending',
                'note' => $validated['order_note'] ?? '',
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->order_id,
                    'itemName' => $item->itemName,
                    'image' => $item->image,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'total_price' => $item->price * $item->quantity,
                ]);
            }

            Cart::where('email', $user->email)
                ->whereIn('id', $cartItems->pluck('id'))
                ->delete();

            return $order;
        });

        $request->session()->forget(['checkout.selected_items', 'checkout.payment_mode']);

        return redirect()->route('orders.confirm', $order->order_id)
            ->with('success', 'Pesanan berhasil dibuat.');
    }

    public function confirm(Order $order)
    {
        abort_if($order->email !== Auth::guard('web')->user()->email, 403);
        $order->load('items');

        return view('frontend.order_confirm', [
            'judul' => 'Pesanan Berhasil - Pizza Hut',
            'order' => $order,
        ]);
    }

    public function index(Request $request)
    {
        $status = $request->query('status', 'All');
        $allowedStatuses = ['All', 'Pending', 'Processing', 'On the way', 'Completed', 'Cancelled'];
        if (! in_array($status, $allowedStatuses, true)) {
            $status = 'All';
        }

        $email = Auth::guard('web')->user()->email;

        $rawCounts = Order::where('email', $email)
            ->select('order_status', DB::raw('COUNT(*) as total'))
            ->groupBy('order_status')
            ->pluck('total', 'order_status');

        $statusCounts = [];
        foreach (['Pending', 'Processing', 'On the way', 'Completed', 'Cancelled'] as $st) {
            $statusCounts[$st] = (int) ($rawCounts[$st] ?? 0);
        }

        $query = Order::with('items')
            ->where('email', $email)
            ->orderByDesc('order_date');

        if ($status !== 'All') {
            $query->where('order_status', $status);
        }

        $orders = $query->get();

        return view('frontend.orders', [
            'judul' => 'Riwayat Pesanan - Pizza Hut',
            'orders' => $orders,
            'activeStatus' => $status,
            'statuses' => $allowedStatuses,
            'statusCounts' => $statusCounts,
        ]);
    }

    public function statusJson(Order $order)
    {
        abort_if($order->email !== Auth::guard('web')->user()->email, 403);

        return response()->json([
            'order_id' => $order->order_id,
            'order_status' => $order->order_status,
            'payment_status' => $order->payment_status,
        ]);
    }

    public function qrisScan(Request $request)
    {
        $orderId = (int) $request->query('order', 0);
        if ($orderId > 0) {
            $order = Order::find($orderId);
            if ($order && $order->pmode === 'QRIS' && $order->order_status !== 'Cancelled') {
                $updates = ['payment_status' => 'Successful'];
                if ($order->order_status === 'Pending') {
                    $updates['order_status'] = 'Processing';
                }
                $order->update($updates);
            }
        }

        return view('frontend.qris_scan');
    }

    public function cancel(Request $request, Order $order)
    {
        abort_if($order->email !== Auth::guard('web')->user()->email, 403);

        if (in_array($order->order_status, ['Completed', 'Cancelled'], true)) {
            return back()->with('error', 'Pesanan yang sudah selesai atau dibatalkan tidak dapat dibatalkan lagi.');
        }

        $validated = $request->validate([
            'cancel_reason' => ['required', 'string', 'max:255'],
        ]);

        $order->update([
            'order_status' => 'Cancelled',
            'payment_status' => 'Rejected',
            'cancel_reason' => $validated['cancel_reason'],
        ]);

        return redirect()->route('orders.index')
            ->with('success', 'Pesanan #' . $order->order_id . ' berhasil dibatalkan.');
    }
}
