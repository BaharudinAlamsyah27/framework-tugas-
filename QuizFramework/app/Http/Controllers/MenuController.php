<?php

namespace App\Http\Controllers;

use App\Models\Menu; // Pastikan Model Menu sudah ada
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class MenuController extends Controller
{
    /**
     * Menampilkan daftar menu
     */
    public function index()
    {
        // Mengambil data terbaru, 10 per halaman
        $menus = Menu::latest()->paginate(10);
        
        // Mengirim variabel $menus ke view 'admin.menu'
        // Pastikan nama file view Anda adalah menu.blade.php di folder admin
        return view('admin.menu', compact('menus'));
    }

    /**
     * Menampilkan form tambah menu
     */
    public function create()
    {
        return view('admin.menuCreate');
    }

    /**
     * Menyimpan data menu baru ke database
     */
    public function store(Request $request)
    {
        // Validasi input
        $this->validate($request, [
            'gambar'     => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'nama_menu'  => 'required|min:3',
            'kategori'   => 'required',
            'harga'      => 'required|numeric',
            'deskripsi'  => 'required|min:10'
        ]);

        // Upload Gambar
        $image = $request->file('gambar');
        $image->storeAs('menus', $image->hashName(), 'public');

        // Simpan ke Database
        Menu::create([
            'gambar'     => $image->hashName(),
            'nama_menu'  => $request->nama_menu,
            'kategori'   => $request->kategori,
            'harga'      => $request->harga,
            'deskripsi'  => $request->deskripsi
        ]);

        // Redirect dengan pesan sukses
        return redirect()->route('menus.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    /**
     * Menampilkan detail menu
     */
    public function show($id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.menuShow', compact('menu'));
    }

    /**
     * Menampilkan form edit menu
     */
    public function edit($id)
    {
        $menu = Menu::findOrFail($id);
        return view('admin.menuEdit', compact('menu'));
    }

    /**
     * Update data menu
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'nama_menu'  => 'required|min:3',
            'kategori'   => 'required',
            'harga'      => 'required|numeric',
            'deskripsi'  => 'required|min:10'
        ]);

        // Cari data menu berdasarkan ID
        $menu = Menu::findOrFail($id);

        // Cek jika user mengupload gambar baru
        if ($request->hasFile('gambar')) {

            // Upload gambar baru
            $image = $request->file('gambar');
            $image->storeAs('menus', $image->hashName(), 'public');

            // Hapus gambar lama
            Storage::delete('public/menus/'.$menu->gambar);

            // Update dengan gambar baru
            $menu->update([
                'gambar'     => $image->hashName(),
                'nama_menu'  => $request->nama_menu,
                'kategori'   => $request->kategori,
                'harga'      => $request->harga,
                'deskripsi'  => $request->deskripsi
            ]);

        } else {
            // Update tanpa gambar (hanya data tulisan)
            $menu->update([
                'nama_menu'  => $request->nama_menu,
                'kategori'   => $request->kategori,
                'harga'      => $request->harga,
                'deskripsi'  => $request->deskripsi
            ]);
        }

        return redirect()->route('menus.index')->with(['success' => 'Data Berhasil Diubah!']);
    }

    /**
     * Hapus data menu
     */
    public function destroy($id)
    {
        $menu = Menu::findOrFail($id);

        // Hapus gambar dari storage
        Storage::delete('public/menus/'.$menu->gambar);

        // Hapus data dari database
        $menu->delete();

        return redirect()->route('menus.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}