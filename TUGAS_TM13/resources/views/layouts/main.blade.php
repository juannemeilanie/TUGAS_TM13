<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>

    <!-- CSS Template -->
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>

<body>
    <div class="container-scroller">

        {{-- Navbar --}}
        @include('layouts.navbar')

        <div class="container-fluid page-body-wrapper">

            {{-- Sidebar --}}
            @include('layouts.sidebar')

            <div class="main-panel">
                <div class="content-wrapper">
                    @yield('content')
                </div>

                {{-- Footer --}}
                @include('layouts.footer')
            </div>

        </div>
    </div>

    <!-- JS Template -->
    <script src="{{ asset('assets/js/misc.js') }}"></script>

</body>
</html>

