@extends('frontend.layouts.app')

@section('title', 'Cart')

@section('content')

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Shopping Cart</li>
                </ol>
            </nav>
            <h1 class="h3 mb-3">Shopping Cart</h1>
        </div>
    </div>

    <div class="row g-4">

        <div class="col-lg-8">

            <div class="card mb-3 shadow-sm">
                <div class="card-body d-flex justify-content-between align-items-center py-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" value="" id="selectAll">
                        <label class="form-check-label fw-bold" for="selectAll">
                            Select All (3 items)
                        </label>
                    </div>
                    <button class="btn btn-sm btn-link text-danger text-decoration-none">
                        <i class="bi bi-trash-fill me-1"></i> Delete Selected
                    </button>
                </div>
            </div>

            <div class="card cart-item mb-3 shadow-sm">
                <div class="card-body">
                    <div class="row">
                        <div class="col-auto d-flex align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="item1" checked>
                            </div>
                        </div>
                        <div class="col-3 col-md-2">
                            <img src="https://rokbucket.rokomari.io/category/1da1e8b94c584_image.jpg" class="cart-item-img img-fluid" alt="Product Image">
                        </div>
                        <div class="col">
                            <a href="#" class="product-title fw-bold">Paradoxical Sajid 2</a>
                            <p class="text-muted fs-sm mb-1">by Arif Azad</p>
                            <span class="badge bg-success-soft text-success fs-sm">In Stock</span>
                            <div class="cart-item-links mt-1">
                                <a href="#" class="btn btn-link btn-sm p-0 fs-sm text-decoration-none">Move to Wishlist</a>
                            </div>
                        </div>
                        <div class="col">
                            <label class="fs-sm text-muted d-block">Quantity:</label>
                            <div class="input-group input-group-sm quantity-selector">
                                <button class="btn btn-outline-secondary" type="button">-</button>
                                <input type="text" class="form-control text-center" value="2" readonly>
                                <button class="btn btn-outline-secondary" type="button">+</button>
                            </div>
                        </div>
                        <div class="col-auto">
                            <a href="#" class="btn btn-link text-danger"><i class="bi bi-trash"></i></a>
                            <label class="fs-sm text-muted d-block">Total:</label>
                            <span class="price-new fw-bold fs-5">৳560</span>
                        </div>
                    </div>
                </div>
            </div>


            <div class="card cart-item mb-3 shadow-sm disabled">
                <div class="card-body">
                    <div class="row">
                        <div class="col-auto d-flex align-items-center">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" value="" id="item3" disabled>
                            </div>
                        </div>
                        <div class="col-3 col-md-2">
                            <img src="https://rokbucket.rokomari.io/category/1da1e8b94c584_image.jpg" class="cart-item-img img-fluid" alt="Product Image">
                        </div>
                        <div class="col">
                            <a href="#" class="product-title fw-bold text-muted">The Alchemist</a>
                            <p class="text-muted fs-sm mb-1">by Paulo Coelho</p>
                            <span class="badge bg-danger-soft text-danger fs-sm">Out of Stock</span>
                            <div class="cart-item-links mt-1">
                                <a href="#" class="btn btn-link btn-sm p-0 fs-sm text-decoration-none">Notify Me</a>
                            </div>
                        </div>
                        <div class="col-auto">
                            <a href="#" class="btn btn-link text-danger"><i class="bi bi-trash"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="summary-column sticky-top">
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title h6">Use Coupon</h5>
                        <form action="#">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Enter coupon code" aria-label="Coupon code">
                                <button class="btn btn-primary" type="submit">Apply</button>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-white py-3">
                        <h4 class="h5 mb-0">Order Summary</h4>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                Subtotal (2 items)
                                <span>৳1,110</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0">
                                Shipping Fee
                                <span>৳50</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center px-0 fw-bold h5">
                                Total
                                <span>৳1,160</span>
                            </li>
                        </ul>
                    </div>
                    <div class="card-footer p-3">
                        <a href="{{ route('shipping') }}" class="btn btn-primary btn-lg w-100">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

@endsection
