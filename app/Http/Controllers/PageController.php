<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        return view('pages.home', ['hero' => Catalog::car('apex')]);
    }

    public function lineup(Request $request)
    {
        return view('pages.lineup', [
            'cars' => Catalog::cars(),
            'q' => (string) $request->query('q', ''),
        ]);
    }

    public function car(string $slug)
    {
        $car = Catalog::car($slug) ?? abort(404);

        return view('pages.car', ['car' => $car]);
    }
}
