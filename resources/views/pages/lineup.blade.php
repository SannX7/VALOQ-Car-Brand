@extends('layouts.app')
@section('title', 'Lineup — VALOQ')

@section('content')
<section class="page-head container lineup-head">
    <div>
        <h1 class="page-title">THE VALOQ LINEUP</h1>
        <p class="muted">Explore the range of VALOQ models. Select a vehicle to view its details, features, and specifications.</p>
    </div>
    <div class="lineup-banner" data-reveal>
        @include('partials.car', ['car' => $cars->first(), 'class' => 'car-banner', 'eager' => true])
    </div>
</section>

<section class="container" id="lineup-app" data-initial-q="{{ $q }}">
    <span class="eyebrow">02 / SEARCH &amp; FILTER MODELS</span>
    <div class="filter-row">
        <input type="search" id="model-search" class="field big" placeholder="SEARCH VALOQ MODELS" value="{{ $q }}" aria-label="Search models">
        <select id="model-sort" class="field big" aria-label="Filter / sort">
            <option value="default">FILTER / SORT</option>
            <option value="name">Name A–Z</option>
            <option value="hp">Horsepower (high → low)</option>
            <option value="speed">Top speed (high → low)</option>
        </select>
    </div>

    <div class="chips" role="tablist">
        <button class="chip active" data-filter="all">ALL MODELS</button>
        <button class="chip" data-filter="hypercar">HYPERCAR</button>
        <button class="chip" data-filter="grand-tourer">GRAND TOURER</button>
        <button class="chip" data-filter="limited-series">LIMITED SERIES</button>
    </div>

    <span class="eyebrow dark">03 / MODEL SELECTION</span>
    <div class="car-grid" id="car-grid">
        @foreach($cars as $car)
            <a href="{{ route('car.show', $car['slug']) }}" class="car-card" data-reveal
               data-cat="{{ $car['category'] }}" data-name="{{ strtolower($car['name']) }}"
               data-hp="{{ (int) $car['specs']['hp'] }}" data-speed="{{ (int) $car['specs']['top_speed'] }}">
                @include('partials.car', ['car' => $car, 'class' => 'car-card-img'])
                <h3>{{ $car['name'] }}</h3>
                <p class="muted">{{ $car['tagline'] }}</p>
                <span class="text-link right">VIEW DETAIL →</span>
            </a>
        @endforeach
    </div>
    <p class="empty" id="no-results" hidden>No models match your search.</p>
</section>
@endsection
