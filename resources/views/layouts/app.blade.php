<!DOCTYPE html>
<html>
<head>
    {{-- Style Global --}}
    <link rel="stylesheet" href="{{ asset('template/css/style.css') }}">

    {{-- Style Page --}}
    @yield('style')
</head>

<body>

{{-- Header --}}
@include('layouts.header')

{{-- Navbar --}}
@include('layouts.navbar')

{{-- Sidebar --}}
@include('layouts.sidebar')

{{-- Content --}}
@yield('content')

{{-- Footer --}}
@include('layouts.footer')

{{-- JS Global --}}
<script src="{{ asset('template/js/script.js') }}"></script>

{{-- JS Page --}}
@yield('script')

</body>
</html>
