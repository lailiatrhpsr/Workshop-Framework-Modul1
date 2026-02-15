@extends('layouts.admin')

@section('content')
<div class="page-header">
  <h3 class="page-title">
    <span class="page-title-icon bg-gradient-primary text-white me-2">
      <i class="mdi mdi-home"></i>
    </span> Dashboard
  </h3>
</div>

<div class="row">
  
  <div class="col-md-6 stretch-card grid-margin">
    <div class="card bg-gradient-danger card-img-holder text-white">
      <div class="card-body">
        <img src="{{ asset('assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle-image" />
        <h4 class="font-weight-normal mb-3">Total Kategori <i class="mdi mdi-chart-line mdi-24px float-right"></i>
        </h4>
        <h2 class="mb-5">{{ $totalKategori }}</h2>
        <h6 class="card-text">Data Kategori</h6>
      </div>
    </div>
  </div>

  <div class="col-md-6 stretch-card grid-margin">
    <div class="card bg-gradient-info card-img-holder text-white">
      <div class="card-body">
        <img src="{{ asset('assets/images/dashboard/circle.svg') }}" class="card-img-absolute" alt="circle-image" />
        <h4 class="font-weight-normal mb-3">Total Buku <i class="mdi mdi-bookmark-outline mdi-24px float-right"></i>
        </h4>
        <h2 class="mb-5">{{ $totalBuku }}</h2>
        <h6 class="card-text">Data Buku</h6>
      </div>
    </div>
  </div>

</div>

<div class="row">
  
  <div class="col-md-5 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Kategori Terbaru</h4>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th> Nama </th>
                <th> Tgl </th>
              </tr>
            </thead>
            <tbody>
              @foreach($kategori as $k)
              <tr>
                <td> {{ $k->nama_kategori }} </td>
                <td> {{ $k->created_at->format('d/m/y') }} </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <div class="col-md-7 grid-margin stretch-card">
    <div class="card">
      <div class="card-body">
        <h4 class="card-title">Buku Terbaru</h4>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th> Judul </th>
                <th> Kategori </th>
              </tr>
            </thead>
            <tbody>
              @foreach($buku as $b)
              <tr>
                <td> {{ $b->judul }} </td>
                <td> 
                    <label class="badge badge-gradient-success">
                        {{ $b->kategori->nama_kategori }}
                    </label>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

</div>
@endsection