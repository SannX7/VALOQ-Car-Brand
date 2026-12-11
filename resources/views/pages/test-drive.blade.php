@extends('layouts.app')
@section('title', 'Book a Test Drive — VALOQ')

@section('content')
<section class="container">
    <h1 class="page-title">BOOK A TEST DRIVE</h1>
    <p class="muted">Complete your details and preferred schedule. Our team will contact you to confirm the request.</p>

    <div class="form-layout">
        <form method="POST" action="{{ route('test-drive.store') }}" class="card form-card" novalidate id="td-form">
            @csrf
            <input type="hidden" name="model" value="{{ $car['slug'] }}">
            <span class="eyebrow">01 / PERSONAL INFORMATION</span>

            <div class="form-grid">
                <div class="fgroup">
                    <label for="full_name">FULL NAME</label>
                    <input id="full_name" name="full_name" class="field @error('full_name') invalid @enderror" placeholder="Enter your full name" value="{{ old('full_name') }}" required>
                    @error('full_name')<p class="err">{{ $message }}</p>@enderror
                </div>
                <div class="fgroup">
                    <label for="email">EMAIL ADDRESS</label>
                    <input id="email" type="email" name="email" class="field @error('email') invalid @enderror" placeholder="Enter your email address" value="{{ old('email') }}" required>
                    @error('email')<p class="err">{{ $message }}</p>@enderror
                </div>
                <div class="fgroup">
                    <label for="phone">PHONE NUMBER</label>
                    <div class="phone-wrap"><span>+62</span>
                        <input id="phone" name="phone" inputmode="tel" class="field @error('phone') invalid @enderror" placeholder="Enter your phone number" value="{{ old('phone') }}" required>
                    </div>
                    @error('phone')<p class="err">{{ $message }}</p>@enderror
                </div>
                <div class="fgroup">
                    <label for="preferred_date">PREFERRED DATE</label>
                    <input id="preferred_date" type="date" name="preferred_date" min="{{ now()->toDateString() }}" class="field @error('preferred_date') invalid @enderror" value="{{ old('preferred_date') }}" required>
                    @error('preferred_date')<p class="err">{{ $message }}</p>@enderror
                </div>
                <div class="fgroup">
                    <label for="preferred_time">PREFERRED TIME</label>
                    <select id="preferred_time" name="preferred_time" class="field @error('preferred_time') invalid @enderror" required>
                        <option value="">Select a time</option>
                        @foreach($times as $t)<option value="{{ $t }}" @selected(old('preferred_time') === $t)>{{ $t }}</option>@endforeach
                    </select>
                    @error('preferred_time')<p class="err">{{ $message }}</p>@enderror
                </div>
            </div>

            <span class="eyebrow dark">02 / CONFIGURATION (OPTIONAL)</span>
            <div class="summary-box two">
                <div><small>SELECTED MODEL</small><b>{{ $car['name'] }}</b></div>
                <div><small>COLOR / ENGINE</small><b>{{ strtoupper($color['label']) }} / {{ $engine['label'] }}</b></div>
            </div>

            <button type="submit" class="btn btn-primary block">SUBMIT BOOKING</button>
        </form>

        <aside class="card side-card">
            <small class="eyebrow dark">FORM GUIDE</small>
            <h3>REQUEST DETAILS</h3>
            <p class="muted">All fields are used to arrange your preferred test drive schedule. Please check your contact details before submitting.</p>
            <hr>
            <small class="eyebrow">VALIDATION STATE</small>
            <div class="validation-box @if($errors->any()) show @endif">
                @if($errors->any())
                    <b>Please check the form</b>
                    <p class="muted tiny">{{ $errors->count() }} field(s) need your attention. Focus returned to the first invalid field.</p>
                @else
                    <b>EXAMPLE ERROR MESSAGE</b>
                    <p class="muted tiny">If the form contains invalid data, a clear message is shown and focus returns to the relevant field.</p>
                @endif
            </div>
            <small class="eyebrow dark">SUCCESS STATE</small>
            <p><b>Submit → Confirmation Page</b></p>
        </aside>
    </div>
</section>
@endsection
