<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CartController extends Controller
{
    public function index(): View
    {
        return view('cart.index', $this->cartViewData());
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'quantity' => ['nullable', 'integer', 'min:1', 'max:999'],
        ]);

        $product = Product::findOrFail($validated['product_id']);
        $quantity = (int) ($validated['quantity'] ?? 1);

        if (! $product->is_active || $product->stock < 1) {
            return back()->with('error', 'This product is currently unavailable.');
        }

        $cart = session()->get('cart', []);
        $currentQuantity = (int) ($cart[$product->id]['quantity'] ?? 0);
        $newQuantity = min($product->stock, $currentQuantity + $quantity);

        $cart[$product->id] = [
            'product_id' => $product->id,
            'quantity' => $newQuantity,
        ];

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', $product->name . ' added to cart.');
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:0', 'max:999'],
        ]);

        $cart = session()->get('cart', []);
        $quantity = min($product->stock, (int) $validated['quantity']);

        if ($quantity < 1) {
            unset($cart[$product->id]);
        } else {
            $cart[$product->id] = [
                'product_id' => $product->id,
                'quantity' => $quantity,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Cart updated successfully.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $cart = session()->get('cart', []);
        unset($cart[$product->id]);

        session()->put('cart', $cart);

        return redirect()->route('cart.index')->with('success', 'Item removed from cart.');
    }

    public function clear(): RedirectResponse
    {
        session()->forget('cart');

        return redirect()->route('cart.index')->with('success', 'Cart cleared.');
    }

    public function checkout(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:20'],
            'shipping_address' => ['required', 'string', 'max:1000'],
            'payment_method' => ['required', 'in:' . implode(',', Order::PAYMENT_METHODS)],
        ]);

        $cart = $this->resolvedCartItems();

        if ($cart['items']->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your cart is empty.');
        }

        $order = DB::transaction(function () use ($validated, $cart) {
            $order = Order::create([
                'order_number' => 'ORD-' . now()->format('YmdHis') . '-' . Str::upper(Str::random(4)),
                'customer_name' => $validated['customer_name'],
                'customer_email' => $validated['customer_email'],
                'customer_phone' => $validated['customer_phone'] ?? null,
                'shipping_address' => $validated['shipping_address'],
                'status' => 'pending',
                'payment_status' => 'pending',
                'payment_method' => $validated['payment_method'],
                'transaction_id' => 'PAY-' . Str::upper(Str::random(12)),
                'ordered_at' => now(),
                'total_amount' => $cart['total'],
            ]);

            foreach ($cart['items'] as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'product_name' => $item['product']->name,
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['product']->price,
                    'subtotal' => $item['subtotal'],
                ]);

                $item['product']->decrement('stock', $item['quantity']);
            }

            return $order;
        });

        session()->forget('cart');

        return redirect()->route('payments.show', $order)->with('success', 'Order created. Please complete payment.');
    }

    private function cartItemsCollection()
    {
        $cart = session()->get('cart', []);
        $productIds = array_keys($cart);

        if (empty($productIds)) {
            return collect();
        }

        $products = Product::with('category')->whereIn('id', $productIds)->get()->keyBy('id');

        return collect($cart)->map(function (array $line, $productId) use ($products) {
            $product = $products->get($productId);

            if (! $product) {
                return null;
            }

            $quantity = min((int) ($line['quantity'] ?? 1), (int) $product->stock);

            if ($quantity < 1) {
                return null;
            }

            return [
                'product' => $product,
                'quantity' => $quantity,
                'subtotal' => (float) $product->price * $quantity,
            ];
        })->filter()->values();
    }

    private function resolvedCartItems(): array
    {
        $items = $this->cartItemsCollection();
        $subtotal = $items->sum('subtotal');

        return [
            'items' => $items,
            'subtotal' => $subtotal,
            'shipping' => 0,
            'total' => $subtotal,
            'itemCount' => $items->sum('quantity'),
        ];
    }

    private function cartViewData(): array
    {
        return [
            ...$this->resolvedCartItems(),
            'paymentMethods' => [
                'mock_card' => 'Mock Card',
                'mock_wallet' => 'Mock Wallet',
                'bank_transfer' => 'Bank Transfer',
            ],
        ];
    }
}