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
                        <li class="breadcrumb-item active" aria-current="page">Food & Beverages</li>
                    </ol>
                </nav>
            </div>
        </div>
        <h6 class="mb-0 text-uppercase">Manajemen Menu Restoran</h6>
        <hr/>
        <div class="card">
            <div class="card-body">
                <a href="{{ route('menus.create') }}" class="btn btn-md btn-success mb-3">Tambah Menu Baru</a>
                
                <div class="table-responsive">
                    <table id="example2" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Gambar</th>
                                <th>Nama Menu</th>
                                <th>Kategori</th>
                                <th>Harga</th>
                                <th>Deskripsi</th> <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($menus as $menu)
                                <tr>
                                    <td class="text-center">
                                        <img src="{{ asset('/storage/menus/'.$menu->gambar) }}" class="rounded" style="width: 150px">
                                    </td>
                                    <td>{{ $menu->nama_menu }}</td>
                                    <td>
                                        @if($menu->kategori == 'makanan')
                                            <span class="badge bg-warning text-dark">Makanan</span>
                                        @else
                                            <span class="badge bg-info text-dark">Minuman</span>
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($menu->harga, 0, ',', '.') }}</td>
                                    <td>{{ Str::limit($menu->deskripsi, 50) }}</td>
                                    <td class="text-center">
                                        <form id="delete-form-{{ $menu->id }}" action="{{ route('menus.destroy', $menu->id) }}" method="POST">
                                            
                                            <a href="{{ route('menus.show', $menu->id) }}" class="btn btn-sm btn-dark">SHOW</a>
                                            
                                            <a href="{{ route('menus.edit', $menu->id) }}" class="btn btn-sm btn-primary">EDIT</a>
                                            
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="btn btn-sm btn-danger" onclick="confirmDelete({{ $menu->id }})">HAPUS</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        <div class="alert alert-danger">
                                            Data Menu belum tersedia.
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                    
                    <div class="mt-2">
                        {{ $menus->links() }}
                    </div>
                </div>
            </div>
        </div>
    </main>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        //message with sweetalert
        @if(session('success'))
        Swal.fire({
            icon: "success",
            title: "BERHASIL",
            text: "{{ session('success') }}",
            showConfirmButton: false,
            timer: 2000
        });
        @elseif(session('error'))
        Swal.fire({
            icon: "error",
            title: "GAGAL!",
            text: "{{ session('error') }}",
            showConfirmButton: false,
            timer: 2000
        });
        @endif
    </script>

    <script>
        // Menerima parameter ID agar script tahu form mana yang harus di-submit
        function confirmDelete(id) {
            Swal.fire({
                    title: 'Apakah Anda Yakin?',
                    text: "Data yang dihapus tidak bisa diakses kembali!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
            }).then((result) => {
                if (result.isConfirmed) {
                    // Submit form berdasarkan ID spesifik
                    document.getElementById('delete-form-' + id).submit();
                }
            });
        }
    </script>
@endsection