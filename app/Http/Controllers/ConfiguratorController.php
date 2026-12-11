<?php

namespace App\Http\Controllers;

use App\Support\Catalog;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ConfiguratorController extends Controller
{
    public function show(Request $request)
    {
        $saved = session('config', []);
        $slug = $request->query('model', $saved['model'] ?? 'apex');
        $car = Catalog::car($slug) ?? Catalog::car('apex');

        return view('pages.configurator', [
            'car' => $car,
            'cars' => Catalog::cars(),
            'colors' => Catalog::colors(),
            'engines' => Catalog::engines(),
            'selColor' => $saved['color'] ?? 'red',
            'selEngine' => $saved['engine'] ?? 'v8',
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'model' => ['required', Rule::in(Catalog::cars()->pluck('slug')->all())],
            'color' => ['required', Rule::in(array_keys(Catalog::colors()))],
            'engine' => ['required', Rule::in(array_keys(Catalog::engines()))],
        ]);

        session(['config' => $data]);

        return redirect()->route('test-drive.create');
    }
}
