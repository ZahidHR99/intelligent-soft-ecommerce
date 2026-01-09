@extends('frontend.layouts.app')

@section('title', 'Shop')

@section('content')

<div class="container py-4">
    <div class="row">
        <div class="col-12">
            <nav aria-label="breadcrumb" class="mb-2">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="index.html">Home</a></li>
                    <li class="breadcrumb-item"><a href="#">Books</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Islamic Books</li>
                </ol>
            </nav>
            <h1 class="h3">Islamic Books</h1>
        </div>
    </div>

    <button class="btn btn-primary w-100 d-lg-none mb-3" type="button" data-bs-toggle="offcanvas" data-bs-target="#filterOffcanvas" aria-controls="filterOffcanvas">
        <i class="bi bi-funnel-fill me-2"></i> Show Filters
    </button>

    <div class="row">

        <aside class="col-lg-3 d-none d-lg-block">
            <div class="filter-widgets-container">
                <div class="card filter-widget mb-3">
                    <div class="card-header filter-widget-title">
                        Categories
                    </div>
                    <div class="card-body filter-widget-body">
                        <ul class="filter-list list-unstyled">
                            <li><a href="#">All Islamic Books</a></li>
                            <li><a href="#">Quran & Tafsir</a></li>
                            <li><a href="#">Hadith & Sunnah</a></li>
                            <li><a href="#">Biographies of Prophets</a></li>
                            <li><a href="#">Islamic History</a></li>
                            <li><a href="#">Fiqh & Shariah</a></li>
                        </ul>
                    </div>
                </div>

                <div class="card filter-widget mb-3">
                    <div class="card-header filter-widget-title">
                        Filter by Author
                    </div>
                    <div class="card-body filter-widget-body">
                        <input type="search" class="form-control form-control-sm mb-2" placeholder="Search author...">
                        <div class="filter-list-scrollable">
                            <ul class="filter-list list-unstyled">
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="auth1">
                                        <label class="form-check-label" for="auth1">Dr. Khandaker Abdullah Jahangir</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="auth2">
                                        <label class="form-check-label" for="auth2">Mizanur Rahman Azhari</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="auth3">
                                        <label class="form-check-label" for="auth3">Arif Azad</label>
                                    </div>
                                </li>
                                <li>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" value="" id="auth4">
                                        <label class="form-check-label" for="auth4">Ali Tantawi</label>
                                    </div>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <div class="card filter-widget mb-3">
                    <div class="card-header filter-widget-title">
                        Filter by Price
                    </div>
                    <div class="card-body filter-widget-body">
                        <div class="d-flex align-items-center">
                            <input type="number" class="form-control" placeholder="Min" aria-label="Min price">
                            <span class="mx-2">-</span>
                            <input type="number" class="form-control" placeholder="Max" aria-label="Max price">
                        </div>
                        <button class="btn btn-outline-primary btn-sm w-100 mt-2">Apply</button>
                    </div>
                </div>
            </div>
        </aside>

        <main class="col-lg-9">
            <div class="card mb-3 shadow-sm">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center py-2">
                    <span class="text-muted fs-sm mb-2 mb-md-0">Showing 1–20 of 145 products</span>
                    <div class="d-flex align-items-center">
                        <label for="sortOrder" class="form-label fs-sm me-2 mb-0">Sort by:</label>
                        <select class="form-select form-select-sm" id="sortOrder" style="width: auto;">
                            <option selected>Best Match</option>
                            <option value="1">Price: Low to High</option>
                            <option value="2">Price: High to Low</option>
                            <option value="3">Newest Arrivals</option>
                            <option value="4">Top Rated</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row row-cols-2 row-cols-md-3 row-cols-xl-4 g-3">

                <div class="col">
                    <div class="card product-card d-inline-block p-0" style="width: 100%; height: auto;">
                        <span class="discount-badge">-20%</span>
                        <a href="#"><img src="https://rokbucket.rokomari.io/ProductNew20190903/260X372/Poddoja-Elma_Behrouz-456b7-372904.jpg" class="card-img-top" alt="Book 1"></a>
                        <div class="card-body">
                            <h6 class="card-title"><a href="#" class="text-decoration-none text-dark">The Midnight Library</a></h6>
                            <!-- <p class="card-author text-muted fs-sm mb-2">Matt Haig</p> -->
                            <div class="price-wrap">
                                <span class="price-new">৳350</span>
                                <span class="price-old">৳440</span>
                            </div>
                            <a href="#" class="btn btn-gradient custom-add-to-cart-button btn-smart d-flex align-items-center justify-content-center mt-2 shadow-sm custom-hover-gradient" style="background: linear-gradient(90deg, #46aafc 0%, #3f5efb 100%); border: none; color: #fff; font-weight: 500; transition: transform 0.15s, box-shadow 0.2s; height: 36px; padding-top: 2px; padding-bottom: 2px; font-size: 0.95rem;">
                                <i class="bi bi-cart-plus me-2 fs-6"></i> Add to Cart
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card product-card d-inline-block p-0" style="width: 100%; height: auto;">
                        <span class="discount-badge">-20%</span>
                        <a href="#"><img src="https://rokbucket.rokomari.io/ProductNew20190903/260X372/Poddoja-Elma_Behrouz-456b7-372904.jpg" class="card-img-top" alt="Book 1"></a>
                        <div class="card-body">
                            <h6 class="card-title"><a href="#" class="text-decoration-none text-dark">The Midnight Library</a></h6>
                            <!-- <p class="card-author text-muted fs-sm mb-2">Matt Haig</p> -->
                            <div class="price-wrap">
                                <span class="price-new">৳350</span>
                                <span class="price-old">৳440</span>
                            </div>
                            <a href="#" class="btn btn-gradient custom-add-to-cart-button btn-smart d-flex align-items-center justify-content-center mt-2 shadow-sm custom-hover-gradient" style="background: linear-gradient(90deg, #46aafc 0%, #3f5efb 100%); border: none; color: #fff; font-weight: 500; transition: transform 0.15s, box-shadow 0.2s; height: 36px; padding-top: 2px; padding-bottom: 2px; font-size: 0.95rem;">
                                <i class="bi bi-cart-plus me-2 fs-6"></i> Add to Cart
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card product-card d-inline-block p-0" style="width: 100%; height: auto;">
                        <span class="discount-badge">-20%</span>
                        <a href="#"><img src="https://rokbucket.rokomari.io/ProductNew20190903/260X372/Poddoja-Elma_Behrouz-456b7-372904.jpg" class="card-img-top" alt="Book 1"></a>
                        <div class="card-body">
                            <h6 class="card-title"><a href="#" class="text-decoration-none text-dark">The Midnight Library</a></h6>
                            <!-- <p class="card-author text-muted fs-sm mb-2">Matt Haig</p> -->
                            <div class="price-wrap">
                                <span class="price-new">৳350</span>
                                <span class="price-old">৳440</span>
                            </div>
                            <a href="#" class="btn btn-gradient custom-add-to-cart-button btn-smart d-flex align-items-center justify-content-center mt-2 shadow-sm custom-hover-gradient" style="background: linear-gradient(90deg, #46aafc 0%, #3f5efb 100%); border: none; color: #fff; font-weight: 500; transition: transform 0.15s, box-shadow 0.2s; height: 36px; padding-top: 2px; padding-bottom: 2px; font-size: 0.95rem;">
                                <i class="bi bi-cart-plus me-2 fs-6"></i> Add to Cart
                            </a>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card product-card d-inline-block p-0" style="width: 100%; height: auto;">
                        <span class="discount-badge">-20%</span>
                        <a href="#"><img src="https://rokbucket.rokomari.io/ProductNew20190903/260X372/Poddoja-Elma_Behrouz-456b7-372904.jpg" class="card-img-top" alt="Book 1"></a>
                        <div class="card-body">
                            <h6 class="card-title"><a href="#" class="text-decoration-none text-dark">The Midnight Library</a></h6>
                            <!-- <p class="card-author text-muted fs-sm mb-0">Matt Haig</p> -->
                            <div class="price-wrap">
                                <span class="price-new">৳350</span>
                                <span class="price-old">৳440</span>
                            </div>
                            <a href="#" class="btn btn-gradient custom-add-to-cart-button btn-smart d-flex align-items-center justify-content-center mt-2 shadow-sm custom-hover-gradient" style="background: linear-gradient(90deg, #46aafc 0%, #3f5efb 100%); border: none; color: #fff; font-weight: 500; transition: transform 0.15s, box-shadow 0.2s; height: 36px; padding-top: 2px; padding-bottom: 2px; font-size: 0.95rem;">
                                <i class="bi bi-cart-plus me-2 fs-6"></i> Add to Cart
                            </a>
                        </div>
                    </div>
                </div>

            </div>

            <nav aria-label="Classic pagination" class="mt-4">
                <ul class="pagination justify-content-center">
                    <li class="page-item disabled">
                        <a class="page-link border rounded-start" href="#" tabindex="-1" aria-disabled="true">&laquo; Prev</a>
                    </li>
                    <li class="page-item"><a class="page-link border" href="#">1</a></li>
                    <li class="page-item"><a class="page-link border" href="#">2</a></li>
                    <li class="page-item"><a class="page-link border" href="#">3</a></li>
                    <li class="page-item">
                        <span class="page-link border-0 bg-transparent text-muted px-2" style="pointer-events:none;">...</span>
                    </li>
                    <li class="page-item"><a class="page-link border" href="#">10</a></li>
                    <li class="page-item">
                        <a class="page-link border rounded-end" href="#">Next &raquo;</a>
                    </li>
                </ul>
            </nav>

        </main>
    </div>
</div>

<div class="offcanvas offcanvas-start" tabindex="-1" id="filterOffcanvas" aria-labelledby="filterOffcanvasLabel">
    <div class="offcanvas-header">
        <h5 class="offcanvas-title" id="filterOffcanvasLabel">Filter Products</h5>
        <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
    </div>
    <div class="offcanvas-body">
        <div class="filter-widgets-container">
            <div class="card filter-widget mb-3">
                <div class="card-header filter-widget-title">
                    Categories
                </div>
                <div class="card-body filter-widget-body">
                    <ul class="filter-list list-unstyled">
                        <li><a href="#">All Islamic Books</a></li>
                        <li><a href="#">Quran & Tafsir</a></li>
                        <li><a href="#">Hadith & Sunnah</a></li>
                        </ul>
                </div>
            </div>

            <div class="card filter-widget mb-3">
                <div class="card-header filter-widget-title">
                    Filter by Author
                </div>
                <div class="card-body filter-widget-body">
                    <input type="search" class="form-control form-control-sm mb-2" placeholder="Search author...">
                    <div class="filter-list-scrollable">
                        <ul class="filter-list list-unstyled">
                            <li>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="m-auth1">
                                    <label class="form-check-label" for="m-auth1">Dr. Khandaker Abdullah Jahangir</label>
                                </div>
                            </li>
                            <li>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="" id="m-auth2">
                                    <label class="form-check-label" for="m-auth2">Mizanur Rahman Azhari</label>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
             <div class="card filter-widget mb-3">
                <div class="card-header filter-widget-title">
                    Filter by Price
                </div>
                <div class="card-body filter-widget-body">
                    <div class="d-flex align-items-center">
                        <input type="number" class="form-control" placeholder="Min" aria-label="Min price">
                        <span class="mx-2">-</span>
                        <input type="number" class="form-control" placeholder="Max" aria-label="Max price">
                    </div>
                    <button class="btn btn-outline-primary btn-sm w-100 mt-2">Apply</B>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
