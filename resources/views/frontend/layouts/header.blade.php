<div class="top-bar bg-light border-bottom py-1">
    <div class="container d-flex justify-content-between align-items-center">
        <span class="fs-sm">Welcome to our Bookstore!</span>
        <div class="d-flex">
            <a href="#" class="nav-link fs-sm px-2">Track Order</a>
            <a href="#" class="nav-link fs-sm px-2">Help</a>
            <a href="{{ route('login') }}" class="nav-link fs-sm ps-2">Login / Register</a>
        </div>
    </div>
</div>

<div class="main-header py-3">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-2 col-md-3 col-6">
                <a href="{{ route('home') }}" class="navbar-brand">
                    <img src="https://rokfiles.rokomari.io/static/200/images/rokomari_logo.png" alt="Logo" style="max-height: 40px;">
                </a>
            </div>

            <div class="col-lg-7 col-md-6 col-12 order-lg-2 order-md-3 order-3 mt-md-0 mt-3">
                <form action="#">
                    <div class="input-group search-bar">
                        <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            All
                        </button>
                        <ul class="dropdown-menu">
                            <li><a class="dropdown-item" href="#">All</a></li>
                            <li><a class="dropdown-item" href="#">Books</a></li>
                            <li><a class="dropdown-item" href="#">Electronics</a></li>
                            <li><a class="dropdown-item" href="#">Stationery</a></li>
                        </ul>
                        <input type="text" class="form-control" placeholder="Search for books, authors, or electronics...">
                        <button class="btn btn-primary" type="submit" id="button-addon2">
                            <i class="bi bi-search"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="col-lg-3 col-md-3 col-6 order-lg-3 order-md-2 order-2 text-end">
                <div class="header-icons d-flex justify-content-end align-items-center">
                    <a href="#" class="header-icon me-3">
                        <i class="bi bi-heart fs-4"></i>
                    </a>
                    <a href="{{ route('cart') }}" class="header-icon position-relative">
                        <i class="bi bi-cart fs-4"></i>
                        <span class="badge bg-danger rounded-pill cart-badge">3</span>
                    </a>
                    <a href="#" class="header-icon ms-3 d-none d-lg-block">
                        <i class="bi bi-person-circle fs-4"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
