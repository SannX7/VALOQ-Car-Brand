@extends('layouts.app')
@section('title', 'Booking Successful — VALOQ')

@section('content')
<section class="container narrow">
    <div class="card success-card" data-reveal>
        <svg class="check-ring" viewBox="0 0 80 80" aria-hidden="true"><circle cx="40" cy="40" r="36"/><path d="M24 41 L35 52 L57 28"/></svg>
        <h1>BOOKING SUCCESSFUL</h1>
        <p class="muted">Your test drive request has been submitted. Our team will contact you soon.</p>
        <div class="summary-list">
            <small>REQUEST SUMMARY</small>
            <div><span>MODEL</span><b>{{ $car['name'] ?? strtoupper($booking->model) }}</b></div>
            <div><span>DATE</span><b>{{ $booking->preferred_date->format('d M Y') }}</b></div>
            <div><span>TIME</span><b>{{ $booking->preferred_time }}</b></div>
            <div><span>CONTACT</span><b>{{ $booking->email }} / {{ $booking->phone }}</b></div>
        </div>
        <a href="{{ route('home') }}" class="btn btn-primary">BACK TO HOME</a>
    </div>
    <p class="center tiny blue">GOAL COMPLETE / END OF BOOKING FLOW</p>
</section>
@endsection
