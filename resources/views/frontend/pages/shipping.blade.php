@extends('frontend.layouts.app')

@section('title', 'Shipping Information')

@section('content')

<main class="container py-4 shipping-page-bg" style="background: linear-gradient(120deg, #f7faff 0%, #f5fafe 100%); min-height: 100vh;">

    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-3">
                <ol class="breadcrumb bg-white px-3 py-2 rounded shadow-sm">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="bi bi-house-door me-1"></i>Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cart') }}"><i class="bi bi-cart me-1"></i>Shopping Cart</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><i class="bi bi-truck me-1"></i>Shipping Info</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4 border-0">
                <div class="card-header bg-white py-3 border-0 d-flex align-items-center">
                    <span class="step-circle me-3 bg-primary text-white"><i class="bi bi-geo-alt-fill"></i></span>
                    <h5 class="mb-0 fw-bold text-primary">1. Shipping Address</h5>
                </div>
                <div class="card-body pt-4">
                    <form autocomplete="off">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="shippingName" class="form-label fw-bold text-secondary">Name <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control" id="shippingName" name="shippingName" placeholder="Full Name" required>
                            </div>
                            <div class="col-md-6">
                                <label for="shippingPhone" class="form-label fw-bold text-secondary">Phone <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control form-control" id="shippingPhone" name="shippingPhone" placeholder="e.g. 01XXXXXXXXX" required>
                            </div>
                            <div class="col-md-6">
                                <label for="division" class="form-label fw-bold text-secondary">Division <span class="text-danger">*</span></label>
                                <select class="form-select form-select" id="division" name="division" required>
                                    <option value="">Select Division</option>
                                    <option value="Dhaka">Dhaka</option>
                                    <option value="Chattogram">Chattogram</option>
                                    <option value="Khulna">Khulna</option>
                                    <option value="Barishal">Barishal</option>
                                    <option value="Rajshahi">Rajshahi</option>
                                    <option value="Mymensingh">Mymensingh</option>
                                    <option value="Sylhet">Sylhet</option>
                                    <option value="Rangpur">Rangpur</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="shippingAddress" class="form-label fw-bold text-secondary">Full Address <span class="text-danger">*</span></label>
                                <textarea class="form-control form-control" id="shippingAddress" name="shippingAddress" rows="3" placeholder="e.g. Street, City, Zip, etc" required></textarea>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card shadow-sm mb-4 border-0 payment-method-card">
                <div class="card-header bg-white py-3 border-0 d-flex align-items-center">
                    <span class="step-circle me-3 bg-success text-white"><i class="bi bi-wallet2"></i></span>
                    <h5 class="mb-0 fw-bold text-success">2. Payment Method</h5>
                </div>
                <div class="card-body pt-4">
                    <div class="row g-3">

                        <div class="col-md-6">
                            <div class="payment-option shadow-sm border-0 rounded bg-white transition position-relative h-100 shipping-method-option">
                                <div class="d-flex align-items-center h-100 py-3 px-4">
                                    <input class="form-check-input me-3" type="radio" name="paymentMethod" id="cod" checked>
                                    <label class="form-check-label d-block cursor-pointer w-100" for="cod" style="min-height: 47px;">
                                        <div class="d-flex align-items-center">
                                            <span class="option-icon bg-primary-soft text-primary rounded-circle me-3 d-flex align-items-center justify-content-center">
                                                <i class="bi bi-cash-coin fs-3"></i>
                                            </span>
                                            <div>
                                                <div class="fw-bold fs-6 mb-1">Cash on Delivery</div>
                                                <span class="text-muted fs-sm">Pay with cash when you receive your order</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="payment-option shadow-sm border-0 rounded bg-white transition position-relative h-100 shipping-method-option">
                                <div class="d-flex align-items-center h-100 py-3 px-4">
                                    <input class="form-check-input me-3" type="radio" name="paymentMethod" id="bkash">
                                    <label class="form-check-label d-block cursor-pointer w-100" for="bkash" style="min-height: 47px;">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('frontend/images/bkash.png') }}" alt="bKash" style="height: 30px;" class="me-3">
                                            <div>
                                                <div class="fw-bold fs-6 mb-1">bKash</div>
                                                <span class="text-muted fs-sm">Instant payment through bKash</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="payment-option shadow-sm border-0 rounded bg-white transition position-relative h-100 shipping-method-option">
                                <div class="d-flex align-items-center h-100 py-3 px-4">
                                    <input class="form-check-input me-3" type="radio" name="paymentMethod" id="nagad">
                                    <label class="form-check-label d-block cursor-pointer w-100" for="nagad" style="min-height: 47px;">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('frontend/images/Nagad-Logo.png') }}" alt="Nagad" style="height: 26px;" class="me-3">
                                            <div>
                                                <div class="fw-bold fs-6 mb-1">Nagad</div>
                                                <span class="text-muted fs-sm">Pay easily with Nagad wallet</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="payment-option shadow-sm border-0 rounded bg-white transition position-relative h-100 shipping-method-option">
                                <div class="d-flex align-items-center h-100 py-3 px-4">
                                    <input class="form-check-input me-3" type="radio" name="paymentMethod" id="sslcommerz">
                                    <label class="form-check-label d-block cursor-pointer w-100" for="sslcommerz" style="min-height: 47px;">
                                        <div class="d-flex align-items-center">
                                            <img src="{{ asset('frontend/images/rok-ssl-card-icon-sslNew.png') }}" alt="SSLCommerz" style="height: 26px;" class="me-3">
                                            <div>
                                                <div class="fw-bold fs-6 mb-1">SSLCommerz</div>
                                                <span class="text-muted fs-sm">Pay with any card, mobile or net banking</span>
                                            </div>
                                        </div>
                                    </label>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="summary-column sticky-top">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-primary text-white py-4 rounded-top border-0 d-flex align-items-center">
                        <i class="bi bi-receipt-cutoff fs-4 me-2"></i>
                        <h4 class="h5 mb-0 fw-bold">Order Summary</h4>
                    </div>
                    <div class="card-body py-4 px-4" style="background: #f9fbfe;">
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-0">
                                <span class="text-muted">Subtotal <span class="fs-sm">(2 items)</span></span>
                                <span class="fw-semibold text-primary">৳1,110</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-0">
                                <span class="text-muted">Shipping Fee</span>
                                <span class="fw-semibold text-primary">৳50</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center py-3 px-0 border-0 fw-bold h5">
                                <span class="text-dark">Total</span>
                                <span class="text-success">৳1,160</span>
                            </li>
                        </ul>
                        <div class="d-flex align-items-center mb-2">
                            <i class="bi bi-shield-check text-success me-2 fs-5"></i>
                            <span class="text-muted fs-sm">Your payment is 100% secure</span>
                        </div>
                    </div>
                    <div class="card-footer bg-white border-0 rounded-bottom py-3 px-4">
                        <a href="{{ route('confirm.order') }}" class="btn btn-gradient btn-lg w-100 d-flex align-items-center justify-content-center fw-bold" style="background: linear-gradient(90deg, #2260ff 30%, #0369a9 100%); color: #fff; border: 0;">
                            <i class="bi bi-credit-card-2-front fs-5 me-2"></i>
                            Confirm Order
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

{{-- inline enhancements for demo; move to CSS/LESS as needed --}}
<style>
    .step-circle {
        display: inline-flex;
        width: 2.1rem;
        height: 2.1rem;
        border-radius: 50%;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        font-weight: 500;
        /* box-shadow: 0 2px 8px 0 rgba(0,0,0,0.04); */
    }
    .option-icon {
        width: 2.25rem;
        height: 2.25rem;
        background: #f3f8fc;
        display: inline-flex;
        justify-content: center;
        align-items: center;
        font-size: 1.5rem;
    }
    .payment-option {
        cursor: pointer;
        border: 2px solid #eee;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }
    /* Show radio button for payment method */
    /* Remove the line below to NOT hide the radio button */
    /* .payment-method-card .form-check-input {
        display: none !important;
    } */
    .payment-option input[type="radio"]:checked+label,
    .payment-option:has(.form-check-input:checked) {
        border-color: #2260ff !important;
        /* box-shadow: 0 0 8px rgba(34, 96, 255, 0.12); */
        background: linear-gradient(120deg, #f0f9fa 0%, #eaf1fc 100%);
    }
    .btn-gradient {
        background: linear-gradient(90deg, #2260ff 40%, #08dbb8 100%);
        color: #fff;
        border: none;
    }
    .btn-gradient:hover, .btn-gradient:focus {
        filter: brightness(0.95);
        color: #fff;
        outline: none;
    }
    @media (max-width: 991.98px) {
        .summary-column.sticky-top { position: static !important; top: auto; }
    }
    ::placeholder {
        color: #bcbfd1 !important;
    }
</style>

@endsection
