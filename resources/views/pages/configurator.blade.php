@extends('layouts.app')
@section('title', 'Configurator — VALOQ')

@section('content')
<section class="container" id="configurator"
    data-colors='@json($colors)' data-engines='@json($engines)' data-car="{{ $car['name'] }}">
    <h1 class="page-title">BUILD YOUR VALOQ</h1>
    <p class="muted">Choose exterior color and engine to preview your configuration.</p>

    <form method="POST" action="{{ route('configurator.store') }}" class="config-grid">
        @csrf
        <div class="config-left">
            <span class="eyebrow">00 / MODEL</span>
            <select name="model" id="cfg-model" class="field" aria-label="Model">
                @foreach($cars as $c)
                    <option value="{{ $c['slug'] }}" data-name="{{ $c['name'] }}" data-color="{{ $c['color'] }}" @selected($c['slug'] === $car['slug'])>{{ $c['name'] }}</option>
                @endforeach
            </select>

            <span class="eyebrow">01 / CHOOSE COLOR</span>
            <div class="swatches" role="radiogroup" aria-label="Exterior color">
                @foreach($colors as $key => $c)
                    <label class="swatch">
                        <input type="radio" name="color" value="{{ $key }}" @checked($key === $selColor)>
                        <span class="chip-color" style="background: {{ $c['hex'] }}"></span>
                        <small>{{ strtoupper($c['label']) }}</small>
                    </label>
                @endforeach
            </div>

            <span class="eyebrow">02 / CHOOSE ENGINE</span>
            <div class="engines" role="radiogroup" aria-label="Engine">
                @foreach($engines as $key => $e)
                    <label class="engine">
                        <input type="radio" name="engine" value="{{ $key }}" @checked($key === $selEngine)>
                        <span class="engine-card">
                            <span class="engine-art" aria-hidden="true"><i></i><i></i><i></i></span>
                            <span class="engine-txt"><b>{{ $e['label'] }}</b><small>{{ $e['hp'] }}</small><small>{{ $e['speed'] }}</small><small>{{ $e['drive'] }}</small></span>
                        </span>
                    </label>
                @endforeach
            </div>

            <span class="eyebrow dark">03 / CONFIGURATION SUMMARY</span>
            <div class="summary-box">
                <div><small>SELECTED MODEL</small><b id="sum-model">{{ $car['name'] }}</b></div>
                <div><small>COLOR / ENGINE</small><b id="sum-opts">—</b></div>
                <p class="muted tiny">Your selections are summarized here before saving the configuration.</p>
            </div>
        </div>

        <div class="config-right">
            <span class="eyebrow dark center">04 / CONFIGURATION PREVIEW</span>
            <div class="preview" id="cfg-preview">
                @include('partials.car', ['car' => $car, 'svg' => true, 'color' => $colors[$selColor]['hex'], 'class' => 'car-config', 'eager' => true])
            </div>
            <p class="muted tiny">Preview updates based on the selected color and engine.</p>
            <button type="submit" class="btn btn-primary block">SAVE CONFIGURATION</button>
            <p class="muted tiny">Saving continues to the shared Booking / Test Drive form.</p>
        </div>
    </form>
</section>
@endsection
