@extends('layouts.app')
@section('title', 'VALOQ — Engineered for the Extraordinary')

@section('content')
<section class="hero" id="hero">
    <div class="hero-copy">
        <span class="eyebrow">01 / HERO SECTION</span>
        <p class="hero-kicker">PRECISION IN MOTION</p>
        <h1><span class="split">ENGINEERED FOR THE</span> <span class="split">EXTRAORDINARY</span></h1>
        <p class="hero-sub">A new expression of precision, design, and performance.</p>
        <a href="{{ route('lineup') }}" class="btn btn-primary">EXPLORE MODELS</a>
    </div>
    <div class="hero-visual">
        <div class="road" aria-hidden="true"><i></i><i></i><i></i><i></i><i></i><i></i></div>
        @include('partials.car', ['car' => $hero, 'class' => 'car-hero', 'eager' => true])
    </div>
</section>

<section class="philosophy container">
    <div class="phil-text" data-reveal>
        <span class="eyebrow dark">02 / THE PHILOSOPHY</span>
        <h2>A NEW ERA OF PERFORMANCE</h2>
        <p class="muted">A short brand story explaining the VALOQ philosophy, precision engineering, aerodynamic thinking, and uncompromising performance.</p>
    </div>
    <figure class="designer-photo" data-reveal data-tilt>
        @if(file_exists(public_path('images/designer.jpg')))
            <img src="{{ asset('images/designer.jpg') }}" alt="Richard Hayes, Design Director">
        @else
            <div class="designer-ph"><svg viewBox="0 0 120 140" aria-hidden="true"><circle cx="60" cy="48" r="26"/><path d="M12 140 C12 96 40 80 60 80 C80 80 108 96 108 140 Z"/></svg></div>
        @endif
    </figure>
    <div class="designer-quote" data-reveal>
        <span class="eyebrow dark">03 / DESIGNER QUOTE</span>
        <blockquote>“A short statement about the design vision and the relationship between form, speed, and precision.”</blockquote>
        <span class="eyebrow dark">DESIGNER NAME / DESIGNATION</span>
        <p class="designer-name">RICHARD HAYES / DESIGN DIRECTOR</p>
    </div>
</section>

<section class="interior container">
    <div class="interior-img" data-reveal data-tilt>
        @if(file_exists(public_path('images/interior.jpg')))
            <img src="{{ asset('images/interior.jpg') }}" alt="VALOQ interior">
        @else
            <div class="cockpit" aria-hidden="true">
                <div class="wheel-ring"></div><div class="dash"></div><i class="glow"></i>
            </div>
        @endif
    </div>
    <div data-reveal>
        <span class="eyebrow dark">04 / INTERIOR &amp; CRAFTSMANSHIP</span>
        <h2>CRAFTED AROUND THE DRIVER</h2>
        <p class="muted">Detail the interior materials, tactile surfaces, precision finishing, and craftsmanship. Keep the supporting copy concise.</p>
        <a href="{{ route('car.show', 'apex') }}" class="text-link">DISCOVER MORE →</a>
    </div>
</section>

<section class="specs-cta container">
    <div>
        <span class="eyebrow dark">05 / SPECS HIGHLIGHT</span>
        <div class="spec-row">
            <div class="spec-box" data-reveal><b><span data-count="365">365</span> KM/H</b><small>TOP SPEED</small></div>
            <div class="spec-box" data-reveal><b><span data-count="3.1" data-decimals="1">3.1</span> S</b><small>0-100 KM/H</small></div>
            <div class="spec-box" data-reveal><b><span data-count="920">920</span></b><small>HORSE POWER</small></div>
        </div>
    </div>
    <div class="cta-bar" data-reveal>
        <div>
            <h3>06 / DISCOVER THE VALOQ EXPERIENCE</h3>
            <p>Explore the lineup and find your next driving experience.</p>
        </div>
        <a href="{{ route('lineup') }}" class="btn btn-primary">EXPLORE MODELS</a>
    </div>
</section>
@endsection
