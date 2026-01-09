@extends('frontend.layouts.app')

@section('title', 'Order Success')

@section('content')


    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">

                <div class="card shadow-sm border-0 text-center success-card my-5">
                    <div class="card-body p-4 p-md-5">

                        <div class="success-icon-wrapper">
                            <i class="bi bi-check-circle-fill"></i>
                        </div>

                        <h1 class="h3 fw-bold mt-4">Payment Successful!</h1>
                        <p class="text-muted fs-5">Thank you for your purchase.</p>
                        <p class="text-muted">Your order has been confirmed and will be processed shortly. You will receive an email confirmation soon.</p>

                        <hr class="my-4">

                        <div class="text-start">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Transaction ID:</span>
                                <strong class="text-dark">TXN123456789ABCDEF</strong>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-muted">Order Number:</span>
                                <strong class="text-dark">ORD-2025-00123</strong>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted">Amount Paid:</span>
                                <strong class="text-dark">৳1,160</strong>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-grid gap-2 d-sm-flex justify-content-sm-center">
                            <a href="#" class="btn btn-primary btn-lg px-4 gap-3">
                                <i class="bi bi-receipt me-1"></i> Go to My Orders
                            </a>
                            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-lg px-4">
                                <i class="bi bi-cart me-1"></i> Continue Shopping
                            </a>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>



@endsection
