<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\MenuItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public const DELIVERY_FEE = 10000;

    public const MAX_ITEM_QUANTITY = 50;

    public function index()
    {
        $email = Auth::guard('web')->user()->email;
        $items = Cart::where('email', $email)->orderByDesc('id')->get();
        $subtotal = $items->sum(fn ($item) => $item->price * $item->quantity);

        return view('frontend.cart', [
            'judul' => 'Keranjang Belanja - Pizza Hut',
            'items' => $items,
            'subtotal' => $subtotal,
            'deliveryFee' => $items->isNotEmpty() ? self::DELIVERY_FEE : 0,
        ]);
    }

    public function count()
    {
        if (! Auth::guard('web')->check()) {
            return response()->json(['count' => 0]);
        }

        $count = (int) Cart::where('email', Auth::guard('web')->user()->email)->sum('quantity');

        return response()->json(['count' => $count]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'itemId' => ['required', 'integer', 'exists:menuitem,itemId'],
        ]);

        $menuItem = MenuItem::findOrFail($validated['itemId']);
        if ($menuItem->status !== 'Available') {
            return $this->respond($request, false, 'Menu sedang tidak tersedia.', 422);
        }

        $email = Auth::guard('web')->user()->email;
        $existing = Cart::where('email', $email)
            ->where('itemName', $menuItem->itemName)
            ->first();

        if ($existing) {
            if ($existing->quantity >= self::MAX_ITEM_QUANTITY) {
                return $this->respond(
                    $request,
                    false,
                    'Jumlah maksimum per menu di keranjang adalah ' . self::MAX_ITEM_QUANTITY . ' porsi.',
                    422,
                    (int) $existing->quantity
                );
            }

            $newQuantity = (int) $existing->quantity + 1;
            $existing->update([
                'price' => $menuItem->price,
                'image' => $menuItem->image,
                'catName' => $menuItem->catName,
                'quantity' => $newQuantity,
                'total_price' => $menuItem->price * $newQuantity,
            ]);

            return $this->respond(
                $request,
                true,
                $menuItem->itemName . ' ditambahkan ke keranjang (' . $newQuantity . ' porsi).',
                200,
                $newQuantity
            );
        }

        Cart::create([
            'itemName' => $menuItem->itemName,
            'price' => $menuItem->price,
            'image' => $menuItem->image,
            'quantity' => 1,
            'catName' => $menuItem->catName,
            'email' => $email,
            'total_price' => $menuItem->price,
        ]);

        return $this->respond($request, true, $menuItem->itemName . ' ditambahkan ke keranjang.', 200, 1);
    }

    public function update(Request $request, Cart $cart)
    {
        $email = Auth::guard('web')->user()->email;
        abort_if($cart->email !== $email, 403);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:' . self::MAX_ITEM_QUANTITY],
        ]);

        $totalPrice = $cart->price * $validated['quantity'];
        $cart->update([
            'quantity' => $validated['quantity'],
            'total_price' => $totalPrice,
        ]);

        $count = (int) Cart::where('email', $email)->sum('quantity');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'quantity' => (int) $cart->quantity,
                'total_price' => $totalPrice,
                'count' => $count,
            ]);
        }

        return back()->with('success', 'Jumlah item diperbarui.');
    }

    public function destroy(Request $request, Cart $cart)
    {
        $email = Auth::guard('web')->user()->email;
        abort_if($cart->email !== $email, 403);

        $cart->delete();
        $count = (int) Cart::where('email', $email)->sum('quantity');

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'count' => $count,
            ]);
        }

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    private function respond(Request $request, bool $success, string $message, int $status = 200, ?int $quantity = null)
    {
        $count = (int) Cart::where('email', Auth::guard('web')->user()->email)->sum('quantity');

        if ($request->expectsJson()) {
            $payload = [
                'success' => $success,
                'message' => $message,
                'count' => $count,
            ];
            if ($quantity !== null) {
                $payload['quantity'] = $quantity;
            }

            return response()->json($payload, $status);
        }

        return back()->with($success ? 'success' : 'error', $message);
    }
}
