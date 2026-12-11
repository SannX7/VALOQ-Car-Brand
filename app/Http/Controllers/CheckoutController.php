<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CheckoutController extends Controller
{
    public const SHIPPING = [
        'standard' => ['label' => 'Standard Shipping', 'cost' => 0, 'note' => 'Free • 3–5 business days'],
        'express' => ['label' => 'Express Shipping', 'cost' => 50000, 'note' => 'Rp 50.000 • 1–2 business days'],
    ];

    public const PAYMENT = [
        'bank' => 'Bank Transfer',
        'ewallet' => 'E-Wallet / Virtual Account',
    ];

    public function show()
    {
        $lines = Catalog::cartLines(session('cart', []));
        if (! $lines) {
            return redirect()->route('store.index');
        }

        return view('pages.checkout', [
            'lines' => $lines,
            'subtotal' => collect($lines)->sum('total'),
            'shipping' => self::SHIPPING,
            'payment' => self::PAYMENT,
        ]);
    }

    public function store(Request $request)
    {
        $lines = Catalog::cartLines(session('cart', []));
        if (! $lines) {
            return redirect()->route('store.index');
        }

        $data = $request->validate([
            'email' => ['required', 'email', 'max:160'],
            'full_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'regex:/^\+?[0-9\s\-]{8,16}$/'],
            'address' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:10'],
            'shipping_method' => ['required', Rule::in(array_keys(self::SHIPPING))],
            'payment_method' => ['required', Rule::in(array_keys(self::PAYMENT))],
        ]);

        $subtotal = (int) collect($lines)->sum('total');
        $shippingCost = self::SHIPPING[$data['shipping_method']]['cost'];

        $order = Order::create($data + [
            'subtotal' => $subtotal,
            'shipping_cost' => $shippingCost,
            'total' => $subtotal + $shippingCost,
            'items' => collect($lines)->map(fn ($l) => [
                'name' => $l['product']['name'],
                'color' => $l['color'],
                'size' => $l['size'],
                'qty' => $l['qty'],
                'total' => $l['total'],
            ])->all(),
        ]);

        $order->update(['number' => sprintf('VLQ-%d-%04d', now()->year, $order->id)]);

        session()->forget('cart');
        session(['last_order' => $order->number]);

        return redirect()->route('order.show', $order);
    }

    public function confirmation(Order $order)
    {
        abort_unless(session('last_order') === $order->number, 404);

        return view('pages.order-confirmed', ['order' => $order]);
    }
}
