@extends('frontend.layouts.app')

@section('title', 'Home')

@section('content')

{{-- banner section  --}}
@include('frontend.components.banner')

{{-- Ecommerce Tracker --}}
@include('frontend.components.ecommerce-tracker')

{{-- Flash Sale --}}
<section class="product-carousel-section py-5">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">Flash Sale</h2>
            <div class="countdown-timer d-flex align-items-center">
                <span class="fw-bold me-2">Ending in:</span>
                <span class="timer-box">02</span>:
                <span class="timer-box">15</span>:
                <span class="timer-box">45</span>
            </div>
        </div>

        @include('frontend.components.scroller-product-card')
    </div>
</section>

{{-- Featured Category --}}
@include('frontend.components.featured-category')

{{-- Best Seller --}}
<section class="product-carousel-section py-5">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">Bestsellers</h2>
            <a href="#" class="btn btn-outline-primary btn-sm">View All</a>
        </div>

        @include('frontend.components.scroller-product-card')
    </div>
</section>

{{-- New Releases --}}
<section class="product-carousel-section py-5 bg-light">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">New Releases</h2>
            <a href="#" class="btn btn-outline-primary btn-sm">View All</a>
        </div>

        @include('frontend.components.scroller-product-card')
    </div>
</section>

<section class="product-carousel-section py-5 bg-light">
    <div class="container">
        <div class="section-header d-flex justify-content-between align-items-center mb-3">
            <h2 class="h4 mb-0">New Releases</h2>
            <a href="#" class="btn btn-outline-primary btn-sm">View All</a>
        </div>

        @include('frontend.components.scroller-product-card')
    </div>
</section>

@endsection
