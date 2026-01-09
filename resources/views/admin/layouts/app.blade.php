<!DOCTYPE html>
<html lang="en">
<head>
    @include('admin.layouts.header-resource')
</head>

<body class="bg-[#f8fafc] text-slate-700">
    @include('admin.layouts.header')

    <div class="flex min-h-screen">
        @include('admin.layouts.sidebar')

        <main class="flex-1 flex flex-col min-w-0">
            @include('admin.layouts.navbar')

            @yield('content')
        </main>
    </div>

    @include('admin.layouts.footer')

    @include('admin.layouts.footer-resource')
</body>
</html>
