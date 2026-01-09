<!DOCTYPE html>
<html lang="en">
<head>
    @include('frontend.layouts.header-assets')
</head>
<body>

    <header>
        @include('frontend.layouts.header')

        @include('frontend.layouts.nav')
    </header>

    <main>

        @yield('content')

    </main>

    @include('frontend.layouts.footer')

    <script src="{{ asset('frontend/js/script.js') }}"></script>

    @include('frontend.layouts.footer-assets')
</body>
</html>
