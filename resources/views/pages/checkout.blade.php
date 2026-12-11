@extends('layouts.app')
@section('title', 'Checkout — VALOQ')

@section('content')
<section class="container">
    <p class="crumb">STORE / CHECKOUT</p>
    <h1 class="page-title">CHECKOUT</h1>

    <form method="POST" action="{{ route('checkout.store') }}" class="cart-layout" id="checkout-form" novalidate>
        @csrf
        <div>
            <span class="eyebrow">01 / CONTACT INFORMATION</span>
            @foreach([['email','EMAIL ADDRESS','email'],['full_name','FULL NAME','text'],['phone','PHONE NUMBER','tel'],['address','STREET ADDRESS','text']] as [$n,$ph,$type])
                <input type="{{ $type }}" name="{{ $n }}" class="field stack @error($n) invalid @enderror" placeholder="{{ $ph }}" value="{{ old($n) }}" required>
                @error($n)<p class="err">{{ $message }}</p>@enderror
            @endforeach
            <div class="two-col">
                <div><input name="city" class="field @error('city') invalid @enderror" placeholder="CITY" value="{{ old('city') }}" required>@error('city')<p class="err">{{ $message }}</p>@enderror</div>
                <div><input name="postal_code" class="field @error('postal_code') invalid @enderror" placeholder="POSTAL CODE" value="{{ old('postal_code') }}" required>@error('postal_code')<p class="err">{{ $message }}</p>@enderror</div>
            </div>

            <span class="eyebrow">02 / SHIPPING METHOD</span>
            @foreach($shipping as $key => $s)
                <label class="option"><input type="radio" name="shipping_method" value="{{ $key }}" data-cost="{{ $s['cost'] }}" @checked(old('shipping_method', 'standard') === $key)><b>{{ strtoupper($s['label']) }}</b><small>{{ $s['note'] }}</small></label>
            @endforeach

            <span class="eyebrow">03 / PAYMENT METHOD</span>
            @foreach($payment as $key => $label)
                <label class="option"><input type="radio" name="payment_method" value="{{ $key }}" @checked(old('payment_method', 'bank') === $key)><b>{{ strtoupper($label) }}</b></label>
            @endforeach
        </div>

        <aside class="card side-card" id="order-summary" data-subtotal="{{ $subtotal }}">
            <h3>ORDER SUMMARY</h3>
            @foreach($lines as $l)
                <div class="mini-line">
                    <div class="mini-thumb">@include('partials.product', ['product' => $l['product'], 'hex' => \App\Support\Catalog::productColors()[$l['color']][1], 'class' => 'xs'])</div>
                    <div><b>{{ strtoupper($l['product']['name']) }}</b><p class="muted tiny">Quantity: {{ $l['qty'] }} · {{ $l['size'] }}</p></div>
                </div>
            @endforeach
            <hr>
            <div class="sum-row"><span>Subtotal</span><span>{{ \App\Support\Catalog::idr($subtotal) }}</span></div>
            <div class="sum-row"><span>Shipping</span><span id="ship-cost">Free</span></div>
            <hr>
            <div class="sum-row total"><span>TOTAL</span><span id="grand-total">{{ \App\Support\Catalog::idr($subtotal) }}</span></div>
            <button type="submit" class="btn btn-primary block">PLACE ORDER</button>
        </aside>
    </form>
</section>
@endsection
