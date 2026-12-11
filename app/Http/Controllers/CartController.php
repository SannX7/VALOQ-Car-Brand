<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CartController extends Controller
{
    public function index()
    {
        $lines = Catalog::cartLines(session('cart', []));

        return view('pages.cart', [
            'lines' => $lines,
            'subtotal' => collect($lines)->sum('total'),
            'colors' => Catalog::productColors(),
        ]);
    }

    public function add(Request $request)
    {
        $product = Catalog::product((string) $request->input('slug')) ?? abort(404);

        $data = $request->validate([
            'slug' => ['required'],
            'color' => ['required', Rule::in(array_keys(Catalog::productColors()))],
            'size' => ['required', Rule::in($product['sizes'])],
            'qty' => ['required', 'integer', 'min:1', 'max:10'],
        ]);

        $key = Str::slug($data['slug'].'-'.$data['color'].'-'.$data['size']);
        $cart = session('cart', []);
        $cart[$key] = [
            'slug' => $data['slug'],
            'color' => $data['color'],
            'size' => $data['size'],
            'qty' => min(10, ($cart[$key]['qty'] ?? 0) + (int) $data['qty']),
        ];
        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }

    public function update(Request $request, string $key)
    {
        $cart = session('cart', []);

        if (isset($cart[$key])) {
            $qty = $cart[$key]['qty'] + (int) $request->input('delta', 0);
            if ($qty <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['qty'] = min(10, $qty);
            }
            session(['cart' => $cart]);
        }

        return redirect()->route('cart.index');
    }

    public function destroy(string $key)
    {
        $cart = session('cart', []);
        unset($cart[$key]);
        session(['cart' => $cart]);

        return redirect()->route('cart.index');
    }
}
