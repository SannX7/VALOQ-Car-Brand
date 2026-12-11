@extends('layouts.app')
@section('title', 'Your Cart — VALOQ')

@section('content')
<section class="container">
    <p class="crumb">STORE / SHOPPING CART</p>
    <h1 class="page-title">YOUR CART</h1>

    @if(empty($lines))
        <div class="card empty-cart" data-reveal>
            <p>Your cart is empty.</p>
            <a href="{{ route('store.index') }}" class="btn btn-primary">BACK TO STORE</a>
        </div>
    @else
    <div class="cart-layout">
        <div>
            <div class="cart-head"><span>PRODUCT</span><span>QUANTITY</span><span>TOTAL</span></div>
            @foreach($lines as $l)
                <div class="cart-line" data-reveal>
                    <a href="{{ route('store.show', $l['product']['slug']) }}" class="cart-thumb">
                        @include('partials.product', ['product' => $l['product'], 'hex' => $colors[$l['color']][1], 'class' => 'xs'])
                    </a>
                    <div>
                        <b>{{ strtoupper($l['product']['name']) }}</b>
                        <p class="muted tiny">{{ $colors[$l['color']][0] }} / {{ $l['size'] }}</p>
                        <form method="POST" action="{{ route('cart.destroy', $l['key']) }}">@csrf @method('DELETE')<button class="link-btn">REMOVE</button></form>
                    </div>
                    <form method="POST" action="{{ route('cart.update', $l['key']) }}" class="qty static">
                        @csrf @method('PATCH')
                        <button name="delta" value="-1" aria-label="Decrease">−</button>
                        <span>{{ $l['qty'] }}</span>
                        <button name="delta" value="1" aria-label="Increase">+</button>
                    </form>
                    <b class="line-total">{{ \App\Support\Catalog::idr($l['total']) }}</b>
                </div>
            @endforeach
        </div>

        <aside class="card side-card">
            <h3>ORDER SUMMARY</h3>
            <div class="sum-row"><span>Subtotal</span><span>{{ \App\Support\Catalog::idr($subtotal) }}</span></div>
            <div class="sum-row"><span>Shipping</span><span>At checkout</span></div>
            <hr>
            <div class="sum-row total"><span>ESTIMATED TOTAL</span><span>{{ \App\Support\Catalog::idr($subtotal) }}</span></div>
            <a href="{{ route('checkout.show') }}" class="btn btn-primary block">PLACE ORDER</a>
        </aside>
    </div>
    @endif
</section>
@endsection
