@extends('admin.layout.app')
@section('content')
    <main class="page-content">
        <div class="page-breadcrumb d-none d-sm-flex align-items-center mb-3">
            <div class="breadcrumb-title pe-3">Daftar Menu</div>
            <div class="ps-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 p-0">
                        <li class="breadcrumb-item"><a href="{{ route('dashboard') }}"><i class="bx bx-home-alt"></i></a>
                        </li>
                        <li class="breadcrumb-item active" aria-current="page">Edit Menu</li>
                    </ol>
                </nav>
            </div>
        </div>
        <h6 class="mb-0 text-uppercase">Form Edit Menu</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <form action="{{ route('menus.update', $menu->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">GAMBAR MENU</label>
                        
                        <div class="mb-2">
                            <img src="{{ asset('/storage/menus/'.$menu->gambar) }}" alt="Gambar Lama" class="rounded" style="width: 150px">
                            <br>
                            <small class="text-muted">*Biarkan kosong jika tidak ingin mengganti gambar</small>
                        </div>

                        <input type="file" class="form-control @error('gambar') is-invalid @enderror"
                            name="gambar">

                        @error('gambar')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">NAMA MENU</label>
                        <input type="text" class="form-control @error('nama_menu') is-invalid @enderror"
                            name="nama_menu" value="{{ old('nama_menu', $menu->nama_menu) }}" placeholder="Contoh: Nasi Goreng">

                        @error('nama_menu')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">KATEGORI</label>
                        <select class="form-control @error('kategori') is-invalid @enderror" name="kategori">
                            <option value="">-- Pilih Kategori --</option>
                            <option value="makanan" {{ old('kategori', $menu->kategori) == 'makanan' ? 'selected' : '' }}>Makanan</option>
                            <option value="minuman" {{ old('kategori', $menu->kategori) == 'minuman' ? 'selected' : '' }}>Minuman</option>
                        </select>

                        @error('kategori')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">HARGA (Rp)</label>
                        <input type="number" class="form-control @error('harga') is-invalid @enderror"
                            name="harga" value="{{ old('harga', $menu->harga) }}" placeholder="Contoh: 15000">

                        @error('harga')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <div class="form-group mb-3">
                        <label class="font-weight-bold">DESKRIPSI</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" name="deskripsi" rows="5"
                            placeholder="Masukkan penjelasan menu...">{{ old('deskripsi', $menu->deskripsi) }}</textarea>

                        @error('deskripsi')
                            <div class="alert alert-danger mt-2">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-md btn-primary me-3">UPDATE</button>
                    <button type="reset" class="btn btn-md btn-warning">RESET</button>

                </form>
            </div>
        </div>
    </main>
    @endsection