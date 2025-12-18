@extends('admin.layout.app')
@section('content')
    <main class="page-content">
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Detail Menu</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item"><a href="{{ route('menus.index') }}">Daftar Menu</a></li>
                        <li class="breadcrumb-item active" aria-current="page">{{ $menu->nama_menu }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        <h6 class="mb-0 text-uppercase">Detail Data Menu</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <div class="container mt-4 mb-4">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body text-center">
                                    <img src="{{ asset('/storage/menus/'.$menu->gambar) }}" class="rounded img-fluid" style="max-height: 400px;">
                                </div>
                            </div>
                        </div>

                        <div class="col-md-8">
                            <div class="card border-0 shadow-sm rounded">
                                <div class="card-body">
                                    <h3 class="font-weight-bold">{{ strtoupper($menu->nama_menu) }}</h3>
                                    
                                    <hr />
                                    
                                    <p class="mb-2">
                                        <strong>Kategori:</strong> 
                                        @if($menu->kategori == 'makanan')
                                            <span class="badge bg-warning text-dark" style="font-size: 1rem;">Makanan</span>
                                        @else
                                            <span class="badge bg-info text-dark" style="font-size: 1rem;">Minuman</span>
                                        @endif
                                    </p>

                                    <p class="mb-3">
                                        <strong>Harga:</strong> 
                                        <span class="text-success font-weight-bold" style="font-size: 1.2rem;">
                                            Rp {{ number_format($menu->harga, 0, ',', '.') }}
                                        </span>
                                    </p>

                                    <hr />

                                    <div class="mt-3">
                                        <strong>Deskripsi:</strong>
                                        <div class="mt-2 text-justify">
                                            {!! nl2br(e($menu->deskripsi)) !!}
                                        </div>
                                    </div>
                                    
                                    <hr />
                                    
                                    <a href="{{ route('menus.index') }}" class="btn btn-secondary mt-2">Kembali ke Daftar</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>    
            </div>
        </div>
    </main>
    @endsection