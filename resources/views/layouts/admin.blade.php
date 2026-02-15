<!DOCTYPE html>
<html lang="en">
  <style>
      /* Hanya berlaku di layar laptop/PC (lebar di atas 992px) */
      @media (min-width: 992px) {
        .sidebar {
          position: fixed; /* Kunci posisi sidebar */
          top: 70px;       /* Jarak dari atas (sesuai tinggi Navbar) */
          bottom: 0;       /* Tempel sampai bawah */
          overflow-y: auto; /* Jika menu panjang, sidebar bisa discroll sendiri */
          z-index: 100;     /* Pastikan di atas layer lain */
        }

        /* Dorong konten utama ke kanan agar tidak tertutup sidebar */
        .main-panel {
          margin-left: 260px; /* Sesuaikan dengan lebar sidebar bawaan template */
          width: calc(100% - 260px); /* Sisanya untuk konten */
        }
      }
    </style>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Admin Buku Surga</title>
    
    <link rel="stylesheet" href="{{ asset('assets/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendor.bundle.base.css') }}">
    
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}" />
    
    @stack('style-page')
  </head>
  <body>
    <div class="container-scroller">
      
      @include('layouts.navbar')

      <div class="container-fluid page-body-wrapper">
        
        @include('layouts.sidebar')

        <div class="main-panel">
          <div class="content-wrapper">
            @yield('content')
          </div>
          
          @include('layouts.footer')
          
        </div>
      </div>
    </div>

    <script src="{{ asset('assets/vendors/js/vendor.bundle.base.js') }}"></script>
    <script src="{{ asset('assets/js/off-canvas.js') }}"></script>
    <script src="{{ asset('assets/js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('assets/js/misc.js') }}"></script>
    
    @stack('script-page')
  </body>
</html>