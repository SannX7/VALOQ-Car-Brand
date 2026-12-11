@extends('layouts.app')
@section('title', 'Order Confirmed — VALOQ')

@section('content')
<section class="container narrow">
    <div class="card success-card" data-reveal>
        <svg class="check-ring solid" viewBox="0 0 80 80" aria-hidden="true"><circle cx="40" cy="40" r="36"/><path d="M24 41 L35 52 L57 28"/></svg>
        <h1>ORDER CONFIRMED</h1>
        <p class="muted">Your VALOQ Store order has been received.</p>
        <div class="order-no">ORDER NUMBER / {{ $order->number }}</div>
        <div class="summary-list">
            <small>ORDER SUMMARY</small>
            @foreach($order->items as $it)
                <div><span>{{ $it['name'] }} × {{ $it['qty'] }}</span><b>{{ \App\Support\Catalog::idr($it['total']) }}</b></div>
            @endforeach
            @if($order->shipping_cost > 0)
                <div><span>Shipping</span><b>{{ \App\Support\Catalog::idr($order->shipping_cost) }}</b></div>
            @endif
            <div class="total"><span>TOTAL PAID</span><b>{{ \App\Support\Catalog::idr($order->total) }}</b></div>
        </div>
        <a href="{{ route('store.index') }}" class="btn btn-primary">BACK TO STORE</a>
    </div>
</section>
@endsection
