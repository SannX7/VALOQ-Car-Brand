@extends('layouts.app')
@section('title', $car['name'].' — VALOQ')

@section('content')
<section class="container detail-top">
    <div class="detail-visual" data-reveal>
        @include('partials.car', ['car' => $car, 'class' => 'car-detail', 'eager' => true])
    </div>
    <div class="detail-info" data-reveal>
        <span class="eyebrow dark">MODEL DETAIL</span>
        <h1 class="model-name">{{ $car['name'] }}</h1>
        <p class="muted">{{ $car['description'] }}</p>
        <span class="eyebrow dark">KEY FEATURES</span>
        <ul class="feature-list">
            @foreach($car['features'] as $f)<li>● {{ strtoupper($f) }}</li>@endforeach
        </ul>
    </div>
</section>

<section class="container">
    <span class="eyebrow dark">MODEL FEATURES</span>
    <div class="feature-cards">
        <article class="feature-card" data-reveal>
            <div class="fc-img fc-aero" aria-hidden="true"></div>
            <div><h4>AERODYNAMICS</h4><p class="muted">Advanced aerodynamic systems engineered to maximize airflow, stability, and high-speed efficiency.</p></div>
        </article>
        <article class="feature-card" data-reveal>
            <div class="fc-img fc-cabin" aria-hidden="true"></div>
            <div><h4>DRIVER DESIGN</h4><p class="muted">Driver-focused cockpit featuring premium materials, intuitive controls, and ergonomic comfort.</p></div>
        </article>
        <article class="feature-card" data-reveal>
            <div class="fc-img fc-perf" aria-hidden="true"></div>
            <div><h4>PERFORMANCE</h4><p class="muted">Exceptional power delivery and precision handling designed for an engaging driving experience.</p></div>
        </article>
    </div>

    <span class="eyebrow dark">SPECIFICATIONS</span>
    <div class="spec-grid">
        <div class="spec-tile" data-reveal><small>TOP SPEED</small><b>{{ $car['specs']['top_speed'] }}</b></div>
        <div class="spec-tile" data-reveal><small>0-100 KM/H</small><b>{{ $car['specs']['accel'] }}</b></div>
        <div class="spec-tile" data-reveal><small>HORSEPOWER</small><b>{{ $car['specs']['hp'] }}</b></div>
        <div class="spec-tile" data-reveal><small>DRIVETRAIN</small><b>{{ $car['specs']['drivetrain'] }}</b></div>
    </div>

    <div class="action-row">
        <a href="{{ route('configurator', ['model' => $car['slug']]) }}" class="btn btn-primary">BUILD &amp; PRICE</a>
        <a href="{{ route('test-drive.create', ['model' => $car['slug']]) }}" class="btn btn-outline">BOOK TEST DRIVE</a>
    </div>
</section>
@endsection
