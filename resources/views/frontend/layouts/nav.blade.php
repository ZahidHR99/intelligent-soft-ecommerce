<nav class="navbar navbar-expand-lg bg-white border-top border-bottom main-nav">
    <div class="container">
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-controls="mainNav" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="mainNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle fw-bold" href="#" id="booksDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Books
                    </a>
                    <ul class="dropdown-menu" aria-labelledby="booksDropdown">
                        <li><a class="dropdown-item" href="{{ url('electronic/laptop') }}">Fiction</a></li>
                        <li><a class="dropdown-item" href="#">Non-Fiction</a></li>
                        <li><a class="dropdown-item" href="#">Academic</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="#">Electronics</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="#">Stationery</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="#">Gifts</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="#">Courses</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link fw-bold text-danger" href="#">Book Fair 2026</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
