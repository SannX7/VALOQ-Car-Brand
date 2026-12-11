<?php

namespace App\Http\Controllers;

use App\Support\Catalog;

class StoreController extends Controller
{
    public function index()
    {
        return view('pages.store', ['products' => Catalog::products()]);
    }

    public function show(string $slug)
    {
        $product = Catalog::product($slug) ?? abort(404);

        return view('pages.product', [
            'product' => $product,
            'colors' => Catalog::productColors(),
            'related' => Catalog::products()->where('slug', '!=', $slug)->values(),
        ]);
    }
}
