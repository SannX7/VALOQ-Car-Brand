@extends('layouts.app')
@section('title', $product['name'].' — VALOQ Store')

@section('content')
<section class="container" id="product-page">
    <p class="crumb">STORE / APPAREL / PRODUCT DETAIL</p>

    <div class="pdp">
        <div class="pdp-visual" data-reveal id="pdp-visual">
            @include('partials.product', ['product' => $product, 'hex' => '#111111', 'class' => 'lg'])
        </div>

        <form class="pdp-info" method="POST" action="{{ route('cart.add') }}" data-reveal>
            @csrf
            <input type="hidden" name="slug" value="{{ $product['slug'] }}">
            <h1>{{ strtoupper($product['name']) }}</h1>
            <p class="price big">{{ \App\Support\Catalog::idr($product['price']) }}</p>
            <p class="muted">{{ $product['blurb'] }}</p>

            <span class="eyebrow dark">COLOR</span>
            <div class="dots" role="radiogroup" aria-label="Color">
                @foreach($colors as $key => [$label, $hex])
                    <label title="{{ $label }}">
                        <input type="radio" name="color" value="{{ $key }}" data-hex="{{ $hex }}" @checked($loop->first)>
                        <span style="background: {{ $hex }}"></span>
                    </label>
                @endforeach
            </div>

            <span class="eyebrow dark">SIZE</span>
            <div class="sizes" role="radiogroup" aria-label="Size">
                @foreach($product['sizes'] as $s)
                    <label><input type="radio" name="size" value="{{ $s }}" @checked($s === ($product['sizes'][1] ?? $product['sizes'][0]))><span>{{ $s }}</span></label>
                @endforeach
            </div>

            <span class="eyebrow dark">QUANTITY</span>
            <div class="qty" data-qty>
                <button type="button" data-d="-1" aria-label="Decrease">−</button>
                <input type="number" name="qty" value="1" min="1" max="10" readonly aria-label="Quantity">
                <button type="button" data-d="1" aria-label="Increase">+</button>
            </div>

            @error('size')<p class="err">{{ $message }}</p>@enderror
            <button type="submit" class="btn btn-primary block">ADD TO CART</button>
        </form>
    </div>

    <hr>
    <h4 class="section-h">PRODUCT DESCRIPTION</h4>
    <p class="muted">{{ $product['description'] }}</p>

    <h4 class="section-h">YOU MAY ALSO LIKE</h4>
    <div class="related">
        @foreach($related as $r)
            <a href="{{ route('store.show', $r['slug']) }}" data-reveal class="related-item">
                @include('partials.product', ['product' => $r, 'hex' => '#111111', 'class' => 'sm'])
                <span>{{ $r['name'] }}</span>
            </a>
        @endforeach
    </div>
</section>
@endsection
