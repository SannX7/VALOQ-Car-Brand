@extends('layouts.app')
@section('title', 'Store — VALOQ')

@section('content')
<section class="container">
    <p class="crumb">VALOQ STORE / STORE / MERCHANDISE</p>
    <p class="muted tiny">Product discovery, categories, search and sorting.</p>

    <div class="store-hero" data-reveal>
        <div>
            <span class="eyebrow">01 / VALOQ STORE</span>
            <h1>OWN THE ESSENCE OF VALOQ</h1>
            <p>Premium merchandise for true enthusiasts.</p>
            <a href="#products" class="btn btn-primary">SHOP COLLECTION</a>
        </div>
        <div class="store-hero-art" aria-hidden="true">
            @include('partials.product', ['product' => $products[0], 'hex' => '#111111', 'class' => 'sm'])
            @include('partials.product', ['product' => $products[1], 'hex' => '#1a1a1a', 'class' => 'sm'])
            @include('partials.product', ['product' => $products[3], 'hex' => '#111111', 'class' => 'sm'])
        </div>
    </div>

    <div class="sort-row">
        <select id="store-sort" class="field sort" aria-label="Sort by">
            <option value="featured">SORT BY: FEATURED</option>
            <option value="low">Price: low → high</option>
            <option value="high">Price: high → low</option>
        </select>
    </div>

    <div class="product-grid" id="products">
        @foreach($products as $i => $p)
            <article class="product-card" data-reveal data-index="{{ $i }}" data-price="{{ $p['price'] }}">
                <a href="{{ route('store.show', $p['slug']) }}" class="product-img">
                    @include('partials.product', ['product' => $p, 'hex' => '#111111'])
                </a>
                <h3>{{ strtoupper($p['name']) }}</h3>
                <p class="price">{{ \App\Support\Catalog::idr($p['price']) }}</p>
                <a href="{{ route('store.show', $p['slug']) }}" class="btn btn-primary block">VIEW PRODUCT</a>
            </article>
        @endforeach
    </div>

    <form class="newsletter" onsubmit="event.preventDefault(); this.querySelector('button').textContent='JOINED ✓';">
        <div><b>STAY CONNECTED</b><p class="muted tiny">Updates on new collections and exclusive drops.</p></div>
        <input type="email" class="field" placeholder="EMAIL ADDRESS" aria-label="Email address" required>
        <button class="btn btn-primary">JOIN</button>
    </form>
</section>
@endsection
